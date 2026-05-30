@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Edit Berita</h1>
                <p class="text-slate-400 mt-1">Perbarui data berita dan simpan perubahan.</p>
            </div>
            <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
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

        <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $berita->title) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Status</label>
                    <select name="status" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                        <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Ringkasan</label>
                    <textarea name="excerpt" rows="3" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">{{ old('excerpt', $berita->excerpt) }}</textarea>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Tanggal Publikasi</label>
                    <input type="date" name="published_at" value="{{ old('published_at', optional($berita->published_at)->format('Y-m-d')) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Gambar (URL/path atau upload)</label>
                    <div class="mt-2 flex flex-col gap-3">
                        <div class="flex gap-3">
                            <input id="berita-image-input" type="text" name="image" value="{{ old('image', $berita->image) }}" class="flex-1 rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" placeholder="Contoh: images/berita.jpg">
                        </div>
                        <div class="flex items-center gap-4">
                            <input id="berita-image-file" type="file" name="image_file" accept="image/*" class="text-sm text-slate-300" />
                            <img id="berita-image-preview" src="{{ $berita->image ? (str_starts_with($berita->image, '/') ? $berita->image : (str_starts_with($berita->image, 'http') ? $berita->image : '/storage/' . $berita->image)) : '' }}" alt="Preview" class="{{ $berita->image ? '' : 'hidden' }} h-20 w-32 rounded-md object-cover border border-slate-800" />
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">ID Author</label>
                    <input type="number" name="author_id" value="{{ old('author_id', $berita->author_id) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" placeholder="Opsional">
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-200">Konten</label>
                <textarea name="content" rows="8" class="mt-2 w-full rounded-[2rem] border border-slate-800 bg-slate-950 px-4 py-4 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>{{ old('content', $berita->content) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Perbarui Berita</button>
                <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center justify-center rounded-full bg-slate-800 px-6 py-3 text-sm font-semibold text-slate-100 hover:bg-slate-700 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
