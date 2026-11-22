<?php

namespace App\Services;

use App\Mail\NewContactInquiry;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailConfigService
{
    /**
     * Dynamically configure mail transport from database settings and send email.
     */
    public static function sendInquiry(Inquiry $inquiry): bool
    {
        try {
            $settings = Setting::pluck('value', 'key');
            $driver = strtolower(trim($settings['mail_driver'] ?? 'smtp'));

            if (!in_array($driver, ['smtp', 'sendmail', 'mail', 'log'])) {
                $driver = 'smtp';
            }

            if (app()->environment('testing')) {
                Config::set('mail.default', 'array');
            } elseif ($driver === 'smtp') {
                $encryption = strtolower(trim($settings['mail_encryption'] ?? 'tls'));
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.transport', 'smtp');
                Config::set('mail.mailers.smtp.host', $settings['mail_host'] ?? 'smtp.gmail.com');
                Config::set('mail.mailers.smtp.port', (int) ($settings['mail_port'] ?? 587));
                Config::set('mail.mailers.smtp.username', $settings['mail_username'] ?? '');
                Config::set('mail.mailers.smtp.password', $settings['mail_password'] ?? '');
                Config::set('mail.mailers.smtp.scheme', $encryption === 'ssl' ? 'smtps' : null);
            } elseif ($driver === 'sendmail' || $driver === 'mail') {
                Config::set('mail.default', 'sendmail');
                Config::set('mail.mailers.sendmail.transport', 'sendmail');
                $sendmailPath = $settings['mail_sendmail_path'] ?? ini_get('sendmail_path');
                Config::set('mail.mailers.sendmail.path', $sendmailPath ?: '/usr/sbin/sendmail -bs -i');
            } elseif ($driver === 'log') {
                Config::set('mail.default', 'log');
            }

            $fromAddress = (!empty($settings['mail_from_address'])) 
                ? $settings['mail_from_address'] 
                : (!empty($settings['social_email']) ? $settings['social_email'] : config('mail.from.address', 'noreply@portfolio.local'));

            $fromName = (!empty($settings['mail_from_name'])) 
                ? $settings['mail_from_name'] 
                : (!empty($settings['site_name']) ? $settings['site_name'] : config('mail.from.name', 'Portfolio'));

            Config::set('mail.from.address', $fromAddress);
            Config::set('mail.from.name', $fromName);

            // Determine recipient email
            $recipient = (!empty($settings['mail_recipient_email'])) 
                ? $settings['mail_recipient_email'] 
                : (!empty($settings['social_email']) ? $settings['social_email'] : (User::first()?->email ?? 'admin@portfolio.local'));

            if (!empty($recipient)) {
                Mail::purge();
                Mail::to($recipient)->send(new NewContactInquiry($inquiry));
                return true;
            }

            return false;
        } catch (\Throwable $e) {
            Log::error('MailConfigService: Error sending inquiry notification email: ' . $e->getMessage(), [
                'inquiry_id' => $inquiry->id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return false;
        }
    }
}
