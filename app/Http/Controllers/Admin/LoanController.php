<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::latest()->paginate(10);
        return view('admin.loans.index', compact('loans'));
    }

    public function create()
    {
        return view('admin.loans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'tag' => 'required|string|max:255',
            'description' => 'required|string',
            'max_limit' => 'required|string|max:255',
            'starting_apr' => 'required|string|max:255',
        ]);

        $data = $request->only(['name', 'tag', 'description', 'max_limit', 'starting_apr']);
        $data['features'] = $request->features
            ? array_map('trim', explode("\n", $request->features))
            : [];

        Loan::create($data);
        return redirect()->route('admin.loans.index')->with('success', 'Loan created successfully!');
    }

    public function show(Loan $loan)
    {
        return view('admin.loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        return view('admin.loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'tag' => 'required|string|max:255',
            'description' => 'required|string',
            'max_limit' => 'required|string|max:255',
            'starting_apr' => 'required|string|max:255',
        ]);

        $data = $request->only(['name', 'tag', 'description', 'max_limit', 'starting_apr']);
        $data['features'] = $request->features
            ? array_map('trim', explode("\n", $request->features))
            : [];

        $loan->update($data);
        return redirect()->route('admin.loans.index')->with('success', 'Loan updated successfully!');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('admin.loans.index')->with('success', 'Loan deleted!');
    }
}