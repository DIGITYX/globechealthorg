<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** An institute on the platform. Lives in the landlord database. */
class Tenant extends Model
{
    protected $connection = 'landlord';
    protected $guarded = ['id'];
    protected $casts = ['is_primary' => 'boolean', 'trial_ends_on' => 'date', 'paid_until' => 'date', 'mail_password' => 'encrypted'];
    protected $hidden = ['mail_password'];

    /** Has its own mail server been set up (emails go from its own address)? */
    public function usesOwnMail(): bool
    {
        return !$this->is_primary && $this->mail_host && $this->mail_from_address;
    }

    public const STATUSES = ['trial' => 'Trial', 'active' => 'Active', 'suspended' => 'Suspended', 'cancelled' => 'Cancelled'];

    public function domains()
    {
        return $this->hasMany(TenantDomain::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class)->orderByDesc('ends_on');
    }

    public function primaryDomain(): ?string
    {
        return $this->domains->firstWhere('is_primary', true)?->domain ?? $this->domains->first()?->domain;
    }

    /** Can people use the site? (trial still running, or paid, and not suspended) */
    public function isOpen(): bool
    {
        if ($this->is_primary) {
            return true;
        }
        if (in_array($this->status, ['suspended', 'cancelled'], true)) {
            return false;
        }
        $today = Carbon::today('Asia/Kolkata');
        if ($this->status === 'trial') {
            return $this->trial_ends_on === null || $today->lte($this->trial_ends_on);
        }

        return $this->paid_until === null || $today->lte($this->paid_until);
    }

    public function closedReason(): string
    {
        return match (true) {
            $this->status === 'suspended' => $this->suspend_reason ?: 'This institute\'s account is suspended.',
            $this->status === 'cancelled' => 'This institute\'s account is closed.',
            $this->status === 'trial' => 'The free trial has ended.',
            default => 'The subscription has expired.',
        };
    }
}
