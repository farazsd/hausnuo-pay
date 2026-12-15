<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function create(JobOpening $job)
    {
        return view('careers-apply', compact('job'));
    }

    public function store(Request $request, JobOpening $job)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'qualification' => 'nullable|string|max:255',
            'current_ctc' => 'nullable|string|max:255',
            'expected_ctc' => 'nullable|string|max:255',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'cover_letter' => 'nullable|string',
        ]);

        $data = $request->only([
            'name', 'email', 'phone', 'qualification',
            'current_ctc', 'expected_ctc', 'cover_letter'
        ]);

        $data['job_opening_id'] = $job->id;
        $data['has_two_wheeler'] = $request->has('has_two_wheeler');
        $data['has_driving_license'] = $request->has('has_driving_license');

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        JobApplication::create($data);

        return redirect()->route('careers')->with('success', 'Application submitted successfully!');
    }
}