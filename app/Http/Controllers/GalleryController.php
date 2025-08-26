<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('creator')->orderByDesc('created_at')->get();
        return view('galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:20480',
            'media_type' => 'nullable|in:image,video',
            'is_active' => 'nullable|boolean',
        ]);

        $file = $request->file('file');
        $mediaType = $request->input('media_type') ?: ($file->getMimeType() && str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image');
        // Store on public disk to expose via /storage symlink, like letters module
        $storedPath = $file->store('uploads/gallery', 'public');

        $gallery = Gallery::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => 'storage/' . $storedPath,
            'media_type' => $mediaType,
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('creator');
        return view('galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        return view('galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:20480',
            'media_type' => 'nullable|in:image,video',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'media_type' => $request->input('media_type', $gallery->media_type),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('file')) {
            // delete old file if present (strip leading storage/ to get disk path)
            if ($gallery->file_path) {
                $old = str_starts_with($gallery->file_path, 'storage/') ? substr($gallery->file_path, 8) : $gallery->file_path;
                Storage::disk('public')->delete($old);
            }
            $file = $request->file('file');
            $data['media_type'] = $request->input('media_type') ?: ($file->getMimeType() && str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image');
            $newPath = $file->store('uploads/gallery', 'public');
            $data['file_path'] = 'storage/' . $newPath;
        }

        $gallery->update($data);

        return redirect()->route('galleries.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->file_path) {
            $old = str_starts_with($gallery->file_path, 'storage/') ? substr($gallery->file_path, 8) : $gallery->file_path;
            Storage::disk('public')->delete($old);
        }
        $gallery->delete();
        return redirect()->route('galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}

        $gallery->delete();
        return redirect()->route('galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}
