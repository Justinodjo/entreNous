<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['reservation_id', 'provider', 'environment', 'provider_transaction_id', 'status', 'amount_fcfa', 'paid_at'];

    protected function casts(): array
    {
        return ['status' => TransactionStatus::class, 'paid_at' => 'datetime'];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}