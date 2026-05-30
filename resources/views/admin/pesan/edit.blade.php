@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Edit Pesan</h1>
                <p class="text-slate-400 mt-1">Perbarui status atau detail pesan jemaat.</p>
            </div>
            <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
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

        <form action="{{ route('admin.pesan.update', $pesan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $pesan->name) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pesan->email) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $pesan->phone) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Status</label>
                    <select name="status" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                        <option value="new" {{ old('status', $pesan->status) == 'new' ? 'selected' : '' }}>New</option>
                        <option value="read" {{ old('status', $pesan->status) == 'read' ? 'selected' : '' }}>Read</option>
                        <option value="closed" {{ old('status', $pesan->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-200">Subjek</label>
                <input type="text" name="subject" value="{{ old('subject', $pesan->subject) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-200">Pesan</label>
                <textarea name="message" rows="6" class="mt-2 w-full rounded-[2rem] border border-slate-800 bg-slate-950 px-4 py-4 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>{{ old('message', $pesan->message) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Simpan Pesan</button>
                <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center justify-center rounded-full bg-slate-800 px-6 py-3 text-sm font-semibold text-slate-100 hover:bg-slate-700 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
