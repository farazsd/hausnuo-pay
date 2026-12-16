<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnboardingTask;
use Illuminate\Http\Request;

class OnboardingTaskController extends Controller
{
    public function index()
    {
        $tasks = OnboardingTask::orderBy('order')->paginate(20);
        return view('admin.onboarding-tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('admin.onboarding-tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'type' => 'required|in:document,form,text,checkbox',
        ]);

        $data = $request->only(['title', 'description', 'type', 'is_required', 'order']);
        $data['is_required'] = $request->has('is_required');

        OnboardingTask::create($data);
        return redirect()->route('admin.onboarding-tasks.index')->with('success', 'Task added!');
    }

    public function show(OnboardingTask $onboardingTask)
    {
        return view('admin.onboarding-tasks.show', compact('onboardingTask'));
    }

    public function edit(OnboardingTask $onboardingTask)
    {
        return view('admin.onboarding-tasks.edit', compact('onboardingTask'));
    }

    public function update(Request $request, OnboardingTask $onboardingTask)
    {
        $data = $request->only(['title', 'description', 'type', 'is_required', 'order']);
        $data['is_required'] = $request->has('is_required');

        $onboardingTask->update($data);
        return redirect()->route('admin.onboarding-tasks.index')->with('success', 'Task updated!');
    }

    public function destroy(OnboardingTask $onboardingTask)
    {
        $onboardingTask->delete();
        return back()->with('success', 'Task deleted!');
    }
}