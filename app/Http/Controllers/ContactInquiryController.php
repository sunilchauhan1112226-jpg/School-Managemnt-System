<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class ContactInquiryController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the exact 'name' attributes from your custom HTML form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255', // 🔴 Fixed: Changed max:20 to max:255, added email rule
            'phone_num' => 'required|string|max:17',
            'subject' => 'required|string|max:250',
            'content' => 'nullable|string|max:600', // 🔴 Fixed: 'text' is not a valid validation rule, changed to 'string'
        ]);

        // 2. Map form data inputs to your exact database migration columns
        ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_num' => $validated['phone_num'],
            'subject' => $validated['subject'],
            'content' => $validated['content'],
        ]);

        // 3. Return back with a success banner flash message
        return redirect()->back()->with('success', 'Your contact inquiry has been sent! Our admins will contact you soon.');
    }
}
