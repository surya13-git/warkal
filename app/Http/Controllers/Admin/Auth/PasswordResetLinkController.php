<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    private const GENERIC_MESSAGE = 'Jika email terdaftar sebagai admin aktif, tautan atur ulang password sudah dikirim. Periksa kotak masuk dan folder spam.';

    /**
     * Show the forgot password form.
     */
    public function create(): View
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Send a password reset link to an active admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $email = Str::lower((string) $request->input('email'));
        $throttleKey = 'password-reset|'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            return back()->with('status', self::GENERIC_MESSAGE);
        }

        RateLimiter::hit($throttleKey, 60);

        $admin = User::query()
            ->where('email', $email)
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->first();

        if ($admin) {
            Password::sendResetLink(['email' => $admin->email]);
        }

        return back()->with('status', self::GENERIC_MESSAGE);
    }
}
