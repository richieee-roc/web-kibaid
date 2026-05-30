<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Jadwal;
use App\Models\Galeri;
use App\Models\Majelis;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch all published berita
        $beritas = Berita::published()->get();

        // Fetch all upcoming jadwal grouped by day (get all unique days with their events)
        $jadwals = Jadwal::upcoming()->get();
        
        // Group jadwals by date for display (all days, no limit)
        $jadwalsByDay = $jadwals->groupBy(function ($item) {
            return $item->date->format('l'); // Group by day name
        });

        // Fetch all published galeri
        $galeri = Galeri::published()->get();

        // Fetch all active majelis ordered by order attribute
        $majelis = Majelis::where('active', true)->orderBy('order', 'asc')->get();

        return view('welcome', compact('beritas', 'jadwalsByDay', 'galeri', 'majelis'));
    }
}
