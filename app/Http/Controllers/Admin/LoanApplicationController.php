<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use Illuminate\Http\Request;

class LoanApplicationController extends Controller
{
    public function index()
    {
        $applications = LoanApplication::latest()->paginate(10);

        return view('admin.loan-applications.index', compact('applications'));
    }

    public function show(LoanApplication $loanApplication)
    {
        return view('admin.loan-applications.show', compact('loanApplication'));
    }

    public function update(Request $request, LoanApplication $loanApplication)
    {
        $data = $request->validate([
            'status' => 'required|string|in:new,reviewed,approved,rejected',
        ]);

        $loanApplication->update($data);

        return back()->with('success', 'Loan application status updated!');
    }

    public function destroy(LoanApplication $loanApplication)
    {
        $loanApplication->delete();

        return redirect()->route('admin.loan-applications.index')
            ->with('success', 'Loan application deleted!');
    }
}
