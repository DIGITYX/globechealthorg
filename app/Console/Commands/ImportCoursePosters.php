<?php

namespace App\Console\Commands;

use App\Models\CourseContent;
use App\Models\CreateCourse;
use App\Support\ImageCompressor;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;

/**
 * Imports the course posters listed in resources/course-posters/manifest.json
 * into course_contents, so they appear as "trending courses" cards on /courses
 * and each gets its own detail page at /course/{id}.
 *
 * Safe to run again: rows are matched on poster_key, so a second run updates
 * the card instead of adding a duplicate. Nothing is ever deleted — a card the
 * office no longer wants is hidden from the admin panel (is_visible = 0).
 *
 * The image itself is only stored once; pass --refresh-images to replace it
 * when a poster has been redrawn.
 *
 *   php artisan courses:posters --dir=/path/to/poster/images
 */
class ImportCoursePosters extends Command
{
    protected $signature = 'courses:posters
        {--dir= : Folder holding the poster image files named in the manifest}
        {--manifest= : Manifest path (default resources/course-posters/manifest.json)}
        {--refresh-images : Replace the stored image even when the card already has one}
        {--thumbs : Only make the missing card thumbnails, then stop}
        {--dry-run : Report what would change without writing anything}';

    protected $description = 'Import course posters into the trending-courses cards';

    public function handle(): int
    {
        if ($this->option('thumbs')) {
            return $this->backfillThumbnails((bool) $this->option('dry-run'));
        }

        $manifestPath = $this->option('manifest') ?: resource_path('course-posters/manifest.json');
        if (!is_file($manifestPath)) {
            $this->error("Manifest not found: {$manifestPath}");
            return self::FAILURE;
        }

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        if (!is_array($manifest) || !isset($manifest['posters']) || !is_array($manifest['posters'])) {
            $this->error('Manifest is not valid JSON, or has no "posters" list.');
            return self::FAILURE;
        }

        $dir = rtrim((string) ($this->option('dir') ?: resource_path('course-posters')), '/\\');
        $dryRun = (bool) $this->option('dry-run');
        $refresh = (bool) $this->option('refresh-images');

        // Cards not in the manifest (added by hand in the admin panel) keep
        // whatever order they were given. Manifest entries normally carry an
        // explicit rank; the fallback below only matters for an entry without
        // one, and is stable across runs because it ignores imported rows.
        $baseOrder = (int) CourseContent::whereNull('poster_key')->max('display_order');

        $created = $updated = $skipped = 0;
        $missingImages = [];
        $missingCourses = [];
        $durationMismatch = [];

        foreach (array_values($manifest['posters']) as $index => $poster) {
            $key = trim((string) ($poster['key'] ?? ''));
            $title = trim((string) ($poster['title'] ?? ''));
            $file = trim((string) ($poster['file'] ?? ''));

            if ($key === '' || $title === '' || $file === '') {
                $this->warn("Skipped entry #{$index}: key, title and file are all required.");
                $skipped++;
                continue;
            }

            $course = null;
            if (!empty($poster['course_id'])) {
                $course = CreateCourse::find((int) $poster['course_id']);
                if (!$course) {
                    $missingCourses[] = "{$key} -> create_courses #{$poster['course_id']}";
                }
            }

            $posterDuration = trim((string) ($poster['poster_duration'] ?? ''));
            if ($course && $posterDuration !== '' && !$this->durationsAgree($posterDuration, (string) $course->choose_duration)) {
                $durationMismatch[] = sprintf(
                    '%s: poster says "%s", course master says "%s"',
                    $key,
                    $posterDuration,
                    $course->choose_duration,
                );
            }

            $card = CourseContent::where('poster_key', $key)->first();

            $data = [
                'poster_key' => $key,
                'course_title' => $title,
                'academic_course_id' => $course?->id,
                'about_course' => $this->aboutLine($course, $poster),
                'course_img_tags' => $this->imageTags($title, $course),
                'display_order' => isset($poster['rank'])
                    ? (int) $poster['rank']
                    : $baseOrder + $index + 1,
            ];

            $needsImage = $refresh || !$card || !$card->course_img;
            if ($needsImage) {
                $imagePath = $dir . DIRECTORY_SEPARATOR . $file;
                if (!is_file($imagePath)) {
                    $missingImages[] = $file;
                    if (!$card) {
                        // No row and no image: there is nothing to show.
                        $skipped++;
                        continue;
                    }
                } elseif (!$dryRun) {
                    $stored = ImageCompressor::storePublic(
                        new UploadedFile($imagePath, $file, null, null, true),
                        'landingcourse',
                    );
                    $data['course_img'] = $stored;
                    // Small copy for the card, so /courses does not make a
                    // phone download 38 full-size posters.
                    $data['course_img_thumb'] = ImageCompressor::thumbnail($stored);
                }
            }

            if ($dryRun) {
                $this->line(($card ? 'update ' : 'create ') . $key . '  ' . $title);
                $card ? $updated++ : $created++;
                continue;
            }

            if ($card) {
                $card->fill($data)->save();
                $updated++;
            } else {
                $data['is_visible'] = true;
                CourseContent::create($data);
                $created++;
            }
        }

        $this->info(sprintf('%s: %d created, %d updated, %d skipped.', $dryRun ? 'Dry run' : 'Done', $created, $updated, $skipped));

        if ($missingImages) {
            $this->warn('Image files not found in ' . $dir . ': ' . implode(', ', $missingImages));
        }
        if ($missingCourses) {
            $this->warn('Course master rows not found: ' . implode('; ', $missingCourses));
        }
        if ($durationMismatch) {
            $this->warn('Poster and course master disagree on duration — fix one side:');
            foreach ($durationMismatch as $line) {
                $this->warn('  ' . $line);
            }
        }

        return self::SUCCESS;
    }

