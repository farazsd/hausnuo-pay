<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::latest()->paginate(10);
        return view('admin.applications.index', compact('applications'));
    }

    public function show(JobApplication $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $application->update(['status' => $request->status]);
        return back()->with('success', 'Status updated!');
    }

    public function destroy(JobApplication $application)
    {
        $application->delete();
        return back()->with('success', 'Application deleted!');
    }
}