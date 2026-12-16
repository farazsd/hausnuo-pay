<?php

namespace App\Http\Controllers;

use App\Models\OnboardingSubmission;
use App\Models\OnboardingTask;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(string $token)
    {
        $submission = OnboardingSubmission::where('token', $token)->firstOrFail();

        if ($submission->token_expires_at && $submission->token_expires_at->isPast()) {
            return view('onboarding-expired');
        }

        if ($submission->completed_at) {
            return view('onboarding-completed');
        }

        $tasks = OnboardingTask::orderBy('order')->get();
        $application = $submission->jobApplication;

        return view('onboarding', compact('submission', 'tasks', 'application'));
    }

    public function submit(Request $request, string $token)
    {
        $submission = OnboardingSubmission::where('token', $token)->firstOrFail();

        if ($submission->completed_at || ($submission->token_expires_at && $submission->token_expires_at->isPast())) {
            return redirect()->route('onboarding.show', $token);
        }

        $completedTasks = $submission->completed_tasks ?? [];

        foreach ($request->input('tasks', []) as $taskId => $value) {
            $completedTasks[$taskId] = [
                'value' => $value,
                'completed_at' => now()->toDateTimeString(),
            ];
        }

        // File uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $taskId => $file) {
                $path = $file->store('onboarding-files', 'public');
                $completedTasks[$taskId] = [
                    'value' => $path,
                    'completed_at' => now()->toDateTimeString(),
                ];
            }
        }

        $submission->update([
            'completed_tasks' => $completedTasks,
            'completed_at' => now(),
        ]);

        $submission->jobApplication->update(['status' => 'onboarded']);

        return view('onboarding-thank-you');
    }
}