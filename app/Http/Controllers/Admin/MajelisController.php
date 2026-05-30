<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Majelis;
use Illuminate\Http\Request;

class MajelisController extends Controller
{
    public function index()
    {
        $majelis = Majelis::orderBy('order')->paginate(10);
        return view('admin.majelis.index', compact('majelis'));
    }

    public function create()
    {
        return view('admin.majelis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'photo_file' => 'required|image|max:5120',
            'bio' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean',
        ]);

        $data['active'] = $request->has('active');

        if ($request->hasFile('photo_file')) {
            $path = $request->file('photo_file')->store('majelis', 'public');
            $data['photo'] = $path;
        }

        Majelis::create($data);

        return redirect()->route('admin.majelis.index')->with('success', 'Majelis berhasil ditambahkan.');
    }

    public function edit(Majelis $majelis)
    {
        return view('admin.majelis.edit', compact('majelis'));
    }

    public function update(Request $request, Majelis $majelis)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'photo_file' => 'nullable|image|max:5120',
            'bio' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean',
        ]);

        $data['active'] = $request->has('active');

        if ($request->hasFile('photo_file')) {
            if ($majelis->photo && !str_starts_with($majelis->photo, 'http') && !str_starts_with($majelis->photo, '/')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($majelis->photo);
            }
            $path = $request->file('photo_file')->store('majelis', 'public');
            $data['photo'] = $path;
        }

        $majelis->update($data);

        return redirect()->route('admin.majelis.index')->with('success', 'Majelis berhasil diperbarui.');
    }

    public function destroy(Majelis $majelis)
    {
        $majelis->delete();

        return back()->with('success', 'Majelis berhasil dihapus.');
    }
}
