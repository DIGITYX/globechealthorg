<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Self-study material per subject (see migration create_lms_materials).
 *
 * Source files: resources/lms-materials/*.txt
 *   SUBJECT: <module title exactly as in the syllabus>
 *   ALSO: <other module title>; <another>   (optional: courses that name the same subject differently)
 *   === <unit title>
 *   <body in the simple format below>
 *   === <next unit title> …
 *
 * Body format (rendered by html(); everything is escaped first):
 *   ## Heading / ### Sub-heading
 *   - bullet / 1. numbered item
 *   | cell | cell |   (first row = header; a |---| row is ignored)
 *   > Key point text   (highlighted box)
 *   > In India: text   (country box: Indian laws, schemes, helplines; the main text is international)
 *   **bold**
 *   blank line = new paragraph
 */
class LmsMaterials
{
    /** Subject key: same loose match as course names (case, spaces, &/and, Advance/Advanced). */
    public static function key(string $title): string
    {
        return FeeAutoOpen::courseKey($title);
    }

    /** Parses one source file → ['subject' => title, 'units' => [[title, body], …]]. */
    public static function parse(string $text): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        if (!preg_match('/^SUBJECT:\s*(.+)$/m', $text, $m)) {
            throw new RuntimeException('The file has no "SUBJECT:" line.');
        }
        $units = [];
        foreach (preg_split('/^=== /m', $text) as $i => $chunk) {
            if ($i === 0) {
                continue;
            }
            [$title, $body] = array_pad(explode("\n", $chunk, 2), 2, '');
            $body = trim($body);
            if (trim($title) === '' || $body === '') {
                throw new RuntimeException('Unit ' . $i . ' has no title or no text.');
            }
            $units[] = [trim($title), $body];
        }
        if (!$units) {
            throw new RuntimeException('The file has no "=== unit" sections.');
        }

        $also = preg_match('/^ALSO:\s*(.+)$/m', $text, $a) ? array_values(array_filter(array_map('trim', explode(';', $a[1])))) : [];

