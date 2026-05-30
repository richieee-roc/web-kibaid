@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Hero Summary -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-cyan-600 via-sky-600 to-indigo-700 p-8 shadow-2xl shadow-cyan-500/20">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.20),_transparent_25%)] pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 h-full w-72 bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="relative grid gap-8 xl:grid-cols-[1.5fr_1fr] items-center">
            <div>
                <span class="inline-flex rounded-full bg-white/15 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-white/80 mb-4">Dashboard Admin</span>
                <h1 class="text-4xl lg:text-5xl font-black text-white mb-4">Selamat Datang, Admin</h1>
                <p class="max-w-2xl text-slate-100/85 leading-relaxed text-lg">Kelola semua aspek website gereja dengan tampilan yang bersih, responsif, dan terstruktur.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white/20 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-950/20 hover:bg-white/30 transition">Kelola Berita</a>
                    <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-5 py-3 text-sm font-semibold text-slate-100 shadow-lg shadow-slate-950/15 hover:bg-white/20 transition">Kelola Jadwal</a>
                </div>
            </div>
            <div class="grid gap-4">
                <div class="rounded-[1.75rem] border border-white/10 bg-white/10 p-6 text-white shadow-inner shadow-white/5 backdrop-blur-xl">
                    <p class="text-sm uppercase tracking-[0.3em] text-white/60 mb-3">Status Akun</p>
                    <h2 class="text-3xl font-bold">Aktif</h2>
                    <p class="mt-2 text-sm text-white/75">Anda memiliki akses penuh ke seluruh fitur admin.</p>
                </div>
                <div class="rounded-[1.75rem] border border-white/10 bg-white/10 p-6 text-white shadow-inner shadow-white/5 backdrop-blur-xl">
                    <p class="text-sm uppercase tracking-[0.3em] text-white/60 mb-3">Keamanan</p>
                    <h2 class="text-3xl font-bold">Terjaga</h2>
                    <p class="mt-2 text-sm text-white/75">Semua akses login dikelola dengan aman melalui sistem.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Cepat -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40 transition hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/15 text-cyan-300 text-xl">A</span>
                <span class="text-3xl font-bold text-white">{{ $beritaCount }}</span>
            </div>
            <p class="text-sm text-slate-400 mb-2">Total Artikel</p>
            <p class="text-sm text-slate-500">Berita dan pengumuman aktif</p>
        </div>
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40 transition hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-300 text-xl">J</span>
                <span class="text-3xl font-bold text-white">{{ $jadwalCount }}</span>
            </div>
            <p class="text-sm text-slate-400 mb-2">Jadwal Aktif</p>
            <p class="text-sm text-slate-500">Acara dan kegiatan gereja</p>
        </div>
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40 transition hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/15 text-violet-300 text-xl">G</span>
                <span class="text-3xl font-bold text-white">{{ $galeriCount }}</span>
            </div>
            <p class="text-sm text-slate-400 mb-2">Foto Galeri</p>
            <p class="text-sm text-slate-500">Galeri dokumentasi jemaat</p>
        </div>
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40 transition hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500/15 text-amber-300 text-xl">P</span>
                <span class="text-3xl font-bold text-white">{{ $pesanCount }}</span>
            </div>
            <p class="text-sm text-slate-400 mb-2">Pesan Baru</p>
            <p class="text-sm text-slate-500">Kontak dari jemaat</p>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Artikel Terbaru</h2>
                    <p class="text-sm text-slate-400">Update konten berita terbaru secara cepat.</p>
                </div>
                <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 rounded-full bg-cyan-500/15 px-4 py-2 text-sm font-semibold text-cyan-200 hover:bg-cyan-500/25 transition">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @forelse($recentBerita as $berita)
                <div class="rounded-3xl border border-slate-800 bg-slate-950/80 p-4 transition hover:border-cyan-500/20 hover:bg-slate-900/90">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-white mb-1">{{ $berita->title }}</h3>
                            <p class="text-xs text-slate-400">{{ $berita->published_at ? $berita->published_at->format('d M Y') : 'Draft' }}</p>
                        </div>
                        @if($berita->status == 'published')
                            <span class="inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">Published</span>
                        @else
                            <span class="inline-flex rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">Draft</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-slate-500 py-8">
                    <p class="text-sm">Belum ada artikel</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Pesan Terbaru</h2>
                    <p class="text-sm text-slate-400">Lihat pesan jemaat terbaru dalam satu tampilan.</p>
                </div>
                <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center gap-2 rounded-full bg-cyan-500/15 px-4 py-2 text-sm font-semibold text-cyan-200 hover:bg-cyan-500/25 transition">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @forelse($recentPesan as $pesan)
                <div class="rounded-3xl border border-slate-800 bg-slate-950/80 p-4 transition hover:border-cyan-500/20 hover:bg-slate-900/90">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-white mb-1">{{ $pesan->name }}</h3>
                            <p class="text-sm text-slate-400">{{ $pesan->message ? Str::limit($pesan->message, 80) : ($pesan->subject ?: 'Tanpa Subjek') }}</p>
                        </div>
                        <div class="text-right text-xs text-slate-500 whitespace-nowrap">
                            {{ $pesan->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-slate-500 py-8">
                    <p class="text-sm">Belum ada pesan masuk</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
