<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class SocialAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return redirect()->route('login')->with('error', 'Socialite not installed.');
        }

        $configError = $this->getGoogleConfigError();
        if ($configError !== null) {
            return redirect()->route('login')->with('error', $configError);
        }

        $redirect = config('services.google.redirect');

        try {
            return \Laravel\Socialite\Facades\Socialite::driver('google')
                ->redirectUrl($redirect)
                ->scopes(['openid', 'profile', 'email'])
                ->redirect();
        } catch (\Throwable $e) {
            Log::error('Socialite redirect error: '.$e->getMessage());
            return redirect()->route('login')->with('error', 'Tidak dapat memulai otorisasi Google: '.$e->getMessage());
        }
    }

    public function callback(): RedirectResponse
    {
        if (! class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return redirect()->route('login')->with('error', 'Socialite not installed.');
        }

        $configError = $this->getGoogleConfigError();
        if ($configError !== null) {
            return redirect()->route('login')->with('error', $configError);
        }

        $redirect = config('services.google.redirect');

        try {
            $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')
                ->redirectUrl($redirect)
                ->stateless()
                ->user();
        } catch (\Throwable $e) {
            Log::error('Google SSO callback error: '.$e->getMessage());
            return redirect()->route('login')->with('error', 'Google authentication failed: '.$e->getMessage());
        }

        $user = User::firstOrCreate(
            ['provider' => 'google', 'provider_id' => $googleUser->getId()],
            ['email' => $googleUser->getEmail(), 'name' => $googleUser->getName(), 'password' => bcrypt(bin2hex(random_bytes(8)))]
        );

        auth()->login($user);

        return redirect()->route('dashboard');
    }

    private function getGoogleConfigError(): ?string
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        $redirect = config('services.google.redirect');

        if (empty($clientId) || empty($clientSecret) || empty($redirect)) {
            return 'Google OAuth is not configured. Please set GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET and GOOGLE_CALLBACK_URL in your .env file.';
        }

        $invalidPlaceholders = ['your_client_id', 'your_client_secret', 'your_secret', 'your_site_key', 'your_key'];
        foreach ($invalidPlaceholders as $placeholder) {
            if (stripos($clientId, $placeholder) !== false || stripos($clientSecret, $placeholder) !== false) {
                return 'Google OAuth masih menggunakan nilai placeholder. Silakan isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET dengan nilai yang benar dari Google Cloud Console.';
            }
        }

        if (strpos($redirect, '127.0.0.1') !== false && strpos(config('app.url'), 'localhost') !== false) {
            return 'GOOGLE_CALLBACK_URL menggunakan 127.0.0.1 sementara APP_URL menggunakan localhost. Pastikan callback URL cocok dengan konfigurasi Google OAuth client.';
        }

        return null;
    }
}
