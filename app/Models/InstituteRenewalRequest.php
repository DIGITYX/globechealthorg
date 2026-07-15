<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteRenewalRequest extends Model
{
    public $table = 'institute_renewal_requests';
    public $timestamps = false;
    protected $fillable = [
        'institute_id',
        'duration_years',
        'amount',
        'status',
        'current_expiry_date',
        'new_expiry_date',
        'admin_note',
        'requested_at',
        'actioned_at',
        'actioned_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'current_expiry_date' => 'date',
        'new_expiry_date' => 'date',
        'requested_at' => 'datetime',
        'actioned_at' => 'datetime',
    ];

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    public function actionedBy()
    {
        return $this->belongsTo(Admin::class, 'actioned_by');
    }
}
