<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    public function index()
    {
        $pesans = Pesan::latest()->paginate(10);
        return view('admin.pesan.index', compact('pesans'));
    }

    public function show(Pesan $pesan)
    {
        if (! $pesan->read_at) {
            $pesan->update(['read_at' => now(), 'status' => 'read']);
        }

        return view('admin.pesan.show', compact('pesan'));
    }

    public function edit(Pesan $pesan)
    {
        return view('admin.pesan.edit', compact('pesan'));
    }

    public function update(Request $request, Pesan $pesan)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'required|string|in:new,read,closed',
        ]);

        $pesan->update($data);

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil diperbarui.');
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
