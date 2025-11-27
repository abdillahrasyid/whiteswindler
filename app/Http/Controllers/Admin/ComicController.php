<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComicController extends Controller
{
    public function index()
    {
        $comics = Comic::latest()->paginate(10);
        return view('admin.comics.index', compact('comics'));
    }

    public function create()
    {
        return view('admin.comics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:comics,slug|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:10240', // Max 10MB
            'pdf_file' => 'nullable|mimes:pdf|max:51200', // Max 50MB
        ]);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('comics/covers', 'public');
            $validated['cover_image'] = Storage::url($path);
        }

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('comics/pdfs', 'public');
            $validated['pdf_path'] = Storage::url($path);
        }

        Comic::create($validated);

        return redirect()->route('admin.comics.index')->with('success', 'Comic created successfully.');
    }

    public function show(Comic $comic)
    {
        return view('admin.comics.show', compact('comic'));
    }

    public function edit(Comic $comic)
    {
        return view('admin.comics.edit', compact('comic'));
    }

    public function update(Request $request, Comic $comic)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:comics,slug,' . $comic->id . '|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:10240', // Max 10MB
            'pdf_file' => 'nullable|mimes:pdf|max:51200', // Max 50MB
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old cover if exists
            if ($comic->cover_image) {
                $oldPath = str_replace('/storage/', '', $comic->cover_image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('cover_image')->store('comics/covers', 'public');
            $validated['cover_image'] = Storage::url($path);
        }

        if ($request->hasFile('pdf_file')) {
            // Delete old PDF if exists
            if ($comic->pdf_path) {
                $oldPath = str_replace('/storage/', '', $comic->pdf_path);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('pdf_file')->store('comics/pdfs', 'public');
            $validated['pdf_path'] = Storage::url($path);
        }

        $comic->update($validated);

        return redirect()->route('admin.comics.index')->with('success', 'Comic updated successfully.');
    }

    public function destroy(Comic $comic)
    {
        if ($comic->cover_image) {
            $oldPath = str_replace('/storage/', '', $comic->cover_image);
            Storage::disk('public')->delete($oldPath);
        }
        if ($comic->pdf_path) {
            $oldPath = str_replace('/storage/', '', $comic->pdf_path);
            Storage::disk('public')->delete($oldPath);
        }
        
        $comic->delete();
        return redirect()->route('admin.comics.index')->with('success', 'Comic deleted successfully.');
    }
}
