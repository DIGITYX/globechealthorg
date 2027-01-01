<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * The site assistant's optional writer: a free hosted model (Google Gemini or
 * Groq) that puts the Council's own records into a proper answer.
 *
 * It never adds knowledge. AssistantService finds the records; this class is
 * given those records and the visitor's question, and may use nothing else. When
 * the records do not cover the question it is told to say so, which is the same
 * thing the rule-based answer does. If the key is missing, the quota is spent,
 * the call fails or the reply is not usable, the rule-based answer stands - so
 * the assistant is never worse off for having this turned on.
 *
 * The provider, key and model are set by the office under Admin -> Integrations
 * and stored encrypted (AppSecrets). No model name is hard-coded: both providers
 * rename their models often, so the panel lists what the account can actually
 * use and the office picks one.
 */
final class CouncilAi
{
    /** Questions a visitor asks go to the provider, so the free quota is protected. */
    public const PER_HOUR = 150;

    /** The same question is answered from cache for this long. */
    public const CACHE_HOURS = 12;

    public const PROVIDERS = ['gemini' => 'Google Gemini (free tier)', 'groq' => 'Groq (free tier)'];

    public static function provider(): ?string
    {
        $p = AppSecrets::get('council_ai_provider');

        return isset(self::PROVIDERS[(string) $p]) ? (string) $p : null;
    }

    /**
     * The model to use: the office's choice, or a sensible free one from the
     * provider's own list when they have saved a key but not yet picked.
     * Without this, a saved key sits there doing nothing.
     */
    public static function model(): ?string
    {
        $m = trim((string) AppSecrets::get('council_ai_model'));

        return $m === '' ? self::recommended() : $m;
    }

    /** What the office actually chose, or null. Used by the panel's dropdown. */
    public static function chosenModel(): ?string
    {
        $m = trim((string) AppSecrets::get('council_ai_model'));

        return $m === '' ? null : $m;
    }

    /**
     * The cheapest capable text model the account can use.
     *
     * Names are read from the provider, never assumed. Preview, image, audio,
     * tts and embedding variants are dropped: several of them accept the same
     * call and then answer with something that is not an answer. Among what is
     * left, "lite" is preferred over "flash", and the highest version wins -
     * a newer lite model is both cheaper and better than an older one.
     */
    /**
     * The model to use when the office has not picked one.
     *
     * Picked from what the provider actually reports about each model, not from
     * a name written into this file - a hard-coded name rots the day the
     * provider retires it. Groq describes every model fully (what it takes in
     * and puts out, whether it can return JSON, its context window, its price),
     * so the choice there is made on that evidence: the cheapest model that can
     * do the job. Gemini reports almost nothing, so for Gemini the name is all
     * there is and the small/fast tier is read off it.
     */
    public static function recommended(): ?string
    {
        $catalogue = self::catalogue();
        if ($catalogue === []) {
            return null;
        }

        if (self::provider() === 'gemini') {
            $usable = array_values(array_filter(array_keys($catalogue), function ($m) {
                $m = strtolower($m);
                if (!str_contains($m, 'flash') && !str_contains($m, 'lite') && !str_contains($m, 'instant')) {
                    return false;
                }

                return !preg_match('/image|audio|tts|vision|embed|guard|live|realtime|preview|exp|thinking|search/', $m);
            }));
            if ($usable === []) {
                return null;
            }
            usort($usable, function ($a, $b) {
                $rank = fn ($m) => str_contains(strtolower($m), 'lite') ? 0 : 1;
                if ($rank($a) !== $rank($b)) {
                    return $rank($a) <=> $rank($b);
                }
                // Highest version number first: "3.5" beats "2.5".
                $ver = function ($m) {
                    preg_match('/(\d+(?:\.\d+)?)/', $m, $x);

                    return (float) ($x[1] ?? 0);
                };

                return $ver($b) <=> $ver($a);
            });

            return $usable[0];
        }

        $usable = array_filter($catalogue, fn ($meta, $name) => self::canAnswer($name, (array) $meta), ARRAY_FILTER_USE_BOTH);
        if ($usable === []) {
            return null;
        }
        uasort($usable, function ($a, $b) {
            // Cheapest first; where the price is the same or unstated, the
            // roomier context window wins.
            $cost = fn ($m) => (float) (($m['pricing']['prompt'] ?? null) ?? 1);
            if ($cost($a) !== $cost($b)) {
                return $cost($a) <=> $cost($b);
            }

            return (int) ($b['context_window'] ?? 0) <=> (int) ($a['context_window'] ?? 0);
        });

        return (string) array_key_first($usable);
    }

