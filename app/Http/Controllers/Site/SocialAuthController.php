<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private const PROVIDERS = ['google', 'facebook'];

    /**
     * Arahkan user ke halaman OAuth provider (Google / Facebook).
     */
    public function redirect(string $provider): RedirectResponse
    {
        if (! in_array($provider, self::PROVIDERS, true)) {
            abort(404);
        }

        if (blank(config("services.{$provider}.client_id")) || blank(config("services.{$provider}.client_secret"))) {
            return redirect()->route('login')->withErrors([
                'social' => 'Konfigurasi login ' . ucfirst($provider) . ' belum diatur.',
            ]);
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Tangani callback dari OAuth provider (Google / Facebook).
     */
    public function callback(string $provider, Request $request): RedirectResponse
    {
        if (! in_array($provider, self::PROVIDERS, true)) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'social' => 'Login dengan ' . ucfirst($provider) . ' gagal atau dibatalkan.',
            ]);
        }

        $email = $socialUser->getEmail();
        if (blank($email)) {
            return redirect()->route('login')->withErrors([
                'social' => 'Akun ' . ucfirst($provider) . ' tidak memiliki alamat email yang dapat diakses.',
            ]);
        }

        $providerColumn = $provider === 'google' ? 'google_id' : 'facebook_id';

        $user = User::where($providerColumn, $socialUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if (! $user->is_active) {
                return redirect()->route('login')->withErrors([
                    'social' => 'Akun kamu sedang dinonaktifkan. Silakan hubungi admin.',
                ]);
            }

            $updates = [];
            if (blank($user->{$providerColumn})) {
                $updates[$providerColumn] = $socialUser->getId();
            }
            if (blank($user->avatar) && filled($socialUser->getAvatar())) {
                $updates['avatar'] = $socialUser->getAvatar();
            }
            if (is_null($user->email_verified_at)) {
                $updates['email_verified_at'] = now();
            }

            if ($updates !== []) {
                $user->update($updates);
            }
        } else {
            $user = User::create([
                'name' => $socialUser->getName() ?: explode('@', $email)[0],
                'email' => $email,
                $providerColumn => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => null,
                'role' => 'user',
                'is_active' => true,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home'));
    }
}
