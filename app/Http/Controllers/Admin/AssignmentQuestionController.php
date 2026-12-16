<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignmentQuestion;
use Illuminate\Http\Request;

class AssignmentQuestionController extends Controller
{
    public function show(AssignmentQuestion $assignmentQuestion)
    {
        return view('admin.assignment-questions.show', compact('assignmentQuestion'));
    }
    public function index()
    {
        $questions = AssignmentQuestion::orderBy('order')->paginate(20);
        return view('admin.assignment-questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.assignment-questions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:text,textarea,file,choice',
        ]);

        $data = $request->only(['question', 'description', 'type', 'is_required', 'order']);
        $data['is_required'] = $request->has('is_required');
        $data['options'] = $request->options ? array_map('trim', explode("\n", $request->options)) : null;

        AssignmentQuestion::create($data);
        return redirect()->route('admin.assignment-questions.index')->with('success', 'Question added!');
    }

    public function edit(AssignmentQuestion $assignmentQuestion)
    {
        return view('admin.assignment-questions.edit', compact('assignmentQuestion'));
    }

    public function update(Request $request, AssignmentQuestion $assignmentQuestion)
    {
        $data = $request->only(['question', 'description', 'type', 'is_required', 'order']);
        $data['is_required'] = $request->has('is_required');
        $data['options'] = $request->options ? array_map('trim', explode("\n", $request->options)) : null;

        $assignmentQuestion->update($data);
        return redirect()->route('admin.assignment-questions.index')->with('success', 'Question updated!');
    }

    public function destroy(AssignmentQuestion $assignmentQuestion)
    {
        $assignmentQuestion->delete();
        return back()->with('success', 'Question deleted!');
    }
}