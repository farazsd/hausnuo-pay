<?php

namespace App\Http\Controllers;

use App\Models\AssignmentSubmission;
use App\Models\AssignmentQuestion;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function show(string $token)
    {
        $submission = AssignmentSubmission::where('token', $token)->firstOrFail();

        // Token expire check
        if ($submission->token_expires_at && $submission->token_expires_at->isPast()) {
            return view('assignment-expired');
        }

        // Already submitted
        if ($submission->submitted_at) {
            return view('assignment-already-submitted');
        }

        $questions = AssignmentQuestion::orderBy('order')->get();
        $application = $submission->jobApplication;

        return view('assignment', compact('submission', 'questions', 'application'));
    }

    public function submit(Request $request, string $token)
    {
        $submission = AssignmentSubmission::where('token', $token)->firstOrFail();

        if ($submission->submitted_at || ($submission->token_expires_at && $submission->token_expires_at->isPast())) {
            return redirect()->route('assignment.show', $token);
        }

        $answers = [];
        foreach ($request->input('answers', []) as $questionId => $answer) {
            $answers[$questionId] = $answer;
        }

        // File uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $questionId => $file) {
                $path = $file->store('assignment-files', 'public');
                $answers[$questionId . '_file'] = $path;
            }
        }

        $submission->update([
            'answers' => $answers,
            'submitted_at' => now(),
        ]);

        $submission->jobApplication->update(['status' => 'assignment_submitted']);

        return view('assignment-thank-you');
    }
}