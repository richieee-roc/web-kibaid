<header class="fixed inset-x-0 top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur-lg shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white shadow-sm overflow-hidden">
                <img src="{{ asset('images/kibaid-logo.png') }}" alt="Logo KIBAID" class="h-full w-full object-contain">
            </div>
            <div>
                <p class="text-base font-semibold text-slate-900">KIBAID</p>
                <p class="text-xs text-slate-500">Jemaat Wawondula</p>
            </div>
        </a>

        @if(request()->is('admin*'))
            <nav class="hidden items-center gap-6 md:flex text-sm font-medium text-slate-700">
                <a href="{{ route('admin.dashboard') }}" class="transition hover:text-blue-600">Dashboard</a>
                <a href="{{ route('admin.berita.index') }}" class="transition hover:text-blue-600">Berita</a>
                <a href="{{ route('admin.jadwal.index') }}" class="transition hover:text-blue-600">Jadwal</a>
                <a href="{{ route('admin.galeri.index') }}" class="transition hover:text-blue-600">Galeri</a>
                <a href="{{ route('admin.majelis.index') }}" class="transition hover:text-blue-600">Majelis</a>
            </nav>
        @else
            <nav class="hidden items-center gap-6 md:flex text-sm font-medium text-slate-700">
                <a href="#beranda" class="transition hover:text-blue-600">Beranda</a>
                <a href="#tentang" class="transition hover:text-blue-600">Tentang Kami</a>
                <a href="#berita" class="transition hover:text-blue-600">Berita</a>
                <a href="#jadwal" class="transition hover:text-blue-600">Jadwal</a>
                <a href="#galeri" class="transition hover:text-blue-600">Galeri</a>
                <a href="#majelis" class="transition hover:text-blue-600">Majelis</a>
                <a href="#kontak" class="transition hover:text-blue-600">Kontak</a>
            </nav>
        @endif

        <div class="flex items-center gap-2">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-red-600 shadow-sm transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Admin</a>
            @endauth
        </div>
    </div>
</header>
