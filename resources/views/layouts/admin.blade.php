<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Kibaid Gereja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .page-transition {
            opacity: 0;
            transform: translateY(12px) scale(0.995);
            transition: opacity .55s cubic-bezier(0.25, 0.8, 0.25, 1), transform .55s cubic-bezier(0.25, 0.8, 0.25, 1);
            will-change: opacity, transform;
        }
        .page-transition.page-active {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .page-transition.page-exit {
            opacity: 0;
            transform: translateY(-12px) scale(0.995);
            transition: opacity .40s cubic-bezier(0.25, 0.8, 0.25, 1), transform .40s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
    </style>
    <noscript>
        <style>
            .page-transition { opacity: 1 !important; transform: none !important; }
        </style>
    </noscript>
</head>
<body class="bg-slate-950 text-slate-100 antialiased flex flex-col min-h-screen">

    <!-- Top Header -->
    <header class="bg-slate-950 border-b border-slate-800 h-16 flex items-center justify-between px-6 shrink-0 shadow-2xl shadow-slate-950/30 z-10 relative">
        <div class="flex items-center gap-3">
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg bg-slate-900 text-slate-100 hover:bg-slate-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 border border-cyan-500/20 shadow-lg shadow-cyan-500/10 overflow-hidden">
                <img src="{{ asset('images/kibaid-logo.png') }}" alt="Logo KIBAID" class="h-10 w-10 object-contain">
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight text-white">Admin Dashboard</h1>
                <p class="text-xs text-slate-400">KIBAID Jemaat Wawondula</p>
            </div>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>
    </header>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-slate-950 p-6 shrink-0 hidden md:block border-r border-slate-800 fixed md:relative top-16 md:top-0 left-0 h-full z-20">
            <div class="bg-slate-900/95 rounded-[2rem] shadow-2xl shadow-slate-950/40 p-4 h-full border border-slate-800 flex flex-col gap-2">
                <div class="p-4 mb-4 bg-slate-950/80 rounded-[1.75rem] border border-cyan-500/15 shadow-inner shadow-cyan-500/10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 border border-cyan-500/20 shadow-lg shadow-cyan-500/10 overflow-hidden">
                            <img src="{{ asset('images/kibaid-logo.png') }}" alt="Logo KIBAID" class="h-8 w-8 object-contain">
                        </div>
                        <div>
                            <h3 class="font-semibold text-white">KIBAID Admin</h3>
                            <p class="text-xs text-cyan-200">Dashboard</p>
                        </div>
                    </div>
                </div>

                @php
                    $navItems = [
                        ['name' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />'],
                        ['name' => 'Kelola Berita', 'route' => 'admin.berita.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15M9 11l3 3m0 0l3-3m-3 3V8" />'],
                        ['name' => 'Kelola Jadwal', 'route' => 'admin.jadwal.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />'],
                        ['name' => 'Kelola Galeri', 'route' => 'admin.galeri.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />'],
                        ['name' => 'Kelola Majelis', 'route' => 'admin.majelis.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />'],
                        ['name' => 'Pesan Masuk', 'route' => 'admin.pesan.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route']);
                    @endphp
                    <a href="{{ route($item['route']) }}" data-transition-link="true" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ $isActive ? 'bg-gradient-to-r from-cyan-500 to-blue-600 text-white shadow-lg shadow-cyan-500/20' : 'text-slate-300 hover:bg-slate-900 hover:text-white hover:shadow-md' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            {!! $item['icon'] !!}
                        </svg>
                        {{ $item['name'] }}
                    </a>
                @endforeach
            </div>
        </aside>

        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden" onclick="closeMobileMenu()"></div>

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-y-auto md:ml-0 page-transition">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const isOpen = !sidebar.classList.contains('hidden');

            if (isOpen) {
                closeMobileMenu();
            } else {
                sidebar.classList.remove('hidden');
                overlay.classList.remove('hidden');
            }
        }

        function closeMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.add('hidden');
            overlay.classList.add('hidden');
        }

        document.getElementById('mobile-menu-button').addEventListener('click', toggleMobileMenu);

        document.addEventListener('DOMContentLoaded', function () {
            const content = document.querySelector('main');
            if (!content) return;

            content.classList.add('page-transition');
            requestAnimationFrame(() => content.classList.add('page-active'));

            document.querySelectorAll('a[data-transition-link="true"]').forEach(link => {
                link.addEventListener('click', function (event) {
                    const href = this.getAttribute('href');
                    const target = this.getAttribute('target');

                    if (!href || href.startsWith('#') || target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey) {
                        return;
                    }

                    event.preventDefault();
                    content.classList.remove('page-active');
                    content.classList.add('page-exit');

                    setTimeout(() => {
                        window.location.href = href;
                    }, 400);
                });
            });
        });
    </script>

    <!-- Gallery Picker Modal -->
    <div id="gallery-picker-modal" class="fixed inset-0 z-50 hidden items-center justify-center">
        <div class="absolute inset-0 bg-black/50" onclick="closeGalleryPicker()"></div>
        <div class="relative max-w-4xl w-full mx-4 rounded-2xl overflow-hidden bg-slate-950 border border-slate-800 shadow-2xl">
            <div class="flex items-center justify-between p-4 border-b border-slate-800">
                <h3 class="text-lg font-semibold text-white">Pilih Gambar dari Galeri</h3>
                <button onclick="closeGalleryPicker()" class="text-slate-300 hover:text-white">Tutup</button>
            </div>
            <div class="p-4 h-96 overflow-auto">
                <div id="gallery-picker-grid" class="grid grid-cols-3 gap-3"></div>
            </div>
            <div class="flex items-center justify-end p-3 border-t border-slate-800 bg-slate-900">
                <button onclick="closeGalleryPicker()" class="rounded-full bg-slate-800 px-4 py-2 text-sm text-slate-100">Batal</button>
            </div>
        </div>
    </div>

    <script>
        let galleryPickerTarget = null;

        function openGalleryPicker(targetInputId) {
            galleryPickerTarget = document.getElementById(targetInputId);
            const modal = document.getElementById('gallery-picker-modal');
            const grid = document.getElementById('gallery-picker-grid');
            grid.innerHTML = '<div class="col-span-3 text-center text-slate-400">Memuat...</div>';
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            fetch('/admin/api/galeri')
                .then(res => res.json())
                .then(data => {
                    grid.innerHTML = '';
                    if (!data || data.length === 0) {
                        grid.innerHTML = '<div class="col-span-3 text-center text-slate-400">Tidak ada gambar.</div>';
                        return;
                    }

                    data.forEach(item => {
                        const url = (item.media_path && (item.media_path.startsWith('http') || item.media_path.startsWith('/'))) ? (item.media_path.startsWith('/') ? item.media_path : item.media_path) : ('/storage/' + item.media_path);
                        const card = document.createElement('button');
                        card.type = 'button';
                        card.className = 'group relative overflow-hidden rounded-xl border border-slate-800 bg-slate-900 p-0';
                        card.innerHTML = `
                            <img src="${url}" alt="${item.title}" class="h-32 w-full object-cover group-hover:scale-105 transition-transform" />
                            <div class="p-2 text-xs text-slate-300">${item.title || '—'}</div>
                        `;
                        card.addEventListener('click', function () {
                            if (!galleryPickerTarget) return;
                            galleryPickerTarget.value = item.media_path;
                            // trigger input event
                            galleryPickerTarget.dispatchEvent(new Event('input', { bubbles: true }));
                            // update preview if exists (inputId => preview id: inputId + '-preview')
                            try {
                                const preview = document.getElementById(galleryPickerTarget.id + '-preview');
                                if (preview) {
                                    const previewUrl = (item.media_path && (item.media_path.startsWith('http') || item.media_path.startsWith('/'))) ? (item.media_path.startsWith('/') ? item.media_path : item.media_path) : ('/storage/' + item.media_path);
                                    preview.src = previewUrl;
                                    preview.classList.remove('hidden');
                                }
                            } catch (e) { /* ignore */ }
                            closeGalleryPicker();
                        });
                        grid.appendChild(card);
                    });
                })
                .catch(err => {
                    grid.innerHTML = '<div class="col-span-3 text-center text-rose-400">Gagal memuat galeri.</div>';
                    console.error(err);
                });
        }

        function closeGalleryPicker() {
            const modal = document.getElementById('gallery-picker-modal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            galleryPickerTarget = null;
        }
        // show preview when a file input changes
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[type=file]').forEach(input => {
                input.addEventListener('change', function (e) {
                    const file = this.files && this.files[0];
                    const previewId = this.id ? (this.id.replace(/-file$/, '-preview')) : null;
                    if (!file || !previewId) return;
                    const preview = document.getElementById(previewId);
                    if (!preview) return;
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        preview.src = ev.target.result;
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                });
            });
        });
    </script>

</body>
</html>
