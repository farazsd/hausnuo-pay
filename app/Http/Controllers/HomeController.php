<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Property;
use App\Models\LendingPartner;
use App\Models\Branch;
use App\Models\Faq;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'loans' => Loan::all(),
            'properties' => Property::all(),
            'partners' => LendingPartner::all(),
            'branches' => Branch::all(),
            'faqs' => Faq::orderBy('order')->get(),
            'settings' => SiteSetting::pluck('value', 'key'),
        ]);
    }
}