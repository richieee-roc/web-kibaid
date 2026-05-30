@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Manajemen Galeri</h1>
            <p class="text-slate-400 mt-1">Tampilkan dokumentasi kegiatan dengan koleksi foto yang tertata rapi.</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
            Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-200 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($galeris as $foto)
        <div class="overflow-hidden rounded-[1.75rem] border border-slate-800 bg-slate-900/90 shadow-2xl shadow-slate-950/40 transition hover:-translate-y-1 hover:border-cyan-500/20">
            <img src="{{ asset('storage/' . $foto->media_path) }}" alt="{{ $foto->title }}" class="h-48 w-full object-cover" />
            <div class="p-5">
                <h3 class="text-lg font-semibold text-white">{{ $foto->title }}</h3>
                <div class="mt-4 flex items-center justify-between text-sm text-slate-400">
                    <a href="{{ route('admin.galeri.edit', $foto) }}" class="text-cyan-300 hover:text-cyan-100">Edit</a>
                    <form action="{{ route('admin.galeri.destroy', $foto) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-200">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
