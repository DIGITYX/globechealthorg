<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * The institute's Google rating and reviews (Google Places API, New).
 * Google returns at most 5 reviews ("most relevant"). Without GOOGLE_PLACES_KEY
 * nothing is fetched and the page only links to the reviews on Google Maps.
 */
class GoogleReviews
{
    private const CACHE_MINUTES = 60;

    public static function enabled(): bool
    {
        return !brand_tenant() && (string) config('services.google_places.key') !== '';
    }

    /** ['rating', 'count', 'maps_url', 'write_url', 'reviews' => [...]] or null. */
    public static function get(): ?array
    {
        if (!self::enabled()) {
            return null;
        }

        return Cache::remember('google-reviews:v1', now()->addMinutes(self::CACHE_MINUTES), function () {
            try {
                $id = self::placeId();
                if (!$id) {
                    return null;
                }
                $res = Http::timeout(8)->withHeaders([
                    'X-Goog-Api-Key' => config('services.google_places.key'),
                    'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri,reviews',
                ])->get('https://places.googleapis.com/v1/places/' . rawurlencode($id), ['languageCode' => 'en']);
                if (!$res->ok()) {
                    report(new \RuntimeException('Google reviews: HTTP ' . $res->status() . ' ' . mb_substr($res->body(), 0, 300)));

                    return null;
                }
                $p = $res->json();
                $reviews = [];
                foreach ($p['reviews'] ?? [] as $r) {
                    $text = trim((string) ($r['originalText']['text'] ?? $r['text']['text'] ?? ''));
                    $reviews[] = [
                        'rating' => (int) ($r['rating'] ?? 0),
                        'text' => $text,
                        'when' => (string) ($r['relativePublishTimeDescription'] ?? ''),
                        'author' => (string) ($r['authorAttribution']['displayName'] ?? 'Google user'),
                        'author_url' => (string) ($r['authorAttribution']['uri'] ?? ''),
                        'photo' => (string) ($r['authorAttribution']['photoUri'] ?? ''),
                        'review_url' => (string) ($r['googleMapsUri'] ?? ''),
                    ];
                }

                return [
                    'rating' => isset($p['rating']) ? round((float) $p['rating'], 1) : null,
                    'count' => (int) ($p['userRatingCount'] ?? 0),
                    'maps_url' => (string) ($p['googleMapsUri'] ?? self::mapsUrl()),
                    'write_url' => 'https://search.google.com/local/writereview?placeid=' . rawurlencode($id),
                    'reviews' => $reviews,
                ];
            } catch (Throwable $e) {
                report($e);

                return null;
            }
        });
    }

    /** "Write a review" link: needs the place ID, else falls back to the Maps page. */
    public static function writeUrl(): string
    {
        $id = trim((string) config('services.google_places.place_id')) ?: (string) Cache::get('google-place-id', '');

        return $id !== '' ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode($id) : self::mapsUrl();
    }

    /** Link to the place on Google Maps (works without a key). */
    public static function mapsUrl(): string
    {
        return 'https://maps.google.com/?cid=' . config('services.google_places.cid');
    }

    /** The Google place ID: from .env, else looked up once by name (place IDs may be kept). */
    private static function placeId(): ?string
    {
        $id = trim((string) config('services.google_places.place_id'));
        if ($id !== '') {
            return $id;
        }

        return Cache::rememberForever('google-place-id', function () {
            $res = Http::timeout(8)->withHeaders([
                'X-Goog-Api-Key' => config('services.google_places.key'),
                'X-Goog-FieldMask' => 'places.id,places.displayName',
            ])->post('https://places.googleapis.com/v1/places:searchText', ['textQuery' => config('services.google_places.search')]);

            return $res->ok() ? ($res->json('places.0.id') ?: null) : null;
        }) ?: null;
    }
}
