@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="rounded-[2rem] border border-slate-800 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Tambah Majelis</h1>
                <p class="text-slate-400 mt-1">Tambahkan anggota majelis dengan data lengkap.</p>
            </div>
            <a href="{{ route('admin.majelis.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-5 py-3 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-700 transition">Kembali</a>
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

        <form action="{{ route('admin.majelis.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Jabatan</label>
                    <input type="text" name="role" value="{{ old('role') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Foto (Choose File)</label>
                    <div class="mt-2 flex flex-col gap-3">
                        <div class="flex items-center gap-4">
                            <input id="majelis-photo-file" type="file" name="photo_file" accept="image/*" class="text-sm text-slate-300" required />
<img id="majelis-photo-preview" src="" alt="Preview" class="hidden h-20 w-20 rounded-md object-cover border border-slate-800" />
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-200">Kontak</label>
                    <input type="text" name="contact" value="{{ old('contact') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" placeholder="Opsional">
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-200">Bio</label>
                <textarea name="bio" rows="4" class="mt-2 w-full rounded-[2rem] border border-slate-800 bg-slate-950 px-4 py-4 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">{{ old('bio') }}</textarea>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-200">Urutan</label>
                    <input type="number" name="order" value="{{ old('order') }}" class="mt-2 w-full rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                </div>
                <div class="flex items-end gap-3">
                    <label class="inline-flex items-center gap-2 rounded-3xl border border-slate-800 bg-slate-950 px-4 py-3 text-slate-100">
                        <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-cyan-500 focus:ring-cyan-500" {{ old('active') ? 'checked' : '' }}>
                        <span class="text-sm">Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400 transition">Simpan Majelis</button>
                <a href="{{ route('admin.majelis.index') }}" class="inline-flex items-center justify-center rounded-full bg-slate-800 px-6 py-3 text-sm font-semibold text-slate-100 hover:bg-slate-700 transition">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('majelis-photo-file').addEventListener('change', function(e) {
    const preview = document.getElementById('majelis-photo-preview');
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.src = event.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