    /**
     * Makes the small card copy for any card that has a poster but no
     * thumbnail yet — cards added before thumbnails existed, or through the
     * admin form. A card whose thumbnail cannot be made keeps using the full
     * image, so this can be run as often as you like.
     */
    private function backfillThumbnails(bool $dryRun): int
    {
        $cards = CourseContent::whereNotNull('course_img')
            ->where('course_img', '<>', '')
            ->where(function ($q) {
                $q->whereNull('course_img_thumb')->orWhere('course_img_thumb', '');
            })
            ->get();

        $made = $failed = 0;
        foreach ($cards as $card) {
            if ($dryRun) {
                $this->line('would thumbnail #' . $card->id . '  ' . $card->heading);
                $made++;
                continue;
            }

            $thumb = ImageCompressor::thumbnail((string) $card->course_img);
            if ($thumb === null) {
                $this->warn('could not thumbnail #' . $card->id . ' (' . $card->course_img . ') — the card keeps the full image');
                $failed++;
                continue;
            }
            $card->forceFill(['course_img_thumb' => $thumb])->save();
            $made++;
        }

        $this->info(sprintf('%s: %d thumbnail(s), %d could not be made.', $dryRun ? 'Dry run' : 'Done', $made, $failed));

        return self::SUCCESS;
    }

    /**
     * The short summary under the title. For a linked card it is built from the
     * course master, so it can never drift from the real duration, department
     * or eligibility. For an unlinked poster it is whatever the manifest says
     * the poster itself claims.
     */
    private function aboutLine(?CreateCourse $course, array $poster): string
    {
        if (!$course) {
            return trim((string) ($poster['about'] ?? $poster['title'] ?? ''));
        }

        $parts = [];
        $length = trim((string) ($course->course_level ?: $course->choose_duration));
        if ($length !== '') {
            $parts[] = "{$course->academic_course_name} is a {$length} programme";
        } else {
            $parts[] = "{$course->academic_course_name} is a programme";
        }
        if (trim((string) $course->department) !== '') {
            $parts[0] .= " in the {$course->department} department";
        }
        $line = $parts[0] . '.';

        if (trim((string) $course->choose_eligibility) !== '') {
            $line .= " Eligibility: {$course->choose_eligibility}.";
        }

        return $line;
    }

    /** Keyword/alt text for the poster image — the card heading now lives in course_title. */
    private function imageTags(string $title, ?CreateCourse $course): string
    {
        $tags = [$title];
        if ($course) {
            if (trim((string) $course->academic_course_name) !== '' && $course->academic_course_name !== $title) {
                $tags[] = $course->academic_course_name;
            }
            if (trim((string) $course->academic_course_short_name) !== '') {
                $tags[] = $course->academic_course_short_name;
            }
            if (trim((string) $course->department) !== '') {
                $tags[] = $course->department;
            }
        }
        $tags[] = 'allied healthcare course';

        return implode(', ', array_unique($tags));
    }

    /**
     * Compares a poster's duration line with the master's. The poster often
     * adds an internship ("1 Year + 3 months Internship") and writes months
     * where the master writes years, so only the leading course length is
     * compared, in months.
     */
    private function durationsAgree(string $poster, string $master): bool
    {
        $toMonths = static function (string $value): ?int {
            if (!preg_match('/(\d+)\s*(year|yr|month|mo)/i', $value, $m)) {
                return null;
            }
            $n = (int) $m[1];
            return stripos($m[2], 'y') === 0 ? $n * 12 : $n;
        };

        $a = $toMonths($poster);
        $b = $toMonths($master);

        return $a === null || $b === null || $a === $b;
    }
}
