<?php
namespace App\Services;
use Illuminate\Support\Facades\Mail;
class MailProviderService {
    public function send(string $to, string $subject, string $html, string $text, ?string $fromEmail = null, ?string $fromName = null): void {
        Mail::raw($text, function ($message) use ($to,$subject,$html,$fromEmail,$fromName): void {
            $message->to($to)->subject($subject);
            if ($fromEmail) { $message->from($fromEmail, $fromName); }
            $message->html($html);
        });
    }
}
