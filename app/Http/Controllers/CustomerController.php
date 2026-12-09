<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

class CustomerController extends Controller
{
    public function redirectToGoogle(): Response
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal masuk menggunakan Google. Silakan coba lagi.');
        }

        $user = User::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                if (! empty($user->google_id) && $user->google_id !== $googleUser->getId()) {
                    return redirect()->route('login')->with('error', 'Email ini sudah tertaut dengan akun Google lain.');
                }

                $user->google_id = $googleUser->getId();

                if (empty($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }

                if (empty($user->avatar_url)) {
                    $user->avatar_url = $googleUser->getAvatar();
                }

                $user->save();
            } else {
                $user = new User([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar_url' => $googleUser->getAvatar(),
                    'password' => bcrypt(Str::random(16)),
                ]);
                $user->role = 'user';
                $user->email_verified_at = now();
                $user->save();
            }
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk menggunakan akun Google!');
    }
}
