<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $connection = 'landlord';
    protected $guarded = ['id'];
    protected $casts = ['limits' => 'array', 'features' => 'array', 'is_active' => 'boolean'];

    public const LIMITS = ['students' => 'Students', 'centres' => 'Study centres', 'staff' => 'Staff logins', 'storage_gb' => 'Storage (GB)'];
    public const FEATURES = [
        'lms' => 'Learning (LMS)', 'exams' => 'Online exams', 'classes' => 'Online classes', 'erp' => 'Fees, finance, HR (ERP)',
        'crm' => 'Admission CRM', 'app' => 'Mobile app', 'custom_domain' => 'Own web address', 'white_label' => 'Own name & logo everywhere',
    ];

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function limit(string $key): ?int
    {
        $v = $this->limits[$key] ?? null;

        return $v === null || $v === '' ? null : (int) $v;
    }

    public function has(string $feature): bool
    {
        return (bool) ($this->features[$feature] ?? false);
    }
}
