@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Edit Jadwal</h1>
                <p class="text-slate-400 mt-1">Perbarui detail acara dengan cepat.</p>
            </div>
            <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
        </div>

        @if($errors->any())
        <div class="mb-6 rounded-3xl border border-rose-500/20 bg-rose-500/10 p-4 text-rose-100">
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Judul Kegiatan</label>
                    <input type="text" name="title" value="{{ old('title', $jadwal->title) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $jadwal->location) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', $jadwal->date?->format('Y-m-d')) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time', $jadwal->start_time ? substr($jadwal->start_time, 0, 5) : '') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Selesai</label>
                    <input type="time" name="end_time" value="{{ old('end_time', $jadwal->end_time ? substr($jadwal->end_time, 0, 5) : '') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-200">Deskripsi</label>
                <textarea name="description" rows="5" class="mt-2 w-full rounded-[2rem] border border-slate-800 bg-slate-950 px-4 py-4 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">{{ old('description', $jadwal->description) }}</textarea>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Status</label>
                    <select name="status" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                        <option value="pending" {{ old('status', $jadwal->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status', $jadwal->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ old('status', $jadwal->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Perbarui Jadwal</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
