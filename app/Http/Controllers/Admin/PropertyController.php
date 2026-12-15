<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'highlight' => 'required|string|max:255',
        ]);

        $data = $request->only(['name', 'status', 'category', 'city', 'location', 'highlight']);
        $data['features'] = $request->features
            ? array_map('trim', explode("\n", $request->features))
            : [];

        Property::create($data);
        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully!');
    }

    public function show(Property $property)
    {
        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'highlight' => 'required|string|max:255',
        ]);

        $data = $request->only(['name', 'status', 'category', 'city', 'location', 'highlight']);
        $data['features'] = $request->features
            ? array_map('trim', explode("\n", $request->features))
            : [];

        $property->update($data);
        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('admin.properties.index')->with('success', 'Property deleted!');
    }
}