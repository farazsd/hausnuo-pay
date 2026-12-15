<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LendingPartner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = LendingPartner::latest()->paginate(10);
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->only(['name', 'badge', 'description']);
        $data['supported_products'] = $request->supported_products
            ? array_map('trim', explode("\n", $request->supported_products))
            : [];

        LendingPartner::create($data);
        return redirect()->route('admin.partners.index')->with('success', 'Partner created successfully!');
    }

    public function show(LendingPartner $partner)
    {
        return view('admin.partners.show', compact('partner'));
    }

    public function edit(LendingPartner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, LendingPartner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->only(['name', 'badge', 'description']);
        $data['supported_products'] = $request->supported_products
            ? array_map('trim', explode("\n", $request->supported_products))
            : [];

        $partner->update($data);
        return redirect()->route('admin.partners.index')->with('success', 'Partner updated successfully!');
    }

    public function destroy(LendingPartner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.partners.index')->with('success', 'Partner deleted!');
    }
}