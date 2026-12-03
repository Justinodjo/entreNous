<?php

namespace App\Services;

use App\Contracts\SmsGateway;
use Illuminate\Support\Facades\Http;

class TwilioSmsGateway implements SmsGateway
{
    public function isConfigured(): bool
    {
        return config('services.twilio.sid') && config('services.twilio.token') && config('services.twilio.from');
    }

    public function send(string $toE164, string $body): void
    {
        $sid = (string) config('services.twilio.sid');

        Http::asForm()
            ->withBasicAuth($sid, (string) config('services.twilio.token'))
            ->timeout(10)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'To' => $toE164,
                'From' => config('services.twilio.from'),
                'Body' => $body,
            ])
            ->throw();
    }
}