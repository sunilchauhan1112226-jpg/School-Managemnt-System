<?php

namespace App\Http\Controllers;

use App\Models\Accountreq;
use Illuminate\Http\Request;

class AccountRequestController extends Controller   // ← capital R, matches filename
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'FirstName' => 'required|string|max:60',
            'LastName'  => 'required|string|max:60',
            'studentId' => 'required|string|max:40',
            'email'     => 'required|email|max:90',
            'grade'     => 'required|string',
        ]);

        // Prevent duplicate pending requests
        $dupe = Accountreq::where('studentId', $validated['studentId'])
            ->orWhere('email', $validated['email'])
            ->where('status', 'pending')
            ->exists();

        if ($dupe) {
            return redirect()->back()
                ->withErrors(['studentId' => 'A request with this Student ID or email is already pending.'])
                ->withInput();
        }

        Accountreq::create($validated);

        return redirect()->back()->with('success', 'Account request submitted successfully!');
    }
}
