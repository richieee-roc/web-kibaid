@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40 space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Pesan dari {{ $pesan->name }}</h1>
                <p class="text-slate-400 mt-1">Detail pesan jemaat dan informasi kontak.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
                <a href="{{ route('admin.pesan.edit', $pesan) }}" class="inline-flex items-center gap-2 rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Edit</a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-[1.75rem] border border-slate-800 bg-slate-950/80 p-6">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-400 mb-3">Informasi Pengirim</p>
                <div class="space-y-3 text-slate-200">
                    <div><strong>Nama:</strong> {{ $pesan->name }}</div>
                    <div><strong>Email:</strong> {{ $pesan->email }}</div>
                    <div><strong>Telepon:</strong> {{ $pesan->phone ?: '-' }}</div>
                    <div><strong>Status:</strong> {{ ucfirst($pesan->status) }}</div>
                    <div><strong>Dibaca:</strong> {{ $pesan->read_at ? $pesan->read_at->format('d M Y H:i') : 'Belum' }}</div>
                </div>
            </div>
            <div class="rounded-[1.75rem] border border-slate-800 bg-slate-950/80 p-6">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-400 mb-3">Subjek & Pesan</p>
                <h2 class="text-xl font-semibold text-white mb-4">{{ $pesan->subject }}</h2>
                <p class="text-slate-200 leading-relaxed whitespace-pre-line">{{ $pesan->message }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <form action="{{ route('admin.pesan.destroy', $pesan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-500 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-600 transition">Hapus Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection
