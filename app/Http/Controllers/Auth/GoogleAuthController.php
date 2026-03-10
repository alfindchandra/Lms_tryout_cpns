<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google for authentication.
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes(['email', 'profile'])
            ->redirect();
    }

    /**
     * Handle callback from Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Gagal login dengan Google');
        }

        // Check if user exists
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'username' => Str::slug($googleUser->getName()) . '_' . Str::random(5),
                'phone' => null,
                'password' => bcrypt(Str::random(24)),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        }

        // Update avatar jika tersedia
        if ($googleUser->getAvatar()) {
            $user->update(['avatar' => $googleUser->getAvatar()]);
        }

        // Mark email as verified if not already
        if (!$user->email_verified_at) {
            $user->update(['email_verified_at' => now()]);
        }

        // Login user
        Auth::login($user, true);

        return redirect()->intended('/dashboard');
    }
}
