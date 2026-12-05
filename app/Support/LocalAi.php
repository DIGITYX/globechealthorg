<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Free local AI: a small open model (Ollama) on our own server. Nothing leaves the server.
 * It only writes drafts — a person always reads and edits before anything is saved or sent.
 */
class LocalAi
{
    public const URL = 'http://127.0.0.1:11434';
    public const MODEL = 'qwen2.5:3b';
    public const MAX_RUNNING = 1;        // the server runs one at a time; others are told to wait
    public const PER_HOUR = 40;

    private const BASE = 'You help the staff of a healthcare and paramedical skill training institute in India. '
        . 'Write clear, simple English unless asked for another language. Be correct and careful; if you are not sure of a fact, say so. '
        . 'Never invent names, dates, fees, phone numbers or rules that you were not given. Do not add greetings like "Certainly".';

    public static function model(): string
    {
        return AppSecrets::get('ai_model') ?: self::MODEL;
    }

    public static function available(): bool
    {
        return Cache::remember('local-ai-up', 60, function () {
            try {
                $tags = Http::timeout(3)->get(self::URL . '/api/tags')->json('models') ?? [];

                return collect($tags)->pluck('name')->contains(self::model());
            } catch (Throwable $e) {
                return false;
            }
        });
    }

    /** Admin or any active staff member. */
    public static function actor(): ?array
    {
        if ($a = Auth::guard('admin')->user()) {
            return ['type' => 'admin', 'id' => (int) $a->getAuthIdentifier(), 'name' => 'Admin', 'role' => 'admin'];
        }
        $s = Auth::guard('staff')->user();

        return $s && $s->is_active ? ['type' => 'staff', 'id' => (int) $s->id, 'name' => $s->name, 'role' => $s->role] : null;
    }

    /** NIOS material must come only from NIOS itself — the AI never writes it. */
    public static function touchesNios(string ...$texts): bool
    {
        return (bool) preg_match('/\bNIOS\b|national institute of open schooling/i', implode(' ', $texts));
    }

    /** [system, user, max tokens, json?] for a job kind and its input. */
    public static function prompt(string $kind, array $in): array
    {
        $lang = ['english' => 'simple English', 'bengali' => 'Bengali (Bangla script)', 'hindi' => 'Hindi (Devanagari script)'][$in['language'] ?? 'english'] ?? 'simple English';

        return match ($kind) {
            'mcq' => [self::BASE . ' You write multiple-choice exam questions for students. Every question has exactly 4 options and exactly one correct option. '
                . 'Reply ONLY with JSON: {"questions":[{"question":"...","options":["...","...","...","..."],"answer":0,"explanation":"..."}]} where answer is the 0-based index of the correct option.',
                'Course: ' . ($in['course'] ?: 'general') . "\nTopic: " . $in['topic'] . "\nDifficulty: " . $in['difficulty'] . "\nNumber of questions: " . $in['count']
                . (!empty($in['source']) ? "\nUse ONLY this study material:\n" . $in['source'] : ''), 260 * (int) $in['count'] + 100, true],
            'notice' => [self::BASE . ' You write short official notices for an institute notice board or WhatsApp group. Use a title line, then short paragraphs or points. Keep it under 180 words.',
                'Write a notice in ' . $lang . ' for: ' . $in['audience'] . "\nAbout: " . $in['topic'] . (!empty($in['points']) ? "\nIt must include: " . $in['points'] : ''), 450, false],
            'reply' => [self::BASE . ' You draft polite, short replies to messages from students, parents or study centres. Answer what was asked. If information is missing, say the office will check and reply.',
                'Write a reply in ' . $lang . " to this message:\n\"" . $in['message'] . '"' . (!empty($in['points']) ? "\nThe reply should say: " . $in['points'] : ''), 400, false],
            'simplify' => [self::BASE . ' You rewrite text so a student can understand it easily. Keep every fact; do not add new facts.',
                'Rewrite this in ' . $lang . ", in easy words:\n" . $in['text'], 700, false],
            'doubt' => [self::BASE . ' You are helping a teacher answer a student\'s study doubt. Explain step by step in easy words, with a short example if it helps. Under 200 words. The teacher will check it before sending.',
                'Course: ' . ($in['course'] ?: '-') . "\nSubject: " . ($in['subject'] ?: '-') . "\nStudent's question: " . $in['title'] . "\n" . $in['body'], 500, false],
            'support' => [self::BASE . ' You draft a reply for the institute help desk. Be polite and short. Do not promise anything that is not certain; say the office will check where needed.',
                'Area: ' . $in['category'] . "\nSubject: " . $in['subject'] . "\nConversation so far:\n" . $in['thread'], 400, false],
        };
    }

