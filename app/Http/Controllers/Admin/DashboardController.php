<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jadwal;
use App\Models\Majelis;
use App\Models\Pesan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'beritaCount' => Berita::count(),
            'jadwalCount' => Jadwal::where('status', 'confirmed')->count(),
            'galeriCount' => Galeri::count(),
            'majelisCount' => Majelis::count(),
            'pesanCount' => Pesan::where('status', 'new')->count(),
            'recentBerita' => Berita::latest('published_at')->take(3)->get(),
            'recentPesan' => Pesan::latest()->take(3)->get(),
        ]);
    }
}
