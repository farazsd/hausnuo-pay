<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobOpening::latest()->paginate(10);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'department', 'designation', 'state', 'district', 'description']);
        $data['is_active'] = $request->has('is_active');

        JobOpening::create($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully!');
    }

    public function show(JobOpening $job)
    {
        return view('admin.jobs.show', compact('job'));
    }

    public function edit(JobOpening $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, JobOpening $job)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'department', 'designation', 'state', 'district', 'description']);
        $data['is_active'] = $request->has('is_active');

        $job->update($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully!');
    }

    public function destroy(JobOpening $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted!');
    }
}