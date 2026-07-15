<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    public $timestamps = false;
    protected $table = 'wallet_transactions';
    protected $fillable = [
        'institute_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'purpose',
        'reference_id',
        'note',
        'performed_by_type',
        'performed_by_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }
}
