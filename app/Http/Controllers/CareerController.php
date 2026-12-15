<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(Request $request)
    {
        $query = JobOpening::where('is_active', true);

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('designation')) {
            $query->where('designation', $request->designation);
        }
        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        $jobs = $query->latest()->get();

        // Filter dropdowns ke liye unique values
        $departments = JobOpening::where('is_active', true)->distinct()->pluck('department')->filter()->values();
        $designations = JobOpening::where('is_active', true)->distinct()->pluck('designation')->filter()->values();
        $states = JobOpening::where('is_active', true)->distinct()->pluck('state')->filter()->values();
        $districts = JobOpening::where('is_active', true)->distinct()->pluck('district')->filter()->values();

        return view('careers', compact('jobs', 'departments', 'designations', 'states', 'districts'));
    }
}