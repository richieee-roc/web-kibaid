@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Manajemen Jadwal</h1>
            <p class="text-slate-400 mt-1">Atur jadwal kegiatan gereja dengan tampilan yang rapi dan mudah dibaca.</p>
        </div>
        <a href="{{ route('admin.jadwal.create') }}" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
            Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-200 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-[2rem] border border-slate-800 bg-slate-900/90 shadow-2xl shadow-slate-950/40">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Kegiatan</th>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Lokasi</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Waktu</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 text-slate-200">
                @foreach($jadwals as $jadwal)
                <tr class="hover:bg-slate-900/80">
                    <td class="py-4 px-6 whitespace-nowrap font-semibold">{{ $jadwal->title }}</td>
                    <td class="py-4 px-6">{{ $jadwal->location }}</td>
                    <td class="py-4 px-6 text-center text-slate-400">{{ $jadwal->date->format('d M Y') }} {{ $jadwal->start_time }}</td>
                    <td class="py-4 px-6 text-center">
                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="text-cyan-300 hover:text-cyan-100 font-semibold">Edit</a>
                            <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-200 font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
