<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:5120',
            'author_id' => 'nullable|integer',
            'published_at' => 'nullable|date',
            'status' => 'required|string|in:draft,published',
        ]);

        $data['slug'] = Str::slug($data['title']);

        // handle uploaded image file if present
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('berita', 'public');
            $data['image'] = $path;
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:5120',
            'author_id' => 'nullable|integer',
            'published_at' => 'nullable|date',
            'status' => 'required|string|in:draft,published',
        ]);

        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image_file')) {
            // delete previous file if it looks like a storage path
            if ($berita->image && !str_starts_with($berita->image, 'http')) {
                Storage::disk('public')->delete($berita->image);
            }
            $path = $request->file('image_file')->store('berita', 'public');
            $data['image'] = $path;
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
