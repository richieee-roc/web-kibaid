@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Edit Galeri</h1>
                <p class="text-slate-400 mt-1">Perbarui informasi foto atau video galeri.</p>
            </div>
            <a href="{{ route('admin.galeri.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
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

        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $galeri->title) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Jenis Media</label>
                    <select name="media_type" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                        <option value="image" {{ old('media_type', $galeri->media_type) == 'image' ? 'selected' : '' }}>Image</option>
                        <option value="video" {{ old('media_type', $galeri->media_type) == 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div></div>
                <div class="flex items-end gap-3">
                    <label class="inline-flex items-center gap-2 rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100">
                        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-cyan-500 focus:ring-cyan-500" {{ old('is_featured', $galeri->is_featured) ? 'checked' : '' }}>
                        <span class="text-sm">Feature</span>
                    </label>
                </div>
            </div>


            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Upload Media (gambar/video)</label>
                    <div class="mt-2 flex flex-col gap-3">
                        <div class="flex items-center gap-4">
                            <input id="galeri-media-file" type="file" name="media_file" accept="image/*,video/*" class="text-sm text-slate-300" />
                            <img id="galeri-media-preview" src="{{ str_starts_with($galeri->media_path, 'http') ? $galeri->media_path : (str_starts_with($galeri->media_path, '/') ? $galeri->media_path : '/storage/' . $galeri->media_path) }}" alt="Preview" class="h-20 w-32 rounded-md object-cover border border-slate-800" />
                        </div>
                        <p class="text-xs text-slate-400">Jika upload file baru, Path Media akan otomatis terganti.</p>
                    </div>
                </div>
                <div></div>
            </div>

            <script>
                document.getElementById('galeri-media-file').addEventListener('change', function(e) {
                    const input = document.getElementById('galeri-media-input');
                    const file = e.target.files[0];
                    if (!file) return;

                    input.value = '';

                    const preview = document.getElementById('galeri-media-preview');
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        preview.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            </script>

            <div>
                <label class="text-sm font-semibold text-slate-200">Caption</label>
                <textarea name="caption" rows="4" class="mt-2 w-full rounded-[2rem] border border-slate-800 bg-slate-950 px-4 py-4 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">{{ old('caption', $galeri->caption) }}</textarea>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Tanggal Publikasi</label>
                    <input type="date" name="published_at" value="{{ old('published_at', optional($galeri->published_at)->format('Y-m-d')) }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Perbarui Galeri</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
