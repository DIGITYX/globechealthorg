<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $table = 'wallet_transactions';
    protected $fillable = [
        'institute_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'purpose',
        'reference_id',
        'document_mode',
        'note',
        'performed_by_type',
        'performed_by_id',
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

    /**
     * Text for the ledger's reference column.
     *
     * An approved credit request stores the credit-request id in reference_id,
     * which reaches the institute as a bare 1 / 2 / 3 and means nothing to them.
     * Show the payment reference (UTR) the institute entered instead, and fall
     * back to this transaction's own number when that request has no reference.
     */
    public function referenceLabel(): string
    {
        if ($this->reference_id === null || $this->reference_id === '') {
            return 'N/A';
        }

        if ($this->purpose === 'credit_request_approved') {
            $paymentReference = WalletCreditRequest::where('id', $this->reference_id)
                ->value('payment_reference');

            return $paymentReference ?: ('TXN #' . $this->id);
        }

        return (string) $this->reference_id;
    }
}