        return ['subject' => trim($m[1]), 'also' => $also, 'units' => $units];
    }

    /** Saves a parsed subject (replaces its units) and copies it into every matching module. Returns stats. */
    public static function import(array $parsed): array
    {
        $key = self::key($parsed['subject']);
        $also = array_map([self::class, 'key'], $parsed['also'] ?? []);
        $modules = DB::table('lms_modules')->get(['id', 'title'])->filter(fn ($m) => self::key($m->title) === $key);
        if ($modules->isEmpty()) {
            throw new RuntimeException('No course module is called "' . $parsed['subject'] . '".');
        }

        return DB::transaction(function () use ($parsed, $key, $also) {
            $keep = [];
            foreach ($parsed['units'] as $i => [$title, $body]) {
                $pos = $i + 1;
                $row = ['subject_title' => $parsed['subject'], 'also_keys' => $also ? json_encode(array_values($also)) : null, 'title' => mb_substr($title, 0, 250), 'body' => $body,
                    'words' => str_word_count(strip_tags($body)), 'is_published' => true, 'updated_at' => now()];
                $id = DB::table('lms_materials')->where('subject_key', $key)->where('position', $pos)->value('id');
                if ($id) {
                    DB::table('lms_materials')->where('id', $id)->update($row);
                } else {
                    $id = DB::table('lms_materials')->insertGetId($row + ['subject_key' => $key, 'position' => $pos, 'created_at' => now()]);
                }
                $keep[] = $id;
            }
            // Units dropped from the file are taken out of the courses (kept as unpublished).
            DB::table('lms_materials')->where('subject_key', $key)->whereNotIn('id', $keep)->update(['is_published' => false, 'updated_at' => now()]);

            return ['units' => count($keep), 'words' => (int) DB::table('lms_materials')->whereIn('id', $keep)->sum('words')] + self::sync($key, $also);
        });
    }

    /** Puts the subject's material into every module with that subject (or an ALSO name): one lesson per unit, after the syllabus guide. */
    public static function sync(string $key, array $alsoKeys = []): array
    {
        $materials = DB::table('lms_materials')->where('subject_key', $key)->orderBy('position')->get();
        $keys = array_merge([$key], $alsoKeys);
        $modules = DB::table('lms_modules')->get(['id', 'title'])->filter(fn ($m) => in_array(self::key($m->title), $keys, true));
        $added = $updated = 0;
        foreach ($modules as $mod) {
            $base = (int) DB::table('lms_lessons')->where('lms_module_id', $mod->id)->whereNull('material_id')->min('position');
            foreach ($materials as $mat) {
                $row = ['title' => $mat->title, 'type' => 'text', 'body' => $mat->body, 'duration_min' => max(5, (int) ceil($mat->words / 130)),
                    'position' => $base + $mat->position, 'is_published' => (bool) $mat->is_published, 'updated_at' => now()];
                $lid = DB::table('lms_lessons')->where('lms_module_id', $mod->id)->where('material_id', $mat->id)->value('id');
                if ($lid) {
                    DB::table('lms_lessons')->where('id', $lid)->update($row);
                    $updated++;
                } else {
                    DB::table('lms_lessons')->insert($row + ['lms_module_id' => $mod->id, 'material_id' => $mat->id, 'created_by_type' => 'system', 'created_by' => 0, 'created_at' => now()]);
                    $added++;
                }
            }
            // Teacher-added lessons that came after the syllabus guide stay after the material.
            $after = $base + $materials->count();
            DB::table('lms_lessons')->where('lms_module_id', $mod->id)->whereNull('material_id')->where('position', '>', $base)->where('position', '<=', $after)
                ->increment('position', $materials->count());
        }

        return ['modules' => $modules->count(), 'lessons_added' => $added, 'lessons_updated' => $updated];
    }

    /** Safe HTML for a material body. */
    public static function html(?string $body): string
    {
        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", trim((string) $body)));
        $out = [];
        $para = [];
        $list = null;   // 'ul' | 'ol'
        $table = [];
        $inline = function (string $s): string {
            $s = e($s);

            return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $s);
        };
        $flush = function () use (&$out, &$para, &$list, &$table, $inline) {
            if ($para) {
                $out[] = '<p>' . implode('<br>', array_map($inline, $para)) . '</p>';
                $para = [];
            }
            if ($list) {
                $out[] = '</' . $list . '>';
                $list = null;
            }
            if ($table) {
                $html = '<div class="table-responsive"><table class="table table-sm table-bordered lm-table">';
                foreach ($table as $i => $cells) {
                    $tag = $i === 0 ? 'th' : 'td';
                    $html .= ($i === 0 ? '<thead>' : ($i === 1 ? '<tbody>' : '')) . '<tr>' . implode('', array_map(fn ($c) => "<$tag>" . $inline(trim($c)) . "</$tag>", $cells)) . '</tr>' . ($i === 0 ? '</thead>' : '');
                }
                $out[] = $html . (count($table) > 1 ? '</tbody>' : '') . '</table></div>';
                $table = [];
            }
        };
        foreach ($lines as $raw) {
            $m = $n = null;
            $line = rtrim($raw);
            $t = ltrim($line);
            if ($t === '') {
                $flush();
                continue;
            }
            if (preg_match('/^(#{2,3})\s+(.+)$/u', $t, $m)) {
                $flush();
                $h = strlen($m[1]) === 2 ? 'h3' : 'h4';
                $out[] = "<$h class=\"lm-h\">" . $inline($m[2]) . "</$h>";
                continue;
            }
            if (str_starts_with($t, '|')) {
                if ($para || $list) {
                    $tmp = $table; $table = []; $flush(); $table = $tmp;
                }
                if (preg_match('/^\|[\s:|-]+\|?$/', $t)) {
                    continue;   // |---|---| separator
                }
                $table[] = explode('|', trim($t, '|'));
                continue;
            }
            if ($table) {
                $flush();
            }
            if (preg_match('/^>\s?(.*)$/u', $t, $m)) {
                $flush();
                if (preg_match('/^In India:\s*(.*)$/u', $m[1], $in)) {
                    $out[] = '<div class="lm-india"><strong class="lm-india-tag">In India</strong> ' . $inline($in[1]) . '</div>';
                } else {
                    $out[] = '<div class="lm-key"><i class="bi bi-lightbulb me-1" aria-hidden="true"></i>' . $inline($m[1]) . '</div>';
                }
                continue;
            }
            if (preg_match('/^(?:[-•*])\s+(.+)$/u', $t, $m) || preg_match('/^(\d+)[.)]\s+(.+)$/u', $t, $n)) {
                $kind = isset($n) && $n ? 'ol' : 'ul';
                $text = $kind === 'ol' ? $n[2] : $m[1];
                $start = $kind === 'ol' ? (int) $n[1] : 1;
                if ($para) {
                    $out[] = '<p>' . implode('<br>', array_map($inline, $para)) . '</p>';
                    $para = [];
                }
                if ($list !== $kind) {
                    if ($list) {
                        $out[] = '</' . $list . '>';
                    }
                    $out[] = '<' . $kind . ($start > 1 ? ' start="' . $start . '"' : '') . '>';
                    $list = $kind;
                }
                $out[] = '<li>' . $inline($text) . '</li>';
                $n = null;
                continue;
            }
            $n = null;
            if ($list) {
                $out[] = '</' . $list . '>';
                $list = null;
            }
            $para[] = $t;
        }
        $flush();

        return '<div class="lm-body">' . implode("\n", $out) . '</div>';
    }

    /**
     * The body as plain blocks (for slides, audio and the public outline):
     * ['h2'|'h3'|'p'|'key'|'india', text] · ['ul', items] · ['ol', items, start] · ['table', rows].
     * Text keeps **bold** markers; callers strip them.
     */
    public static function tokens(?string $body): array
    {
        $blocks = [];
        $para = [];
        $list = null;
        $table = [];
        $flush = function () use (&$blocks, &$para, &$list, &$table) {
            if ($para) {
                $blocks[] = ['p', implode(' ', $para)];
                $para = [];
            }
            if ($list) {
                $blocks[] = $list;
                $list = null;
            }
            if ($table) {
                $blocks[] = ['table', $table];
                $table = [];
            }
        };
        foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", trim((string) $body))) as $raw) {
            $t = trim($raw);
            if ($t === '') {
                $flush();
                continue;
            }
            if (preg_match('/^(#{2,3})\s+(.+)$/u', $t, $m)) {
                $flush();
                $blocks[] = [strlen($m[1]) === 2 ? 'h2' : 'h3', $m[2]];
                continue;
            }
            if (str_starts_with($t, '|')) {
                if ($para || $list) {
                    $tmp = $table; $table = []; $flush(); $table = $tmp;
                }
                if (!preg_match('/^\|[\s:|-]+\|?$/', $t)) {
                    $table[] = array_map('trim', explode('|', trim($t, '|')));
                }
                continue;
            }
            if ($table) {
                $flush();
            }
            if (preg_match('/^>\s?(.*)$/u', $t, $m)) {
                $flush();
                $blocks[] = preg_match('/^In India:\s*(.*)$/u', $m[1], $in) ? ['india', $in[1]] : ['key', $m[1]];
                continue;
            }
            if (preg_match('/^[-•*]\s+(.+)$/u', $t, $m) || preg_match('/^(\d+)[.)]\s+(.+)$/u', $t, $n)) {
                $kind = !empty($n) ? 'ol' : 'ul';
                if ($para) {
                    $blocks[] = ['p', implode(' ', $para)];
                    $para = [];
                }
                if (!$list || $list[0] !== $kind) {
                    if ($list) {
                        $blocks[] = $list;
                    }
                    $list = $kind === 'ol' ? ['ol', [], (int) $n[1]] : ['ul', []];
                }
                $list[1][] = $kind === 'ol' ? $n[2] : $m[1];
                $n = null;
                continue;
            }
            $n = null;
            if ($list) {
                $blocks[] = $list;
                $list = null;
            }
            $para[] = $t;
        }
        $flush();

        return $blocks;
    }

    /** URL slug of a subject (public outline page). */
    public static function slug(string $subjectTitle): string
    {
        return \Illuminate\Support\Str::slug(str_replace('&', ' and ', $subjectTitle)) ?: 'subject';
    }

    /** Learning goals of a unit: the list under its "What you will learn" heading. */
    public static function goals(?string $body): array
    {
        $tokens = self::tokens($body);
        foreach ($tokens as $i => $b) {
            if (in_array($b[0], ['h2', 'h3'], true) && stripos($b[1], 'what you will learn') !== false) {
                $next = $tokens[$i + 1] ?? null;

                return $next && in_array($next[0], ['ul', 'ol'], true) ? array_map(fn ($s) => str_replace('**', '', $s), $next[1]) : [];
            }
        }

        return [];
    }

    /** Section headings of a unit (numbered "## 1. …" sections; not the learning goals, summary or questions). */
    public static function sections(?string $body): array
    {
        $out = [];
        foreach (self::tokens($body) as $b) {
            if ($b[0] === 'h2' && !preg_match('/what you will learn|^summary|check your understanding|^answers|how to use this guide|self-check/i', $b[1])) {
                $out[] = str_replace('**', '', preg_replace('/^\d+(\.\d+)*\.?\s*/', '', $b[1]));
            }
        }

        return $out;
    }

    /** Published subjects for the public outline pages: slug => [title, key, also keys, units, words]. */
    public static function subjects(): \Illuminate\Support\Collection
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('lms_materials')) {
            return collect();
        }

        return DB::table('lms_materials')->where('is_published', true)->orderBy('subject_title')->orderBy('position')->get()
            ->groupBy('subject_key')->map(function ($units) {
                $first = $units->first();

                return (object) ['slug' => self::slug($first->subject_title), 'title' => $first->subject_title, 'key' => $first->subject_key,
                    'also' => json_decode((string) ($first->also_keys ?? ''), true) ?: [], 'units' => $units->values(),
                    'words' => (int) $units->sum('words'), 'audio_sec' => (int) $units->sum('audio_sec'), 'updated_at' => $units->max('updated_at')];
            })->keyBy('slug');
    }
}
