<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentPasswordResetController extends Controller
{
    /**
     * Show the "enter your email" form.
     */
    public function showRequestForm(): View
    {
        return view('auth.student-forgot-password');
    }

    /**
     * Send a reset link to the student's email.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Only approved students have accounts. If email isn't registered,
        // Password::sendResetLink silently returns INVALID_USER — we treat
        // that as a real error here so the student knows to check.
        $status = Password::broker('students')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'We emailed a password reset link. Check your inbox (and spam).')
            : back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    /**
     * Show the "set a new password" form (token comes from the URL).
     */
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.student-reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Handle the new password submission.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::broker('students')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Student $student, string $password) {
                $student->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($student));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return redirect()
            ->route('student.login')
            ->with('status', 'Your password has been reset. You can now sign in with your Student ID.');
    }
}
