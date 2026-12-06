<?php

namespace App\Http\Controllers;

use App\Models\Accountreq;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'student_id' => ['required', 'string'],
            'password'   => ['required', 'string'],
        ]);

        if (Auth::guard('student')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Record login for auditing
            Student::where('id', Auth::guard('student')->id())
                ->update(['last_login_at' => now()]);

            return redirect()->intended('/student');
        }

        // Friendly failure messages
        $message = 'The Student ID or password you entered is incorrect.';

        $pending = Accountreq::where('studentId', $credentials['student_id'])
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            $message = 'Your account request is still pending approval. You will receive an email once it is approved.';
        } elseif (! Student::where('student_id', $credentials['student_id'])->exists()) {
            $message = 'No approved account found for this Student ID. Please submit an account request first.';
        }

        return back()
            ->withErrors(['student_id' => $message])
            ->onlyInput('student_id');
    }


      public function logout(Request $request): RedirectResponse
{
    Auth::guard('student')->logout();

    // Do not invalidate the shared session here; that would also log out the Filament admin.

    return redirect()->route('student.login');
}

    public function updatePassword(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $student = Student::findOrFail(Auth::guard('student')->id());

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $student->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $student->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return back()->with('status', 'Password updated successfully!');
    }
}
