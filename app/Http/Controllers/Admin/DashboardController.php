<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Enquiry;
use App\Models\LoanApplication;
use App\Models\JobOpening;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jobApplications' => JobApplication::latest()->take(5)->get(),
            'enquiries' => Enquiry::latest()->take(5)->get(),
            'loanApplications' => LoanApplication::latest()->take(5)->get(),
            'counts' => [
                'jobs' => JobOpening::count(),
                'applications' => JobApplication::count(),
                'enquiries' => Enquiry::count(),
                'loanApplications' => LoanApplication::count(),
            ],
        ]);
    }
}