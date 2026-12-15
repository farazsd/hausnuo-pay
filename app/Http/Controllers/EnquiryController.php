<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Enquiry::create($request->only(['name', 'phone', 'email', 'subject', 'message']));

        return redirect()->route('home')->with('success', 'Enquiry submitted successfully!');
    }
}