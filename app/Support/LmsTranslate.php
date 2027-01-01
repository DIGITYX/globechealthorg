<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Regional-language copies of the LMS study material, made offline on our own
 * server with free models — no paid API, nothing sent out.
 *
 * Three things make this safe enough to store:
 *  - scripts/translate_md.py never shows the model a line of Markdown, so
 *    headings, bullets and tables survive;
 *  - healthcare terms come out of the sentence first (resources/lms-glossary.csv)
 *    and go back afterwards, because the models get them badly wrong on their
 *    own: Argos turned "fungi" into the Bengali word for epilepsy, and NLLB
 *    turned "blood transfusion" into the Bengali for blood urine;
 *  - nothing is published. A row lands with is_published = false and is shown
 *    to a student only after a person who reads the language has checked it.
 *
 * source_hash records the English text and the engine a row was made from, so an
 * edited unit or a better engine is re-done by itself.
 */
class LmsTranslate
{
    /**
     * The engines, and the version of each. Bump a version after a change to
     * that engine, the worker or the glossary handling: its units are re-done.
     *
     *  argos  Argos Translate. About five times faster, and the only choice if
     *         the bigger model is not installed. Usable for Hindi only.
     *  nllb   Meta's NLLB-200 distilled 600M, converted to CTranslate2 int8
     *         (621 MB). The default, because it is the one that can hold the
     *         healthcare terms in Bengali as well as Hindi.
     */
    public const ENGINES = ['argos' => 'argos-1.10-v1', 'nllb' => 'nllb-600m-int8-v1'];

    /** Languages we can make. Value = what a student would see the language called. */
    public const LANGS = ['bn' => 'বাংলা (Bengali)', 'hi' => 'हिन्दी (Hindi)'];

    /**
     * Whether a Latin placeholder survives translation, per engine and language.
     * Measured, not guessed. Argos hands Hindi "GX7" back untouched but writes
     * every Latin token out in Bengali letters ("জিএক্স৭"), so terms cannot be
     * held in Bengali there at all; NLLB leaves them alone in both languages,
     * which is the reason it is the default.
     */
    public const KEEPS_TOKENS = ['argos' => ['hi' => true, 'bn' => false], 'nllb' => ['hi' => true, 'bn' => true]];

    /** The engine a language is made with (config, so it can be changed without a deploy). */
    public static function engineFor(string $lang): string
    {
        $per = (array) config('services.lms_translate.engine_for', []);
        $engine = (string) ($per[$lang] ?? config('services.lms_translate.engine', 'nllb'));

        return isset(self::ENGINES[$engine]) ? $engine : 'nllb';
    }

    public static function python(string $engine = 'argos'): string
    {
        return (string) config('services.lms_translate.' . ($engine === 'nllb' ? 'nllb_python' : 'python'));
    }

    public static function enabled(string $engine = 'argos'): bool
    {
        if ($engine === 'nllb') {
            return is_file(self::python('nllb')) && is_dir((string) config('services.lms_translate.nllb_model'));
        }

        return is_file(self::python()) && is_dir((string) config('services.lms_translate.packages'));
    }

    /**
     * The English text, the engine and the glossary a copy is made from. The
     * glossary is in here on purpose: adding a term that this unit uses is a
     * change to what the unit should say, so the unit is translated again.
     */
    public static function hash(object $m, string $engine = 'nllb'): string
    {
        return sha1((self::ENGINES[$engine] ?? $engine) . "\n" . self::glossaryFingerprint() . "\n" . $m->title . "\n" . $m->body);
    }

    /** Changes whenever resources/lms-glossary.csv changes. */
    public static function glossaryFingerprint(): string
    {
        static $fp = null;
        if ($fp === null) {
            $path = resource_path('lms-glossary.csv');
            $fp = is_file($path) ? substr(sha1_file($path), 0, 12) : 'none';
        }

        return $fp;
    }

