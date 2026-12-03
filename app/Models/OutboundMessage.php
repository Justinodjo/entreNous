<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Journal des SMS / WhatsApp envoyés (ou en échec) aux clients. */
class OutboundMessage extends Model
{
    protected $fillable = ['reservation_id', 'channel', 'kind', 'status', 'error'];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}