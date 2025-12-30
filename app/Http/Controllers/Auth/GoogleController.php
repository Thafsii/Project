<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->stateless()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Find user by google_id or email
        $user = User::where('google_id', $googleUser->id)
            ->orWhere('email', $googleUser->email)
            ->first();

        // ✅ EXISTING USER → NO UPDATE
        if ($user) {

            Auth::login($user);

            // 🔐 Admin redirect
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // 👤 Normal user → user page
            return redirect()->route('user.page');
        }

        // ✅ NEW USER → CREATE
        $user = User::create([
            'google_id' => $googleUser->id,
            'name'      => $googleUser->name,
            'email'     => $googleUser->email,
            'avatar'    => $googleUser->avatar,
            'role'      => 'user',
        ]);

        Auth::login($user);

        // 🆕 New user → resume upload
        return redirect()->route('resume.upload');
    }
}