    /** term => translation, longest term first. Terms with no translation are dropped. */
    public static function glossary(string $lang): array
    {
        static $cache = [];
        if (isset($cache[$lang])) {
            return $cache[$lang];
        }
        $path = resource_path('lms-glossary.csv');
        $out = [];
        if (is_file($path) && ($fh = fopen($path, 'r')) !== false) {
            $cols = null;
            while (($row = fgetcsv($fh, 0, ',', '"', '')) !== false) {
                $first = trim((string) ($row[0] ?? ''));
                if ($first === '' || str_starts_with(ltrim($first, "\xEF\xBB\xBF"), '#')) {
                    continue;
                }
                if ($cols === null) {
                    $cols = array_flip(array_map(fn ($c) => trim(ltrim((string) $c, "\xEF\xBB\xBF")), $row));
                    continue;
                }
                $term = ltrim($first, "\xEF\xBB\xBF");
                $to = trim((string) ($row[$cols[$lang] ?? -1] ?? ''));
                // An empty cell means "there is no good word for this in that
                // language": hold the term anyway and put the English back, which
                // a student can look up. Better than the model's invention.
                $out[$term] = $to !== '' ? $to : $term;
            }
            fclose($fh);
        }
        uksort($out, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        return $cache[$lang] = $out;
    }

    /**
     * Takes the glossary terms out of the English text, leaving a placeholder.
     * Code fences are left alone — the worker does not translate them either.
     *
     * @return array{0: string, 1: array<string, string>} [text, placeholder => translation]
     */
    public static function protect(string $text, array $glossary): array
    {
        if (!$glossary) {
            return [$text, []];
        }
        $map = [];
        $n = 0;
        $seen = [];
        foreach ($glossary as $term => $to) {
            $token = 'GX' . (++$n) . 'Z';
            $hit = 0;
            // A term written with a capital is an abbreviation and is matched as
            // written: case-insensitive, WHO also swallowed the "who" in "the one
            // who notices", and the sentence came back with WHO standing in it.
            $flags = preg_match('/\p{Lu}/u', $term) ? 'u' : 'iu';
            $text = (string) preg_replace_callback(
                '/(?<![\p{L}\p{N}])' . preg_quote($term, '/') . '(?![\p{L}\p{N}])/' . $flags,
                function () use (&$hit, $token) {
                    $hit++;

                    return $token;
                },
                $text
            );
            if ($hit) {
                $map[$token] = $to;
                $seen[$token] = $hit;
            }
        }

        // How many times each placeholder went in, so restore() can tell how many
        // came back. Counting terms instead of occurrences hid the real trouble:
        // a term used forty times with one occurrence mangled counted as kept.
        $map['#'] = $seen;

        return [$text, $map];
    }

    /**
     * Puts the terms back. A placeholder the model dropped is counted, never
     * guessed at: the count goes on the row so a bad language is visible.
     *
     * @return array{0: string, 1: int, 2: int} [text, kept, lost]
     */
    /**
     * How each language writes a placeholder out when it does not keep it:
     * "GX90Z" comes back from Bengali as "জিএক্স৯০জেড". [prefix, suffix, digits]
     */
    private const TOKEN_SHAPE = [
        'bn' => ['জিএক্স', 'জেড', '০১২৩৪৫৬৭৮৯'],
        'hi' => ['जीएक्स', 'जेड', '०१२३४५६७८९'],
    ];

    public static function restore(string $text, array $map, string $lang = ''): array
    {
        $seen = $map['#'] ?? [];
        unset($map['#']);
        $kept = $lost = 0;
        foreach ($map as $token => $to) {
            $n = 0;
            $text = str_replace($token, $to, $text, $n);
            $kept += $n;
            // Every occurrence that did not come back was written out in the
            // target language's letters instead ("GX90Z" -> "জিএক্স৯০জেড"), and
            // that is gibberish on the page, so the reader is told how many.
            $lost += max(0, (int) ($seen[$token] ?? $n) - $n);
        }
        if ($lost > 0 && isset(self::TOKEN_SHAPE[$lang])) {
            [$text, $back] = self::unmangle($text, $map, $lang);
            $kept += $back;
            $lost = max(0, $lost - $back);
        }

        return [$text, $kept, $lost];
    }

    /**
     * Puts back the placeholders the model wrote out in its own letters. The
     * number inside survives the transliteration, so each one can be matched to
     * its own term instead of being left as gibberish on a student's page. Any
     * case ending the language added after it ("রোগী" + "কে") is kept.
     *
     * @return array{0: string, 1: int} [text, how many were put back]
     */
    private static function unmangle(string $text, array $map, string $lang): array
    {
        [$prefix, $suffix, $digits] = self::TOKEN_SHAPE[$lang];
        $back = 0;
        $text = (string) preg_replace_callback(
            // The model sometimes puts a space inside what it wrote out
            // ("জিএক্স ১৬২জেড"), so spaces are stepped over here.
            '/' . preg_quote($prefix, '/') . '\s*([' . $digits . ']+)\s*' . preg_quote($suffix, '/') . '/u',
            function ($m) use ($map, $digits, &$back) {
                $n = strtr($m[1], array_combine(preg_split('//u', $digits, -1, PREG_SPLIT_NO_EMPTY), str_split('0123456789')));
                $term = $map['GX' . $n . 'Z'] ?? null;
                if ($term === null) {
                    return $m[0];
                }
                $back++;

                return $term;
            },
            $text
        );

        return [$text, $back];
    }

    /**
     * Two tidy-ups on the finished text, per language.
     *
     * 1. Bengali writes no vowel before this case ending: when a term ending in
     *    a vowel is put back, "রোগী" + "ের" joins as "রোগীের", which should be
     *    "রোগীর". The combination is ungrammatical in Bengali, so the repair is
     *    safe anywhere in the text, not only where a term went back.
     * 2. Numbers are written in the language's own digits, because the model
     *    mixes them: "১-৪ লিটার/মিনিট" on one row and "5-10" on the next. A run
     *    of digits touching a Latin letter is left alone, so SpO2, NEWS2 and
     *    COVID-19 keep their own spelling.
     */
    public static function tidy(string $text, string $lang): string
    {
        if (!isset(self::TOKEN_SHAPE[$lang])) {
            return $text;
        }
        if ($lang === 'bn') {
            // vowel + "ের" (U+09C7 U+09B0) -> vowel + "র"
            $text = (string) preg_replace('/([\x{09BE}-\x{09CC}\x{0985}-\x{0994}\x{09DF}])\x{09C7}\x{09B0}/u', '${1}র', $text);
        }
        $digits = self::TOKEN_SHAPE[$lang][2];

        return (string) preg_replace_callback(
            '/(?<![A-Za-z0-9])(?<![A-Za-z]-)[0-9]+(?![A-Za-z])/u',
            fn ($m) => strtr($m[0], array_combine(str_split('0123456789'), preg_split('//u', $digits, -1, PREG_SPLIT_NO_EMPTY))),
            $text
        );
    }

    /** Units with no fresh copy in one of $langs; $ids limits it to those units. */
    public static function pending(array $langs, bool $force = false, array $ids = [])
    {
        $have = DB::table('lms_material_translations')
            ->whereIn('lang', $langs)->where('status', 'ready')
            ->get(['material_id', 'lang', 'source_hash', 'engine'])
            ->keyBy(fn ($r) => $r->material_id . '|' . $r->lang);

        $jobs = collect();
        DB::table('lms_materials')->where('is_published', true)
            ->when($ids, fn ($q) => $q->whereIn('id', $ids))
            ->orderBy('subject_key')->orderBy('position')
            ->select(['id', 'subject_title', 'subject_key', 'position', 'title', 'body', 'words'])
            ->chunk(200, function ($rows) use (&$jobs, $langs, $have, $force) {
                foreach ($rows as $m) {
                    foreach ($langs as $lang) {
                        $engine = self::engineFor($lang);
                        $hash = self::hash($m, $engine);
                        $row = $have->get($m->id . '|' . $lang);
                        if ($force || !$row || $row->source_hash !== $hash || $row->engine !== self::ENGINES[$engine]) {
                            $jobs->push(['material' => $m, 'lang' => $lang, 'hash' => $hash, 'engine' => $engine]);
                        }
                    }
                }
            });

        return $jobs;
    }

    /**
     * Translates up to $limit units. One worker process handles them all, so the
     * model is loaded once (it takes about 9 seconds) however many are sent.
     *
     * @param  callable|null  $report  fn(array $job, array $result)
     */
    public static function run(int $limit, array $langs, bool $force = false, ?callable $report = null, array $ids = []): array
    {
        $langs = array_values(array_intersect($langs ?: array_keys(self::LANGS), array_keys(self::LANGS)));
        if (!$langs) {
            return ['done' => 0, 'failed' => 0, 'left' => 0, 'skipped' => 'no language asked for'];
        }
        foreach (array_unique(array_map(fn ($l) => self::engineFor($l), $langs)) as $engine) {
            if (!self::enabled($engine)) {
                return ['done' => 0, 'failed' => 0, 'left' => 0, 'skipped' => "the $engine translator is not installed on this server"];
            }
        }
        $pending = self::pending($langs, $force || $ids !== [], $ids);
        $jobs = $limit > 0 ? $pending->take($limit) : $pending;
        if ($jobs->isEmpty()) {
            return ['done' => 0, 'failed' => 0, 'left' => 0, 'skipped' => 'nothing to translate'];
        }

        // One worker per engine, started when its first unit comes up and kept
        // open to the end: loading a model costs seconds, so it is loaded once.
        $workers = [];
        $done = $failed = 0;
        try {
            foreach ($jobs as $job) {
                $engine = $job['engine'];
                if (!isset($workers[$engine])) {
                    $w = self::start($engine);
                    if (!$w['ok']) {
                        return ['done' => $done, 'failed' => $failed,
                            'left' => max(0, $pending->count() - $done - $failed), 'skipped' => $w['error']];
                    }
                    $workers[$engine] = $w;
                }
                $r = self::one($workers[$engine], $job);
                $r['ok'] ? $done++ : $failed++;
                if ($report) {
                    $report($job, $r);
                }
            }
        } finally {
            foreach ($workers as $w) {
                self::stop($w);
            }
        }

        return ['done' => $done, 'failed' => $failed, 'left' => max(0, $pending->count() - $done - $failed)];
    }

    /** One unit: title and body in one worker round trip each, then the row. */
    private static function one(array $w, array $job): array
    {
        /** @var object $m */
        $m = $job['material'];
        $lang = $job['lang'];
        $engine = $job['engine'];
        $gloss = (self::KEEPS_TOKENS[$engine][$lang] ?? false) ? self::glossary($lang) : [];
        $started = microtime(true);

        try {
            [$body, $map] = self::protect((string) $m->body, $gloss);
            $bodyOut = self::ask($w, ['id' => $m->id, 'lang' => $lang, 'text' => $body]);
            $titleOut = self::ask($w, ['id' => $m->id, 'lang' => $lang, 'text' => (string) $m->title]);
            [$bodyText, $kept, $lost] = self::restore((string) $bodyOut['text'], $map, $lang);
            $bodyText = self::tidy($bodyText, $lang);
            $titleText = self::tidy(self::restore((string) $titleOut['text'], $map, $lang)[0], $lang);
        } catch (Throwable $e) {
            self::store($m->id, $lang, [
                'source_hash' => $job['hash'], 'engine' => self::ENGINES[$engine], 'status' => 'failed',
                'error' => mb_substr($e->getMessage(), -1000), 'translated_at' => now(),
            ]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }

        self::store($m->id, $lang, [
            'title' => mb_substr($titleText, 0, 250),
            'body' => $bodyText,
            'words' => self::words($bodyText),
            'chars' => mb_strlen($bodyText),
            'segments' => (int) ($bodyOut['segments'] ?? 0),
            'source_hash' => $job['hash'], 'engine' => self::ENGINES[$engine], 'status' => 'ready', 'error' => null,
            'terms_kept' => min(65535, $kept), 'terms_lost' => min(65535, $lost),
            'translated_at' => now(),
        ]);

        return ['ok' => true, 'chars' => mb_strlen($bodyText), 'segments' => (int) ($bodyOut['segments'] ?? 0),
            'terms_kept' => $kept, 'terms_lost' => $lost, 'seconds' => round(microtime(true) - $started, 1)];
    }

    /** Words in any script (str_word_count only counts Latin letters). */
    private static function words(string $text): int
    {
        return (int) preg_match_all('/[\p{L}\p{N}]+/u', $text);
    }

    /** A re-made translation is unchecked again, so is_published and the checker are cleared. */
    private static function store(int $materialId, string $lang, array $values): void
    {
        $key = ['material_id' => $materialId, 'lang' => $lang];
        $values += ['is_published' => false, 'checked_by' => null, 'checked_at' => null, 'updated_at' => now()];
        $table = DB::table('lms_material_translations');
        if ((clone $table)->where($key)->exists()) {
            (clone $table)->where($key)->update($values);

            return;
        }
        $table->insert($values + $key + ['created_at' => now()]);
    }

    /** @return array{ok: bool, proc?: resource, pipes?: array, error?: string} */
    private static function start(string $engine = 'nllb'): array
    {
        $home = (string) config('services.lms_translate.home');
        if (!is_dir($home)) {
            @mkdir($home, 0775, true);
        }
        $threads = (string) config('services.lms_translate.threads');
        $cmd = ['nice', '-n', '15', self::python($engine), base_path('scripts/translate_md.py'), '--engine=' . $engine];
        $env = ['HOME' => $home, 'OMP_NUM_THREADS' => $threads, 'PATH' => '/usr/local/bin:/usr/bin:/bin'];
        if ($engine === 'nllb') {
            $cmd[] = '--model=' . config('services.lms_translate.nllb_model');
            $cmd[] = '--beam=' . (int) config('services.lms_translate.nllb_beam');
            $cmd[] = '--threads=' . (int) $threads;
            $env['HF_HUB_OFFLINE'] = '1';         // never reach out for a model at run time
            $env['TRANSFORMERS_OFFLINE'] = '1';
        } else {
            $env['ARGOS_PACKAGES_DIR'] = (string) config('services.lms_translate.packages');
        }
        $spec = [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']];
        $proc = @proc_open($cmd, $spec, $pipes, null, $env);
        if (!is_resource($proc)) {
            return ['ok' => false, 'error' => 'could not start the translation worker'];
        }
        stream_set_blocking($pipes[2], false);
        $w = ['ok' => true, 'proc' => $proc, 'pipes' => $pipes];
        try {
            $hello = self::ask($w, 'PING', 900);
            if (empty($hello['ready'])) {
                throw new \RuntimeException('worker did not come up: ' . self::stderr($w));
            }
        } catch (Throwable $e) {
            self::stop($w);

            return ['ok' => false, 'error' => $e->getMessage()];
        }

        return $w;
    }

    private static function stop(array $w): void
    {
        if (!isset($w['proc']) || !is_resource($w['proc'])) {
            return;
        }
        @fclose($w['pipes'][0]);
        @stream_get_contents($w['pipes'][1]);
        @fclose($w['pipes'][1]);
        @fclose($w['pipes'][2]);
        @proc_close($w['proc']);
    }

    /** Sends one job (or PING) and waits for its line back. */
    private static function ask(array $w, array|string $job, int $timeout = 1800): array
    {
        $line = is_string($job) ? $job : json_encode($job, JSON_UNESCAPED_UNICODE);
        if (@fwrite($w['pipes'][0], $line . "\n") === false) {
            throw new \RuntimeException('the translation worker closed: ' . self::stderr($w));
        }
        fflush($w['pipes'][0]);
        stream_set_timeout($w['pipes'][1], $timeout);
        // The libraries write the odd line of their own to stdout - on the very
        // first run, while they set their folders up - so anything that is not
        // one of our JSON answers is stepped over rather than read as the answer.
        $noise = [];
        for ($i = 0; $i < 200; $i++) {
            $out = fgets($w['pipes'][1]);
            if ($out === false) {
                break;
            }
            $out = trim((string) $out);
            if ($out === '') {
                continue;
            }
            $r = json_decode($out, true);
            if (is_array($r) && array_key_exists('ok', $r)) {
                if (empty($r['ok'])) {
                    throw new \RuntimeException(trim((string) ($r['error'] ?? 'the translation worker failed') . ' ' . self::stderr($w)));
                }

                return $r;
            }
            $noise[] = $out;
        }

        throw new \RuntimeException(trim('no answer from the translation worker: '
            . implode(' / ', array_slice($noise, -3)) . ' ' . self::stderr($w)));
    }

    private static function stderr(array $w): string
    {
        return mb_substr(trim((string) @stream_get_contents($w['pipes'][2])), -500);
    }

    /** A checked, published copy of a unit, or null. Never returns an unchecked one. */
    public static function text(int $materialId, string $lang): ?object
    {
        if (!isset(self::LANGS[$lang])) {
            return null;
        }

        return DB::table('lms_material_translations')
            ->where(['material_id' => $materialId, 'lang' => $lang, 'status' => 'ready', 'is_published' => true])
            ->first(['title', 'body', 'lang', 'translated_at', 'checked_by']);
    }

    /**
     * One row whether or not it has been checked — for the panel, which is where
     * a person reads it and decides. Students go through text() instead.
     */
    public static function row(int $materialId, string $lang): ?object
    {
        if (!isset(self::LANGS[$lang])) {
            return null;
        }

        return DB::table('lms_material_translations')
            ->where(['material_id' => $materialId, 'lang' => $lang, 'status' => 'ready'])
            ->first();
    }

    /**
     * The languages a unit can be read in, in LANGS order.
     * $published only = what a student would be offered.
     *
     * @return array<string, object> lang => row
     */
    public static function available(int $materialId, bool $publishedOnly = true): array
    {
        $rows = DB::table('lms_material_translations')
            ->where('material_id', $materialId)->where('status', 'ready')
            ->when($publishedOnly, fn ($q) => $q->where('is_published', true))
            ->get()->keyBy('lang');
        $out = [];
        foreach (array_keys(self::LANGS) as $lang) {
            if ($rows->has($lang)) {
                $out[$lang] = $rows->get($lang);
            }
        }

        return $out;
    }

    /**
     * Whether a row was made by the translator this language now uses. An older
     * row is still a real translation, but it is about to be replaced, so there
     * is no point in anybody reading it yet.
     */
    public static function isCurrent(?object $row): bool
    {
        return $row && $row->engine === (self::ENGINES[self::engineFor($row->lang)] ?? null);
    }

    /**
     * Publish a checked translation, or withdraw one. Who checked it and when is
     * recorded, because a machine translation of medical notes is only as good as
     * the person who read it.
     */
    public static function approve(int $materialId, string $lang, string $by, bool $publish): bool
    {
        $row = self::row($materialId, $lang);
        if (!$row) {
            return false;
        }
        DB::table('lms_material_translations')->where('id', $row->id)->update([
            'is_published' => $publish,
            'checked_by' => $publish ? mb_substr($by, 0, 190) : null,
            'checked_at' => $publish ? now() : null,
            'updated_at' => now(),
        ]);

        return true;
    }

    /** What is done, per language: for the command's --status and the panel. */
    public static function progress(): array
    {
        $units = (int) DB::table('lms_materials')->where('is_published', true)->count();
        $rows = DB::table('lms_material_translations')
            ->selectRaw('lang, engine, status, is_published, COUNT(*) as n, SUM(terms_lost) as lost')
            ->groupBy('lang', 'engine', 'status', 'is_published')->get();
        $out = [];
        foreach (self::LANGS as $lang => $label) {
            $engine = self::engineFor($lang);
            $mine = $rows->where('lang', $lang)->where('engine', self::ENGINES[$engine]);
            $out[$lang] = [
                'label' => $label,
                'engine' => $engine,
                'units' => $units,
                'ready' => (int) $mine->where('status', 'ready')->sum('n'),
                'published' => (int) $mine->where('status', 'ready')->where('is_published', 1)->sum('n'),
                'failed' => (int) $mine->where('status', 'failed')->sum('n'),
                'terms_lost' => (int) $mine->sum('lost'),
            ];
        }

        return $out;
    }
}
