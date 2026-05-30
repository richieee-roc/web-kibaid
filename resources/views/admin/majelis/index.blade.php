@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Manajemen Majelis</h1>
            <p class="text-slate-400 mt-1">Kelola anggota majelis dan status pelayanan dengan tampilan bersih.</p>
        </div>
        <a href="{{ route('admin.majelis.create') }}" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
            Tambah Majelis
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
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Nama</th>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Jabatan</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 text-slate-200">
                @foreach($majelis as $m)
                <tr class="hover:bg-slate-900/80">
                    <td class="py-4 px-6 whitespace-nowrap font-semibold">{{ $m->name }}</td>
                    <td class="py-4 px-6">{{ $m->role }}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $m->active ? 'bg-emerald-500/10 text-emerald-300' : 'bg-rose-500/10 text-rose-300' }}">
                            {{ $m->active ? 'Aktif' : 'Non-aktif' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="inline-flex items-center gap-3 justify-center">
                            <a href="{{ route('admin.majelis.edit', $m) }}" class="text-cyan-300 hover:text-cyan-100 font-semibold">Edit</a>
                            <form action="{{ route('admin.majelis.destroy', $m) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus majelis ini?');" class="inline">
                                @csrf
                                @method('DELETE')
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
