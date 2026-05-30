<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(10);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string',
            'media_path' => 'nullable|string|max:255',
            // Allow common image + video mime types (browser mime can vary)
            'media_file' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime,video/webm,video/x-matroska|max:102400',
            'media_type' => 'required|string|in:image,video',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        $data['is_featured'] = $request->has('is_featured');

        // Prefer upload file if provided, otherwise use media_path.
        if ($request->hasFile('media_file')) {
            $folder = $data['media_type'] === 'video' ? 'gallery/video' : 'gallery';
            $path = $request->file('media_file')->store($folder, 'public');
            $data['media_path'] = $path;
        } else {
            $request->validate([
                'media_path' => 'required',
            ]);
        }

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string',
            'media_path' => 'nullable|string|max:255',
            'media_file' => 'nullable|file|mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime,video/webm,video/x-matroska|max:102400',
            'media_type' => 'required|string|in:image,video',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('media_file')) {
            // Optionally delete old file if it is stored on public disk
            if ($galeri->media_path && !str_starts_with($galeri->media_path, 'http') && str_starts_with($galeri->media_path, 'gallery')) {
                Storage::disk('public')->delete($galeri->media_path);
            }

            $folder = $data['media_type'] === 'video' ? 'gallery/video' : 'gallery';
            $path = $request->file('media_file')->store($folder, 'public');
            $data['media_path'] = $path;
        } else {
            $request->validate([
                'media_path' => 'required',
            ]);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $galeri->delete();

        return back()->with('success', 'Item galeri berhasil dihapus.');
    }

    // Simple JSON endpoint for admin gallery picker
    public function apiList(Request $request)
    {
        $items = Galeri::latest()->limit(200)->get(['id', 'title', 'media_path', 'media_type']);

        return response()->json($items);
    }
}
