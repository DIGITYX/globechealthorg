<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletCreditRequest extends Model
{
    public $timestamps = false;
    protected $table = 'wallet_credit_requests';
    protected $fillable = [
        'institute_id',
        'requested_amount',
        'status',
        'payment_screenshot',
        'payment_reference',
        'payment_mode',
        'payment_date',
        'admin_note',
        'requested_at',
        'actioned_at',
        'actioned_by',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'payment_date' => 'date',
            'requested_at' => 'datetime',
            'actioned_at' => 'datetime',
        ];
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    public function actionedBy()
    {
        return $this->belongsTo(Admin::class, 'actioned_by');
    }
}
