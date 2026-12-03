<?php

namespace App\Models;

use App\Enums\ContactSubject;
use App\Enums\MessageSource;
use App\Enums\MessageStatus;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'source', 'subject', 'name', 'email', 'phone', 'company', 'message', 'reply_body', 'replied_at', 'replied_by', 'status', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'source' => MessageSource::class,
            'subject' => ContactSubject::class,
            'status' => MessageStatus::class,
            'replied_at' => 'datetime',
        ];
    }
}