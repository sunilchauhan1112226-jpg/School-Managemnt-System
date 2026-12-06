<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuickInquiry;

class QuickInquiryController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the exact 'name' attributes from your custom HTML form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:45',
        ]);

        // 2. Map form data inputs to your exact database migration columns
        QuickInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // 3. Return back with a success banner flash message
        return redirect()->back()->with('success', 'Your QuickInquiry is sent! Our admins will soon contact');
    }
}
