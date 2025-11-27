<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;

class WebinarController extends Controller
{
    public function index()
    {
        $webinars = Webinar::latest()->paginate(10);
        return view('admin.webinars.index', compact('webinars'));
    }

    public function create()
    {
        return view('admin.webinars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:webinars,slug|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'registration_link' => 'nullable|url',
            'is_live' => 'boolean',
        ]);

        $validated['is_live'] = $request->has('is_live');

        Webinar::create($validated);

        return redirect()->route('admin.webinars.index')->with('success', 'Webinar created successfully.');
    }

    public function edit(Webinar $webinar)
    {
        return view('admin.webinars.edit', compact('webinar'));
    }

    public function update(Request $request, Webinar $webinar)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:webinars,slug,' . $webinar->id . '|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'registration_link' => 'nullable|url',
            'is_live' => 'boolean',
        ]);

        $validated['is_live'] = $request->has('is_live');

        $webinar->update($validated);

        return redirect()->route('admin.webinars.index')->with('success', 'Webinar updated successfully.');
    }

    public function destroy(Webinar $webinar)
    {
        $webinar->delete();
        return redirect()->route('admin.webinars.index')->with('success', 'Webinar deleted successfully.');
    }
}
