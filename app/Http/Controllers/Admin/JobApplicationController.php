<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentQuestion;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\AssignmentLinkMail;
use App\Models\OnboardingSubmission;
use App\Models\OnboardingTask;
use App\Mail\OnboardingLinkMail;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::latest()->paginate(10);
        return view('admin.applications.index', compact('applications'));
    }

    public function show(JobApplication $application)
    {
        $application->load('assignmentSubmission');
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

    /**
     * Send assignment link to candidate
     */
    public function sendAssignment(JobApplication $application)
    {
        // Agar pehle se submission hai aur submit ho chuka hai, toh dobara mat bhejein
        if ($application->assignmentSubmission && $application->assignmentSubmission->submitted_at) {
            return back()->with('error', 'Assignment already submitted!');
        }

        // Token generate
        $token = Str::random(64);

        AssignmentSubmission::updateOrCreate(
            ['job_application_id' => $application->id],
            [
                'token' => $token,
                'token_expires_at' => now()->addDays(7),
                'submitted_at' => null,
                'answers' => null,
            ]
        );

        $application->update(['status' => 'assignment_sent']);

        // Email bhejein
        $url = route('assignment.show', $token);

        try {
            Mail::to($application->email)->send(new AssignmentLinkMail($application, $url));
        } catch (\Exception $e) {
            // Agar email fail ho jaye, toh bhi link dikha dein
            return back()->with('success', 'Assignment created! Email failed but here is the link: ' . $url);
        }

        return back()->with('success', 'Assignment link sent to ' . $application->email);
    }

    /**
     * View assignment answers
     */
    public function viewAssignment(JobApplication $application)
    {
        $submission = $application->assignmentSubmission;
        $questions = AssignmentQuestion::orderBy('order')->get();
        return view('admin.applications.assignment', compact('application', 'submission', 'questions'));
    }

    public function hire(JobApplication $application)
{
    $application->update(['status' => 'hired']);

    // Onboarding token generate
    $token = Str::random(64);

    OnboardingSubmission::updateOrCreate(
        ['job_application_id' => $application->id],
        [
            'token' => $token,
            'token_expires_at' => now()->addDays(14),
            'completed_at' => null,
        ]
    );

    // Email bhejein
    $url = route('onboarding.show', $token);

    try {
        Mail::to($application->email)->send(new OnboardingLinkMail($application, $url));
    } catch (\Exception $e) {
        return back()->with('success', 'Hired! Email failed but here is the link: ' . $url);
    }

    return back()->with('success', 'Candidate hired! Onboarding link sent to ' . $application->email);
}

/**
 * Reject candidate
 */
public function reject(JobApplication $application)
{
    $application->update(['status' => 'rejected']);
    return back()->with('success', 'Candidate rejected.');
}

public function viewOnboarding(JobApplication $application)
{
    $submission = $application->onboardingSubmission;
    $tasks = \App\Models\OnboardingTask::orderBy('order')->get();
    return view('admin.applications.onboarding', compact('application', 'submission', 'tasks'));
}
}