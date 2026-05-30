@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Manajemen Berita</h1>
            <p class="text-slate-400 mt-1">Kelola semua konten berita dan pengumuman dengan tampilan yang rapi.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
            Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-200 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('success'))
        <div class="rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-200 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-[2rem] border border-slate-800 bg-slate-900/90 shadow-2xl shadow-slate-950/40">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-950 text-slate-300">
                <tr>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Judul</th>
                    <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Tanggal</th>
                    <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 text-slate-200">
                @foreach($beritas as $berita)
                <tr class="hover:bg-slate-900/80">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="font-semibold">{{ $berita->title }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $berita->status == 'published' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-amber-500/10 text-amber-300' }}">
                            {{ ucfirst($berita->status) }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-center text-slate-400">
                        {{ $berita->published_at ? $berita->published_at->format('d M Y') : '-' }}
                    </td>
                    <td class="py-4 px-6 text-center">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.berita.edit', $berita) }}" class="text-cyan-300 hover:text-cyan-100 font-semibold">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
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

    <div class="flex justify-end">
        <div class="rounded-full bg-slate-900/80 px-4 py-2 text-slate-400 shadow-inner shadow-slate-950/40">
            {{ $beritas->links() }}
        </div>
    </div>
</div>
@endsection
