@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="beranda" class="relative bg-gradient-to-br from-slate-950 via-blue-900 to-violet-700 text-white py-20 overflow-hidden">
        <div class="absolute inset-0 bg-black/25"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-fuchsia-500/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center hero-3d-container">
            <div class="relative mx-auto max-w-4xl hero-3d-card rounded-[2rem] border border-white/10 bg-white/10 p-10 shadow-2xl shadow-cyan-500/15 backdrop-blur-xl overflow-hidden">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Shalom, Selamat Datang di<br>
                    <span class="text-cyan-300">KIBAID Jemaat Wawondula</span>
                </h1>
                <p class="text-xl md:text-2xl text-slate-200 mb-8 max-w-3xl mx-auto">
                    Gereja yang melayani dengan kasih dan mengajarkan firman Tuhan untuk kemuliaan-Nya
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#tentang" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-cyan-400 to-sky-600 text-white font-semibold rounded-full shadow-lg shadow-cyan-500/25 hover:from-cyan-500 hover:to-sky-700 transition">
                        Jelajahi Lebih Lanjut
                    </a>
                    <a href="#jadwal" class="inline-flex items-center justify-center px-8 py-4 bg-white/10 border border-white/20 text-white font-semibold rounded-full hover:bg-white/20 transition">
                        Lihat Jadwal Ibadah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="py-20 bg-slate-950 text-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Tentang Kami</h2>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    KIBAID Jemaat Wawondula adalah komunitas gereja yang berkomitmen untuk melayani Tuhan dan sesama melalui ibadah, pengajaran firman, dan persekutuan yang penuh kasih.
                </p>
            </div>

            <!-- Visi & Misi -->
            <div class="grid md:grid-cols-2 gap-12 mb-16">
                <div class="bg-slate-900/90 p-8 rounded-3xl shadow-2xl shadow-black/20 border border-slate-800">
                    <h3 class="text-2xl font-bold text-white mb-4">Visi Kami</h3>
                    <p class="text-slate-300 leading-relaxed">
                        Menjadi gereja yang hidup dan bertumbuh dalam iman, mengasihi Tuhan dan sesama, serta menjadi berkat bagi masyarakat sekitar.
                    </p>
                </div>
                <div class="bg-slate-900/90 p-8 rounded-3xl shadow-2xl shadow-black/20 border border-slate-800">
                    <h3 class="text-2xl font-bold text-white mb-4">Misi Kami</h3>
                    <ul class="text-slate-300 space-y-2">
                        <li>• Memberitakan Injil Kristus kepada semua orang</li>
                        <li>• Membina jemaat melalui pengajaran firman Tuhan</li>
                        <li>• Membangun persekutuan yang erat dan saling mengasihi</li>
                        <li>• Melayani masyarakat dengan kasih Kristus</li>
                    </ul>
                </div>
            </div>

            <!-- Ayat Alkitab -->
            <div class="bg-gradient-to-r from-sky-700 via-indigo-700 to-violet-700 p-10 rounded-[2rem] text-center shadow-2xl shadow-slate-800 mb-16">
                <blockquote class="text-2xl italic text-slate-100 mb-4">
                    "Karena itu pergilah, jadikanlah semua bangsa murid-Ku dan baptislah mereka dalam nama Bapa dan Anak dan Roh Kudus"
                </blockquote>
                <cite class="text-slate-200">- Matius 28:19</cite>
            </div>

            <!-- Nilai-Nilai -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-slate-900/90 p-6 rounded-3xl shadow-2xl shadow-black/15 border border-slate-800 text-center">
                    <div class="w-16 h-16 bg-rose-500/10 rounded-full flex items-center justify-center mx-auto mb-4 text-rose-400 shadow-inner shadow-rose-500/20">
                        <svg class="w-8 h-8 text-rose-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-white mb-2">Kasih</h4>
                    <p class="text-slate-300">Melayani dengan kasih Kristus kepada semua orang</p>
                </div>

                <div class="bg-slate-900/90 p-6 rounded-3xl shadow-2xl shadow-black/15 border border-slate-800 text-center">
                    <div class="w-16 h-16 bg-cyan-400/10 rounded-full flex items-center justify-center mx-auto mb-4 text-cyan-500 shadow-inner shadow-cyan-400/20">
                        <svg class="w-8 h-8 text-cyan-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-white mb-2">Firman</h4>
                    <p class="text-slate-300">Mengajarkan dan hidup sesuai firman Tuhan</p>
                </div>

                <div class="bg-slate-900/90 p-6 rounded-3xl shadow-2xl shadow-black/15 border border-slate-800 text-center">
                    <div class="w-16 h-16 bg-emerald-400/10 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-500 shadow-inner shadow-emerald-400/20">
                        <svg class="w-8 h-8 text-emerald-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0017.94 6H16c-.55 0-1 .45-1 1v2H8V7c0-.55-.45-1-1-1H5.94c-.81 0-1.54.47-1.84 1.37L1.5 10H4v6c0 1.66 1.34 3 3 3h6c1.66 0 3-1.34 3-3z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-white mb-2">Persekutuan</h4>
                    <p class="text-slate-300">Membangun persekutuan yang erat antar jemaat</p>
                </div>

                <div class="bg-slate-900/90 p-6 rounded-3xl shadow-2xl shadow-black/15 border border-slate-800 text-center">
                    <div class="w-16 h-16 bg-fuchsia-400/10 rounded-full flex items-center justify-center mx-auto mb-4 text-fuchsia-500 shadow-inner shadow-fuchsia-400/20">
                        <svg class="w-8 h-8 text-fuchsia-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-white mb-2">Ibadah</h4>
                    <p class="text-slate-300">Memuliakan Tuhan dalam setiap ibadah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Artikel -->
    <section id="berita" class="py-20 bg-slate-900 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Berita & Artikel</h2>
                <p class="text-xl text-slate-400">Informasi terbaru seputar kegiatan dan acara gereja</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @forelse($beritas as $berita)
                <article class="card-3d bg-slate-950 border border-slate-800/80 rounded-xl overflow-hidden shadow-2xl shadow-black/30 transition hover:border-slate-700">
                    @if($berita->image)
                        @if(str_starts_with($berita->image, 'http'))
                            <img src="{{ $berita->image }}" alt="{{ $berita->title }}" class="w-full h-48 object-cover">
                        @elseif(str_starts_with($berita->image, '/'))
                            <img src="{{ $berita->image }}" alt="{{ $berita->title }}" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="w-full h-48 object-cover">
                        @endif
                    @else
                        <div class="w-full h-48 bg-slate-900 flex items-center justify-center border-b border-slate-850">
                            <span class="text-slate-500">Tidak ada gambar</span>
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-cyan-500/10 text-cyan-400 text-sm font-medium rounded-full border border-cyan-500/20">Berita</span>
                            <span class="text-sm text-slate-400">{{ $berita->published_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ $berita->title }}</h3>
                        <p class="text-slate-300 mb-4">{{ Str::limit($berita->excerpt ?? $berita->content, 100) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-400">{{ $berita->author?->name ?? 'Admin' }}</span>
                            <a href="#" class="text-cyan-400 hover:text-cyan-300 font-medium transition">Baca Selengkapnya</a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    <p>Tidak ada berita yang dipublikasikan.</p>
                </div>
                @endforelse
            </div>

            <!-- Download Dokumen -->
            <div class="card-3d bg-slate-950 text-slate-100 p-8 rounded-[2rem] shadow-2xl shadow-black/40 border border-slate-800">
                <h3 class="text-2xl font-bold text-white mb-6 text-center">Unduh Dokumen</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="#" class="bg-slate-900/90 p-6 rounded-3xl shadow-lg hover:shadow-xl transition text-center border border-slate-800 hover:border-cyan-500/30 group">
                        <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mx-auto mb-4 text-cyan-400 group-hover:bg-cyan-500/20 transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-white">Tata Ibadah Minggu</h4>
                    </a>
                    <a href="#" class="bg-slate-900/90 p-6 rounded-3xl shadow-lg hover:shadow-xl transition text-center border border-slate-800 hover:border-emerald-500/30 group">
                        <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mx-auto mb-4 text-emerald-400 group-hover:bg-emerald-500/20 transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-white">Warta Jemaat</h4>
                    </a>
                    <a href="#" class="bg-slate-900/90 p-6 rounded-3xl shadow-lg hover:shadow-xl transition text-center border border-slate-800 hover:border-violet-500/30 group">
                        <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mx-auto mb-4 text-violet-400 group-hover:bg-violet-500/20 transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-white">Renungan Harian</h4>
                    </a>
                    <a href="#" class="bg-slate-900/90 p-6 rounded-3xl shadow-lg hover:shadow-xl transition text-center border border-slate-800 hover:border-amber-500/30 group">
                        <div class="w-12 h-12 bg-amber-400/10 rounded-xl flex items-center justify-center mx-auto mb-4 text-amber-400 group-hover:bg-amber-400/20 transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-white">Jadwal Pelayanan</h4>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal Ibadah & Kegiatan -->
    <section id="jadwal" class="py-20 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Jadwal Ibadah & Kegiatan</h2>
                <p class="text-xl text-slate-400">Bergabunglah bersama kami dalam berbagai ibadah dan kegiatan gereja</p>
            </div>

            <!-- Jadwal Rutin -->
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                @forelse($jadwalsByDay as $dayName => $dayJadwals)
                <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/25 border border-slate-800">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-cyan-500/10 rounded-lg flex items-center justify-center text-cyan-400 border border-cyan-500/20">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">{{ $dayName }}</h3>
                    </div>
                    <div class="space-y-4">
                        @foreach($dayJadwals as $jadwal)
                        <div class="border-l-4 border-cyan-500 pl-4">
                            <h4 class="font-semibold text-white">{{ $jadwal->title }}</h4>
                            <p class="text-sm text-slate-300">{{ $jadwal->start_time }} - {{ $jadwal->end_time }}</p>
                            <p class="text-sm text-slate-400">{{ $jadwal->location ?? $jadwal->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    <p>Tidak ada jadwal yang tersedia.</p>
                </div>
                @endforelse
            </div>

            <!-- Acara Mendatang -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-white mb-8 text-center">Acara Mendatang</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 border-l-4 border-l-yellow-500">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-yellow-500/10 text-yellow-400 text-sm font-medium rounded-full border border-yellow-500/20">Upcoming</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Paskah 2026</h4>
                        <p class="text-slate-300 mb-3">20 April 2026 • 07:00</p>
                        <p class="text-sm text-slate-400">Perayaan Kebangkitan Yesus Kristus</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 border-l-4 border-l-yellow-500">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-yellow-500/10 text-yellow-400 text-sm font-medium rounded-full border border-yellow-500/20">Upcoming</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Bakti Sosial</h4>
                        <p class="text-slate-300 mb-3">15 Mei 2026 • 08:00</p>
                        <p class="text-sm text-slate-400">Kegiatan pelayanan di Panti Asuhan</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 border-l-4 border-l-yellow-500">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-yellow-500/10 text-yellow-400 text-sm font-medium rounded-full border border-yellow-500/20">Upcoming</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Retreat Pemuda</h4>
                        <p class="text-slate-300 mb-3">5-7 Juni 2026 • 3 Hari</p>
                        <p class="text-sm text-slate-400">Retret rohani untuk pemuda gereja</p>
                    </div>
                </div>
            </div>

            <!-- Download Jadwal -->
            <div class="bg-gradient-to-r from-cyan-600 via-blue-700 to-violet-600 text-white p-10 rounded-[2rem] text-center shadow-2xl shadow-slate-800/30">
                <h3 class="text-3xl font-bold mb-4">Unduh Jadwal Lengkap</h3>
                <p class="text-cyan-100 mb-6 max-w-2xl mx-auto">Dapatkan jadwal lengkap kegiatan gereja dalam format PDF</p>
                <a href="#" class="inline-flex items-center gap-2 bg-white text-slate-950 px-8 py-3 rounded-full font-semibold hover:bg-slate-100 transition shadow-lg shadow-white/20">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <path d="M14 2v6h6"/>
                    </svg>
                    Download Jadwal PDF
                </a>
            </div>
        </div>
    </section>

    <!-- Galeri Foto -->
    <section id="galeri" class="py-20 bg-slate-900 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Galeri Foto</h2>
                <p class="text-xl text-slate-400">Dokumentasi kegiatan dan momen berharga di gereja kami</p>
            </div>

            @if($galeri->isNotEmpty())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($galeri as $item)
                <div class="bg-slate-950 rounded-lg overflow-hidden shadow-xl shadow-black/25 border border-slate-800 hover:border-slate-700 transition">
                    @if($item->media_path)
                        @if(str_starts_with($item->media_path, 'http'))
                            <img src="{{ $item->media_path }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        @elseif(str_starts_with($item->media_path, '/'))
                            <img src="{{ $item->media_path }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('storage/' . $item->media_path) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        @endif
                    @else
                        <div class="w-full h-48 bg-slate-900 flex items-center justify-center">
                            <span class="text-slate-550 text-slate-500">Tidak ada gambar</span>
                        </div>
                    @endif
                    <div class="p-4">
                        <h4 class="text-lg font-bold text-white">{{ $item->title }}</h4>
                        @if($item->caption)
                            <p class="text-sm text-slate-300 mt-2">{{ Str::limit($item->caption, 100) }}</p>
                        @endif
                        <p class="text-xs text-slate-400 mt-2">{{ $item->published_at?->format('d M Y') ?? 'Tidak ditentukan' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12 text-slate-550 text-slate-500">
                <p>Tidak ada galeri foto yang tersedia.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Majelis Gereja -->
    <section id="majelis" class="py-20 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Majelis Gereja</h2>
                <p class="text-xl text-slate-400">Para pelayan yang dipercaya untuk memimpin dan melayani jemaat</p>
            </div>

            <!-- Pengurus Majelis -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold text-white mb-8 text-center">Pengurus Majelis</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($majelis as $m)
                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/25 border border-slate-800 text-center hover:border-slate-700 transition">
                        @if($m->photo)
                            @if(str_starts_with($m->photo, 'http'))
                                <img src="{{ $m->photo }}" alt="{{ $m->name }}" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border border-slate-750">
                            @elseif(str_starts_with($m->photo, '/'))
                                <img src="{{ $m->photo }}" alt="{{ $m->name }}" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border border-slate-750">
                            @else
<img src="{{ asset('storage/' . $m->photo) }}" alt="{{ $m->name }}" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border border-slate-750">
                            @endif
                        @else
<div class="w-24 h-24 rounded-full mx-auto mb-4 bg-cyan-500/10 flex items-center justify-center text-cyan-400 font-bold text-2xl border border-cyan-500/20">
                                {{ strtoupper(substr($m->name, 0, 2)) }}
                            </div>
                        @endif
                        <h4 class="text-lg font-bold text-white">{{ $m->name }}</h4>
                        <p class="text-cyan-400 font-medium mb-2">{{ $m->role }}</p>
                        @if($m->contact)
                        <div class="text-sm text-slate-300 space-y-1">
                            <p>{{ $m->contact }}</p>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="col-span-4 text-center py-12 text-slate-500">
                        <p>Tidak ada data majelis yang tersedia.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Komisi-Komisi Gereja -->
            <div>
                <h3 class="text-2xl font-bold text-white mb-8 text-center">Komisi-Komisi Gereja</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 border border-blue-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Ibadah</h4>
                                <p class="text-sm text-slate-400">5 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Mengatur dan melayani dalam ibadah gereja</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-emerald-500/10 rounded-lg flex items-center justify-center text-emerald-400 border border-emerald-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Pendidikan</h4>
                                <p class="text-sm text-slate-400">6 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Membina pendidikan warga gereja</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center text-orange-400 border border-orange-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Diakonia</h4>
                                <p class="text-sm text-slate-400">4 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Pelayanan sosial dan kepedulian</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-purple-500/10 rounded-lg flex items-center justify-center text-purple-400 border border-purple-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Pemuda</h4>
                                <p class="text-sm text-slate-400">7 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Pembinaan dan kegiatan pemuda</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-pink-500/10 rounded-lg flex items-center justify-center text-pink-400 border border-pink-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Musik</h4>
                                <p class="text-sm text-slate-400">8 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Pelayanan musik dan pujian</p>
                    </div>

                    <div class="bg-slate-900 p-6 rounded-xl shadow-xl shadow-black/20 border border-slate-800 hover:border-slate-700 transition">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-indigo-500/10 rounded-lg flex items-center justify-center text-indigo-400 border border-indigo-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white">Komisi Kesaksian</h4>
                                <p class="text-sm text-slate-400">5 Anggota</p>
                            </div>
                        </div>
                        <p class="text-slate-350 text-slate-300">Penginjilan dan pelayanan misi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hubungi Kami -->
    <section id="kontak" class="py-20 bg-slate-900 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Hubungi Kami</h2>
                <p class="text-xl text-slate-400">Kami senang mendengar dari Anda. Kirimkan saran, kritik, atau pertanyaan Anda</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Informasi Kontak -->
                <div class="space-y-8">
                    <a href="https://maps.app.goo.gl/2RVUcsVBFD7gEpFQ6" target="_blank" rel="noopener noreferrer" class="flex items-start gap-4 p-4 rounded-2xl bg-slate-950/40 border border-slate-800 hover:bg-slate-900/60 hover:border-cyan-500/30 transition group">
                        <div class="w-12 h-12 bg-blue-500/10 text-cyan-400 border border-blue-500/20 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-cyan-500/20 group-hover:text-cyan-300 transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-1 flex items-center gap-2 group-hover:text-cyan-300 transition">
                                Alamat
                                <svg class="w-4 h-4 text-slate-500 group-hover:text-cyan-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </h3>
                            <p class="text-slate-300 text-sm leading-relaxed">Jl. Budi Utomo, Kec. Towuti, Wawondula<br>Kabupaten Luwu Timur, Sulawesi Selatan</p>
                        </div>
                    </a>

                    <!-- Peta Lokasi Interaktif -->
                    <a href="https://maps.app.goo.gl/2RVUcsVBFD7gEpFQ6" target="_blank" rel="noopener noreferrer" class="block max-w-md overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/40 p-2 hover:border-cyan-500/30 hover:shadow-xl hover:shadow-cyan-500/5 transition group">
                        <div class="relative rounded-xl overflow-hidden aspect-video">
                            <img src="{{ asset('church_map_location.png') }}" alt="Peta Lokasi Gereja Kibaid Wawondula" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-slate-950/20 group-hover:bg-transparent transition duration-300 flex items-center justify-center">
                                <div class="bg-slate-950/80 border border-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-full flex items-center gap-2 shadow-lg shadow-black/40 opacity-90 group-hover:opacity-100 transition duration-300">
                                    <svg class="w-4 h-4 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.9a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    Buka di Google Maps
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Telepon</h3>
                            <p class="text-slate-350 text-slate-300">+62 812-3456-7890<br>+62 821-9876-5432</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-500/10 text-purple-450 text-purple-400 border border-purple-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Email</h3>
                            <p class="text-slate-350 text-slate-300">info@kibaidwawondula.org<br>gereja@kibaidwawondula.org</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-orange-500/10 text-orange-400 border border-orange-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/>
                                <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-2">Jam Pelayanan</h3>
                            <p class="text-slate-350 text-slate-300">Senin - Jumat: 08:00 - 16:00<br>Sabtu: 08:00 - 12:00<br>Minggu: Ibadah</p>
                        </div>
                    </div>

                    <!-- Media Sosial -->
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Media Sosial</h3>
                        <div class="flex gap-4">
                            <a href="#" class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-pink-600 text-white rounded-lg flex items-center justify-center hover:bg-pink-700 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-5.153-5.008-5.153-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.75.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.747-1.378 0 0-.599 2.282-.744 2.84-.282 1.084-1.064 2.456-1.549 3.235C9.584 23.815 10.77 24.001 12.017 24.001c6.624 0 11.99-5.367 11.99-11.987C24.007 5.367 18.641.001.012.017z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-red-600 text-white rounded-lg flex items-center justify-center hover:bg-red-700 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0C.488 3.45.029 5.804 0 12c.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0C23.512 20.55 23.971 18.196 24 12c-.029-6.185-.484-8.549-4.385-8.816zM9 16V8l8 3.993L9 16z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Form Kontak -->
                <div class="bg-slate-950 p-8 rounded-2xl border border-slate-800">
                    <h3 class="text-2xl font-bold text-white mb-6">Kirim Saran & Kritik</h3>
                    <form class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-350 text-slate-350 text-slate-300 mb-2">Nama Lengkap</label>
                            <input type="text" class="w-full px-4 py-3 border border-slate-800 bg-slate-900 rounded-lg text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-350 text-slate-300 mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 border border-slate-800 bg-slate-900 rounded-lg text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-350 text-slate-300 mb-2">Subjek</label>
                            <input type="text" class="w-full px-4 py-3 border border-slate-800 bg-slate-900 rounded-lg text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-350 text-slate-300 mb-2">Pesan</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-slate-800 bg-slate-900 rounded-lg text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none transition"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-cyan-500 text-slate-950 py-3 px-6 rounded-lg font-bold hover:bg-cyan-400 transition shadow-lg shadow-cyan-500/20">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
