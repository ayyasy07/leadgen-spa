<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Tampilkan form "Forgot Password".
     */
    public function showLinkRequestForm()
    {
        return view('user.pages.forgot-password');
    }

    /**
     * Kirim link reset ke email user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email is required.',
            'email.email'    => 'Please enter a valid email address.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'We have emailed your password reset link! Please check your inbox.');
        }

        // RESET_THROTTLED → user spam request
        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Please wait a moment before requesting another reset link.');
        }

        // RESET_USER_NOT_FOUND / lainnya
        return back()
            ->withInput($request->only('email'))
            ->with('error', 'We could not find a user with that email address.');
    }

    /**
     * Tampilkan form reset password (dari link email).
     */
    public function showResetForm(Request $request, $token)
    {
        return view('user.pages.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Proses simpan password baru.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Your password has been reset! Please log in with your new password.');
        }

        if ($status === Password::INVALID_TOKEN) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'This password reset token is invalid or has expired. Please request a new one.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'We could not reset your password. Please try again.');
    }
}