    /**
     * Can this model do the assistant's one job - read the Council's records and
     * write back a short JSON answer?
     *
     * Everything here is checked against what the provider said, except the last
     * line. No provider marks a model as "a classifier, not a writer", yet a
     * safety or moderation model passes every other test and then returns a
     * verdict instead of an answer, so those are ruled out by name.
     */
    private static function canAnswer(string $name, array $meta): bool
    {
        if (($meta['active'] ?? true) !== true) {
            return false;
        }
        $in = (array) ($meta['input_modalities'] ?? ['text']);
        $out = (array) ($meta['output_modalities'] ?? ['text']);
        if (!in_array('text', $in, true) || $out !== ['text']) {
            return false;
        }
        $features = (array) ($meta['supported_features'] ?? []);
        if ($features !== [] && !in_array('json_mode', $features, true)) {
            return false;
        }
        // A records sheet plus the question; anything smaller cannot hold them.
        if ((int) ($meta['context_window'] ?? 0) < 8192) {
            return false;
        }

        return !preg_match('/guard|safety|moderat|embed|rerank|whisper|transcri|speech|\btts\b/i', $name . ' ' . (string) ($meta['name'] ?? ''));
    }

    private static function key(): ?string
    {
        $k = trim((string) AppSecrets::get('council_ai_key'));

        return $k === '' ? null : $k;
    }

    public static function configured(): bool
    {
        return self::provider() !== null && self::key() !== null;
    }

    public static function enabled(): bool
    {
        return self::configured() && self::model() !== null;
    }

    /* ------------------------------- Models -------------------------------- */

    /**
     * The models this account may actually call, straight from the provider.
     * Empty when the key is wrong or the provider cannot be reached.
     */
    /**
     * The provider's own model list: name => everything the provider says about
     * that model.
     *
     * Kept whole instead of flattened to names, because recommended() decides on
     * those details. The cache key carries a ":2" because an earlier version
     * stored a plain list of names here and the two shapes must not be mixed up.
     */
    private static function catalogue(bool $fresh = false): array
    {
        $provider = self::provider();
        $key = self::key();
        if (!$provider || !$key) {
            return [];
        }
        $cacheKey = 'council-ai-models:2:' . $provider . ':' . sha1($key);
        if ($fresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, 3600, function () use ($provider, $key) {
            try {
                $out = [];
                if ($provider === 'gemini') {
                    $rows = (array) (Http::timeout(10)
                        ->get('https://generativelanguage.googleapis.com/v1beta/models', ['key' => $key, 'pageSize' => 200])
                        ->json('models') ?? []);
                    foreach ($rows as $m) {
                        // Only the ones that can answer a question at all.
                        if (!in_array('generateContent', (array) ($m['supportedGenerationMethods'] ?? []), true)) {
                            continue;
                        }
                        $name = (string) preg_replace('#^models/#', '', (string) ($m['name'] ?? ''));
                        if ($name !== '') {
                            $out[$name] = (array) $m;
                        }
                    }
                } else {
                    $rows = (array) (Http::timeout(10)->withToken($key)
                        ->get('https://api.groq.com/openai/v1/models')
                        ->json('data') ?? []);
                    foreach ($rows as $m) {
                        $id = (string) ($m['id'] ?? '');
                        if ($id !== '') {
                            $out[$id] = (array) $m;
                        }
                    }
                }
                ksort($out);

                return $out;
            } catch (Throwable $e) {
                report($e);

                return [];
            }
        });
    }

    /** Model names for the panel's dropdown, in alphabetical order. */
    public static function models(bool $fresh = false): array
    {
        return array_keys(self::catalogue($fresh));
    }

    /** Why the panel cannot list models, in words the office can act on. */
    public static function modelProblem(): ?string
    {
        if (!self::configured()) {
            return 'Choose a provider and save its key first.';
        }

        return self::models() === [] ? 'The provider did not accept that key, or could not be reached. Check the key and try again.' : null;
    }

    /* ------------------------------- Answering ------------------------------ */

