<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaService
{
    public static function verify(?string $token): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        $enabled = env('RECAPTCHA_ENABLED', false);
        if (! $enabled) {
            return true;
        }

        // If site secret is not set, treat as disabled to avoid breaking local development

        if (empty($token)) {
            return false;
        }

        $secret = env('RECAPTCHA_SECRET');
        if (empty($secret) || preg_match('/your_|change_me|your_secret/i', $secret)) {
            return false;
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secret,
            'response' => $token,
            'remoteip' => request()->ip(),
        ]);

        if (! $response->ok()) {
            return false;
        }

        $body = $response->json();

        return isset($body['success']) && $body['success'] === true;
    }
}
