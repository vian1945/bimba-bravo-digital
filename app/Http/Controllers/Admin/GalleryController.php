<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest('event_date')->paginate(15);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'nullable|date',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|max:3072',
            'image_url' => 'nullable|string|max:500',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('public/galleries');
            $validated['image_path'] = 'storage/'.str_replace('public/', '', $path);
        } else {
            $validated['image_path'] = $request->input('image_url') ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80';
        }

        Gallery::create($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi kegiatan berhasil ditambahkan ke galeri.');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'nullable|date',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|max:3072',
            'image_url' => 'nullable|string|max:500',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('public/galleries');
            $validated['image_path'] = 'storage/'.str_replace('public/', '', $path);
        } elseif ($request->filled('image_url')) {
            $validated['image_path'] = $request->input('image_url');
        }

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
