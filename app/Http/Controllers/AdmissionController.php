<?php

namespace App\Http\Controllers;

use App\Models\AdmissionInquiry; // Double check this matches your exact model name
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the exact 'name' attributes from your custom HTML form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string',
            'parentsNum' => 'required|string|max:20',
            'additional' => 'nullable|string',
        ]);

        // 2. Map form data inputs to your exact database migration columns
        AdmissionInquiry::create([
            'name' => $validated['name'],
            'grade' => $validated['grade'],
            'parentsNum' => $validated['parentsNum'],
            'additional' => $validated['additional'],
        ]);

        // 3. Return back with a success banner flash message
            return redirect()->back()->with('success', 'Admission inquiry submitted successfully!');

    }
}
