<?php

namespace App\Support;

use App\Models\YoutubeContent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Popular Stories: the council's YouTube channel (@globechealth).
 *
 * New uploads are picked up daily from the channel's public RSS feed (no API
 * key). Thumbnails are served by YouTube's image CDN and the player loads only
 * when a visitor presses play, so the stories add almost no load to this site.
 */
class YoutubeChannel
{
    public const CHANNEL_ID = 'UCZ6WET2zOXwiolK5GTEPXzQ';
    public const CHANNEL_URL = 'https://www.youtube.com/@globechealth';

    public const CATEGORIES = [
        'classes' => 'Classes & Training',
        'courses' => 'Courses & Admission',
        'events' => 'Events & Campus',
        'shorts' => 'Shorts',
    ];

    /** Category from the title: classes, courses or events (shorts are a flag, not a category). */
    public static function classify(string $title): string
    {
        $t = Str::lower($title);
        if (preg_match('/\b(puja|camp|yoga|celebrat|festival|event|seminar|workshop|function)\b/', $t)) {
            return 'events';
        }
        if (preg_match('/\b(class(es)?|training|practical|lecture|session|theory|highlights|moments)\b/', $t) && !preg_match('/\b(admission|course details)\b/', $t)) {
            return 'classes';
        }

        return 'courses';
    }

    public static function thumb(string $videoId, string $size = 'mqdefault'): string
    {
        return 'https://i.ytimg.com/vi/' . rawurlencode($videoId) . '/' . $size . '.jpg';
    }

    public static function idFromUrl(?string $url): ?string
    {
        return $url && preg_match('~(?:youtu\.be/|v=|/shorts/|/embed/|/live/)([A-Za-z0-9_-]{11})~', $url, $m) ? $m[1] : null;
    }

    /**
     * Stories to show, newest first: channel videos plus any older manual rows.
     * Each item: id, title, description, date, duration, views, short, category, thumb, url.
     */
    public static function stories(?int $limit = null): Collection
    {
        $rows = YoutubeContent::query()->where(fn ($q) => $q->where('is_visible', true)->orWhereNull('is_visible'))
            ->orderByRaw('published_at IS NULL')->orderByDesc('published_at')->orderByDesc('id')
            ->when($limit, fn ($q) => $q->limit($limit))->get();

        return $rows->map(function ($r) {
            $id = $r->video_id ?: self::idFromUrl($r->video_url);
            if (!$id && !$r->video_img) {
                return null;
            }
            $title = trim((string) ($r->title ?: $r->video_img_tag)) ?: 'Globe Allied Healthcare video';
            $secs = (int) $r->duration_seconds;

            return [
                'id' => $id,
                'title' => $title,
                'description' => (string) $r->description,
                'date' => $r->published_at ? Carbon::parse($r->published_at) : null,
                'duration' => $secs ? ($secs >= 3600 ? gmdate('G:i:s', $secs) : ltrim(gmdate('i:s', $secs), '0')) : null,
                'iso_duration' => $secs ? 'PT' . intdiv($secs, 60) . 'M' . ($secs % 60) . 'S' : null,
                'views' => $r->views,
                'short' => (bool) $r->is_short,
                'category' => $r->is_short ? 'shorts' : ($r->category ?: self::classify($title)),
                'thumb' => $id ? self::thumb($id) : asset('storage/' . $r->video_img),
                'thumb_hq' => $id ? self::thumb($id, 'hqdefault') : asset('storage/' . $r->video_img),
                'url' => $id ? ($r->is_short ? 'https://www.youtube.com/shorts/' . $id : 'https://www.youtube.com/watch?v=' . $id) : $r->video_url,
            ];
        })->filter()->values();
    }

    /** Add new channel uploads from the RSS feed (latest 15). Returns how many were added. */
    public static function sync(): int
    {
        try {
            $res = Http::timeout(15)->withHeaders(['User-Agent' => ('Mozilla/5.0 (compatible; ' . org_short('GAHSC') . '-site/1.0)')])
                ->get('https://www.youtube.com/feeds/videos.xml', ['channel_id' => self::CHANNEL_ID]);
            if (!$res->ok()) {
                return 0;
            }
            $xml = @simplexml_load_string($res->body());
            if (!$xml) {
                return 0;
            }
        } catch (Throwable $e) {
            report($e);
            return 0;
        }

        $added = 0;
        foreach ($xml->entry as $entry) {
            $yt = $entry->children('http://www.youtube.com/xml/schemas/2015');
            $media = $entry->children('http://search.yahoo.com/mrss/');
            $id = (string) $yt->videoId;
            if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) {
                continue;
            }
            $title = trim((string) $entry->title);
            $link = (string) ($entry->link['href'] ?? '');
            $group = $media->group;   // media:* children stay in the media namespace
            $desc = isset($group->description) ? trim((string) $group->description) : '';
            $views = isset($group->community->statistics) ? (int) $group->community->statistics->attributes()->views : null;
            $short = str_contains($link, '/shorts/');

            $row = YoutubeContent::where('video_id', $id)->first();
            if ($row) {
                $row->update(['title' => $title, 'description' => $desc, 'views' => $views ?? $row->views]);
                continue;
            }
            YoutubeContent::create([
                'video_id' => $id, 'title' => $title, 'description' => $desc,
                'published_at' => Carbon::parse((string) $entry->published)->toDateString(),
                'views' => $views, 'is_short' => $short, 'category' => self::classify($title),
                'video_url' => $short ? 'https://www.youtube.com/shorts/' . $id : 'https://www.youtube.com/watch?v=' . $id,
                'video_img_tag' => Str::limit($title, 250, ''), 'is_visible' => true, 'source' => 'youtube',
            ]);
            $added++;
        }

        return $added;
    }
}