    /**
     * An answer built only from $records, or null to leave the rule-based answer alone.
     *
     * @param  string  $records  The Council's own facts, already gathered.
     * @return array{answer:string, points:array}|null
     */
    public static function answer(string $question, string $records): ?array
    {
        if (!self::enabled() || trim($records) === '') {
            return null;
        }
        $model = (string) self::model();
        $system = self::system();
        // The instructions are part of the key: change them and yesterday's
        // answers must not be served for the next twelve hours.
        $cacheKey = 'council-ai:' . sha1(self::provider() . '|' . $model . '|' . sha1($system) . '|' . $question . '|' . $records);
        $hit = Cache::get($cacheKey);
        if (is_array($hit)) {
            return $hit;
        }
        if (!self::withinQuota()) {
            return null;
        }

        try {
            $text = self::call($model, $system, self::user($question, $records));
            $out = self::parse($text);
            if ($out !== null) {
                Cache::put($cacheKey, $out, now()->addHours(self::CACHE_HOURS));
            }

            return $out;
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /** One hour's worth of calls, counted so a free quota is not burned through. */
    private static function withinQuota(): bool
    {
        $key = 'council-ai-calls:' . now()->format('YmdH');
        $used = (int) Cache::get($key, 0);
        if ($used >= self::PER_HOUR) {
            return false;
        }
        Cache::put($key, $used + 1, now()->addHours(2));

        return true;
    }

    private static function system(): string
    {
        return 'You answer questions from visitors to the website of ' . org_name('Globe Allied Healthcare Skill Council')
            . ', a healthcare skill education council in India.'
            . "\n\nYou may use ONLY the COUNCIL RECORDS given in the next message. They are the whole of what you know."
            . ' If the records answer only part of the question, give that part and say the office will answer the rest'
            . ' - do not throw away what the records do hold because one detail is missing.'
            . ' If they answer none of it, say plainly that the Council\'s records do not cover it and that the office will answer.'
            . ' Never invent or estimate a fee, date, duration, eligibility rule, recognition, approval, accreditation, name, address or phone number.'
            . ' Never say a qualification is accepted by any government, employer or university unless the records say so in those words.'
            . "\n\nAnswer in the language the question is written in: Bengali in Bengali script, Hindi in Devanagari, otherwise English."
            . ' Write plainly, for someone who may be the first in their family to study further. No greetings, no sign-off, no flattery.'
            . "\n\nReply with JSON only, in this shape:"
            . ' {"answer": "one short paragraph, at most 60 words", "points": ["at most 4 short lines, each under 20 words"]}'
            . ' Put figures and conditions in points, not in the paragraph. Use [] when there is nothing to list.';
    }

    private static function user(string $question, string $records): string
    {
        return "COUNCIL RECORDS\n" . $records . "\n\nVISITOR'S QUESTION\n" . $question;
    }

    /** One request to whichever provider is configured. Returns the raw reply text. */
    private static function call(string $model, string $system, string $user): string
    {
        $key = (string) self::key();

        if (self::provider() === 'gemini') {
            $res = Http::timeout(12)->asJson()->post(
                'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent?key=' . urlencode($key),
                [
                    'systemInstruction' => ['parts' => [['text' => $system]]],
                    'contents' => [['role' => 'user', 'parts' => [['text' => $user]]]],
                    'generationConfig' => ['temperature' => 0.2, 'maxOutputTokens' => 500, 'responseMimeType' => 'application/json'],
                ]
            );
            if (!$res->successful()) {
                throw new \RuntimeException('Gemini answered ' . $res->status() . ': ' . mb_substr((string) $res->body(), 0, 200));
            }

            return (string) $res->json('candidates.0.content.parts.0.text');
        }

        $res = Http::timeout(12)->withToken($key)->asJson()->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model,
            'temperature' => 0.2,
            'max_tokens' => 500,
            'response_format' => ['type' => 'json_object'],
            'messages' => [['role' => 'system', 'content' => $system], ['role' => 'user', 'content' => $user]],
        ]);
        if (!$res->successful()) {
            throw new \RuntimeException('Groq answered ' . $res->status() . ': ' . mb_substr((string) $res->body(), 0, 200));
        }

        return (string) $res->json('choices.0.message.content');
    }

    /** Usable JSON, or null so the rule-based answer is kept. */
    private static function parse(string $text): ?array
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }
        // Some models wrap the JSON in a fenced block however firmly they are told not to.
        if (preg_match('/\{.*\}/s', $text, $m)) {
            $text = $m[0];
        }
        $data = json_decode($text, true);
        $answer = trim((string) ($data['answer'] ?? ''));
        if (!is_array($data) || $answer === '' || mb_strlen($answer) > 900) {
            return null;
        }
        $points = [];
        foreach ((array) ($data['points'] ?? []) as $p) {
            $p = trim((string) (is_array($p) ? reset($p) : $p));
            if ($p !== '' && mb_strlen($p) <= 220) {
                $points[] = $p;
            }
        }

        return ['answer' => $answer, 'points' => array_slice($points, 0, 4)];
    }
}
