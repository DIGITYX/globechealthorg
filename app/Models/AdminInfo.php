<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminInfo extends Model
{
    protected $table = 'admin_info';

    protected $fillable = [
        'address',
        'phone',
        'email',
        'website',
        'emergency_contact',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'thread',
        'faqs',
        'office_hours',
        'created_at',
        'updated_at',
    ];

    /**
     * faqs         → [['question' => ..., 'answer' => ...], ...] for the public
     *                Contact Us FAQ block.
     * office_hours → ['monday' => ['open' => 'H:i', 'close' => 'H:i'], ...];
     *                a missing/null day is closed. Drives the Contact Us page's
     *                office-hour list and its open/closed badge.
     */
    protected function casts(): array
    {
        return [
            'faqs' => 'array',
            'office_hours' => 'array',
        ];
    }

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /** Office-hour days in the order the Contact Us page lists them. */
    public const OFFICE_DAYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

    /**
     * The office's own clock. The open/closed badge is judged in IST, so a
     * visitor in another timezone still sees whether the office is open.
     */
    public const OFFICE_TIMEZONE = 'Asia/Kolkata';

    /**
     * Office hours for all seven days, in page order.
     *
     * A day whose times are not both set is closed and comes back as null, so
     * callers never have to re-check half-filled rows.
     *
     * @return array<string, array{open: string, close: string, label: string}|null>
     */
    public function officeSchedule(): array
    {
        $hours = is_array($this->office_hours) ? $this->office_hours : [];
        $schedule = [];

        foreach (self::OFFICE_DAYS as $day) {
            $slot = $hours[$day] ?? null;
            $open = is_array($slot) ? trim((string) ($slot['open'] ?? '')) : '';
            $close = is_array($slot) ? trim((string) ($slot['close'] ?? '')) : '';

            $schedule[$day] = ($open !== '' && $close !== '')
                ? ['open' => $open, 'close' => $close, 'label' => self::timeLabel($open) . ' – ' . self::timeLabel($close)]
                : null;
        }

        return $schedule;
    }

    /** FAQ question/answer pairs for the Contact Us page (incomplete rows dropped). */
    public function faqList(): array
    {
        $faqs = is_array($this->faqs) ? $this->faqs : [];

        return collect($faqs)
            ->map(fn ($faq) => [
                'question' => trim((string) ($faq['question'] ?? '')),
                'answer' => trim((string) ($faq['answer'] ?? '')),
            ])
            ->filter(fn ($faq) => $faq['question'] !== '' && $faq['answer'] !== '')
            ->values()
            ->all();
    }

    /** @return array<int, array{label: string, url: string}> filled social links only */
    public function socialLinks(): array
    {
        $columns = [
            'facebook' => 'Facebook',
            'twitter' => 'X',
            'instagram' => 'Instagram',
            'linkedin' => 'LinkedIn',
            'youtube' => 'YouTube',
            'thread' => 'Threads',
        ];

        $links = [];
        foreach ($columns as $column => $label) {
            $url = trim((string) $this->{$column});
            if ($url !== '') {
                $links[] = ['label' => $label, 'url' => $url];
            }
        }

        return $links;
    }

    /**
     * Office-hours state right now, on the office's own clock.
     *
     * @return array{day: string, slot: array{open: string, close: string, label: string}|null, is_open: bool, closes_at: ?string}
     */
    public function openNow(): array
    {
        $schedule = $this->officeSchedule();
        $now = \Carbon\Carbon::now(self::OFFICE_TIMEZONE);
        $day = self::OFFICE_DAYS[$now->dayOfWeek];
        $slot = $schedule[$day] ?? null;
        $minutes = ($now->hour * 60) + $now->minute;

        $isOpen = false;
        if ($slot) {
            [$openHour, $openMinute] = array_map('intval', explode(':', $slot['open']));
            [$closeHour, $closeMinute] = array_map('intval', explode(':', $slot['close']));
            $isOpen = $minutes >= ($openHour * 60 + $openMinute) && $minutes < ($closeHour * 60 + $closeMinute);
        }

        return [
            'day' => $day,
            'slot' => $slot,
            'is_open' => $isOpen,
            'closes_at' => $isOpen ? self::timeLabel($slot['close']) : null,
        ];
    }

    /** "10:00" → "10:00 AM"; anything unparseable is returned unchanged. */
    public static function timeLabel(string $time): string
    {
        try {
            return \Carbon\Carbon::createFromFormat('H:i', $time)->format('g:i A');
        } catch (\Throwable $e) {
            return $time;
        }
    }
}
