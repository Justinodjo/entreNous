<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushSubscription extends Model
{
    public const ADMIN = 'admin';

    public const CLIENT = 'client';

    protected $fillable = [
        'audience', 'user_id', 'reservation_id', 'endpoint', 'endpoint_hash', 'public_key', 'auth_token', 'content_encoding',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}