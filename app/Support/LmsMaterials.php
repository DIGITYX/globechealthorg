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
                $row = ['subject_title' => $parsed['subject'], 'title' => mb_substr($title, 0, 250), 'body' => $body,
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
                $out[] = '<div class="lm-key"><i class="bi bi-lightbulb me-1" aria-hidden="true"></i>' . $inline($m[1]) . '</div>';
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
}
