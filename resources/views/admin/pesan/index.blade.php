@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-white">Pesan Masuk</h1>
        <p class="text-slate-400 mt-1">Lihat semua pesan jemaat dengan status yang jelas dan tombol buka cepat.</p>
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
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Pengirim</th>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Subjek</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 text-slate-200">
                @foreach($pesans as $pesan)
                <tr class="hover:bg-slate-900/80">
                    <td class="py-4 px-6">
                        <div class="font-semibold">{{ $pesan->name }}</div>
                        <div class="text-xs text-slate-500">{{ $pesan->email }}</div>
                    </td>
                    <td class="py-4 px-6">{{ $pesan->subject }}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $pesan->read_at ? 'bg-slate-700 text-slate-300' : 'bg-cyan-500/10 text-cyan-300' }}">
                            {{ $pesan->read_at ? 'Dibaca' : 'Baru' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="inline-flex items-center gap-3 justify-center">
                            <a href="{{ route('admin.pesan.show', $pesan) }}" class="inline-flex items-center rounded-full bg-cyan-500/15 px-4 py-2 text-sm font-semibold text-cyan-200 hover:bg-cyan-500/25 transition">Buka</a>
                            <form action="{{ route('admin.pesan.destroy', $pesan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-full bg-red-500/15 px-4 py-2 text-sm font-semibold text-red-300 hover:bg-red-500/25 transition">Hapus</button>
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