    /** Runs a queued job to the end (called after the response was sent). */
    public static function run(int $jobId): void
    {
        $job = DB::table('ai_jobs')->where('id', $jobId)->first();
        if (!$job || $job->status !== 'queued') {
            return;
        }
        @set_time_limit(140);
        DB::table('ai_jobs')->where('id', $jobId)->update(['status' => 'running']);
        $t0 = microtime(true);
        try {
            [$system, $user, $max, $json] = self::prompt($job->kind, json_decode($job->input, true));
            $res = Http::timeout(130)->post(self::URL . '/api/chat', array_filter([
                'model' => self::model(), 'stream' => false, 'format' => $json ? 'json' : null,
                'messages' => [['role' => 'system', 'content' => $system], ['role' => 'user', 'content' => $user]],
                'options' => ['num_predict' => min($max, 2400), 'temperature' => $json ? 0.3 : 0.5],
            ], fn ($v) => $v !== null));
            if (!$res->successful()) {
                throw new \RuntimeException('AI server answered ' . $res->status());
            }
            $text = trim((string) $res->json('message.content'));
            if ($job->kind === 'mcq') {
                $text = json_encode(['questions' => self::cleanMcq($text)], JSON_UNESCAPED_UNICODE);
            }
            DB::table('ai_jobs')->where('id', $jobId)->update(['status' => 'done', 'output' => $text, 'tokens' => $res->json('eval_count'),
                'seconds' => round(microtime(true) - $t0, 1), 'finished_at' => now('UTC')]);
        } catch (Throwable $e) {
            DB::table('ai_jobs')->where('id', $jobId)->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 250), 'seconds' => round(microtime(true) - $t0, 1), 'finished_at' => now('UTC')]);
        }
    }

    /** Keep only well-formed questions: text, 4 different options, one valid answer. */
    public static function cleanMcq(string $raw): array
    {
        $data = json_decode($raw, true);
        $list = $data['questions'] ?? (array_is_list((array) $data) ? $data : []);
        $out = [];
        foreach ((array) $list as $q) {
            $opts = array_values(array_filter(array_map(fn ($o) => trim(preg_replace('/^[A-D][\).:]\s*/', '', (string) $o)), (array) ($q['options'] ?? [])), 'strlen'));
            $ans = $q['answer'] ?? null;
            if (is_string($ans) && preg_match('/^[A-D]$/i', trim($ans))) {
                $ans = ord(strtoupper(trim($ans))) - 65;
            }
            if (!is_numeric($ans) && is_string($ans)) {
                $ans = array_search(trim($ans), $opts, true);
            }
            $text = trim((string) ($q['question'] ?? ''));
            if ($text === '' || count($opts) !== 4 || count(array_unique(array_map('mb_strtolower', $opts))) !== 4 || !is_numeric($ans) || $ans < 0 || $ans > 3) {
                continue;
            }
            $out[] = ['question' => $text, 'options' => $opts, 'answer' => (int) $ans, 'explanation' => trim((string) ($q['explanation'] ?? ''))];
        }

        return $out;
    }

    /** Jobs stuck because the worker died are closed so the queue frees up. */
    public static function reapStale(): void
    {
        DB::table('ai_jobs')->whereIn('status', ['queued', 'running'])->where('created_at', '<', now('UTC')->subMinutes(4))
            ->update(['status' => 'failed', 'error' => 'Took too long — please try again.', 'finished_at' => now('UTC')]);
    }
}
