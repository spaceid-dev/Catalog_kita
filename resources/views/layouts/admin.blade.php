<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @php
        $adminFavicon = \App\Models\SiteSetting::assetUrl(\App\Models\SiteSetting::allCached()['site_logo'] ?? null, 'images/bright-pantura-logo.png');
    @endphp
    <title>@yield('title', 'Admin Dashboard') — {{ \App\Models\SiteSetting::allCached()['site_nama'] ?? 'Bright Pantura' }}</title>
    <link rel="icon" type="image/png" href="{{ $adminFavicon }}" />
    <link rel="apple-touch-icon" href="{{ $adminFavicon }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F6F5F0] font-sans text-[#1C1D22] antialiased selection:bg-[#1C1D22] selection:text-amber-300">
    @php
        $siteSettings = \App\Models\SiteSetting::allCached();
        $siteNama = $siteSettings['site_nama'] ?? 'Bright Pantura';
        $siteLogoUrl = \App\Models\SiteSetting::assetUrl($siteSettings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
        $navItems = [
            ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Ringkasan', 'icon' => 'home'],
            ['route' => 'admin.services.index', 'pattern' => 'admin.services.*', 'label' => 'Pelayanan', 'icon' => 'layers'],
            ['route' => 'admin.catalogs.index', 'pattern' => 'admin.catalogs.*', 'label' => 'Catalog', 'icon' => 'box'],
            ['route' => 'admin.galleries.index', 'pattern' => 'admin.galleries.*', 'label' => 'Galeri', 'icon' => 'image'],
            ['route' => 'admin.partners.index', 'pattern' => 'admin.partners.*', 'label' => 'Mitra', 'icon' => 'users'],
            ['route' => 'admin.consultations.index', 'pattern' => 'admin.consultations.*', 'label' => 'Inbox Brief', 'icon' => 'inbox'],
            ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'label' => 'Pengaturan', 'icon' => 'settings'],
        ];
    @endphp

    <div class="mx-auto flex min-h-screen max-w-[1440px] gap-4 p-3 sm:gap-6 sm:p-6 lg:h-screen lg:overflow-hidden">
        {{-- Desktop Collapsible Sidebar (Independent Scroll) --}}
        <aside id="desktop-sidebar"
            class="hidden w-16 shrink-0 flex-col justify-between py-1 transition-[width] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] lg:flex lg:h-full lg:overflow-y-auto">
            <div class="flex flex-col gap-5">
                {{-- Brand + Collapse Toggle --}}
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('admin.dashboard') }}" title="{{ $siteNama }}"
                        class="sidebar-brand flex items-center gap-2.5 overflow-hidden">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-stone-200/80 bg-white p-1.5 shadow-sm">
                            <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-full w-full object-contain" />
                        </div>
                        <div class="sidebar-label hidden whitespace-nowrap">
                            <span class="block text-sm font-extrabold tracking-tight text-[#1C1D22]">{{ $siteNama }}</span>
                            <span class="block font-mono text-[10px] text-stone-400">ADMIN PANEL</span>
                        </div>
                    </a>
                </div>

                {{-- Main Nav Group --}}
                <nav class="sidebar-group flex flex-col gap-1.5 rounded-3xl border border-stone-200/70 bg-white p-1.5 shadow-[0_4px_20px_rgba(28,29,34,0.04)]">
                    @foreach (array_slice($navItems, 0, 5) as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                            class="sidebar-link flex h-10 items-center gap-3 rounded-full px-2.5 transition-colors {{ $active ? 'bg-[#1C1D22] text-amber-400 shadow-sm' : 'text-stone-500 hover:bg-[#F6F5F0] hover:text-[#1C1D22]' }}">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                @include('admin.partials._nav-icon', ['icon' => $item['icon']])
                            </span>
                            <span class="sidebar-label hidden whitespace-nowrap text-xs font-semibold {{ $active ? 'text-white' : '' }}">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </nav>

                {{-- Secondary Nav Group --}}
                <nav class="sidebar-group flex flex-col gap-1.5 rounded-3xl border border-stone-200/70 bg-white p-1.5 shadow-[0_4px_20px_rgba(28,29,34,0.04)]">
                    @foreach (array_slice($navItems, 5) as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                            class="sidebar-link flex h-10 items-center gap-3 rounded-full px-2.5 transition-colors {{ $active ? 'bg-[#1C1D22] text-amber-400 shadow-sm' : 'text-stone-500 hover:bg-[#F6F5F0] hover:text-[#1C1D22]' }}">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                @include('admin.partials._nav-icon', ['icon' => $item['icon']])
                            </span>
                            <span class="sidebar-label hidden whitespace-nowrap text-xs font-semibold {{ $active ? 'text-white' : '' }}">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Bottom User & Logout Pill --}}
            <div class="sidebar-group flex flex-col gap-1.5 rounded-3xl border border-stone-200/70 bg-white p-1.5 shadow-[0_4px_20px_rgba(28,29,34,0.04)]">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="sidebar-link flex h-10 w-full items-center gap-3 rounded-full px-2.5 text-stone-500 transition-colors hover:bg-rose-50 hover:text-rose-600">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </span>
                        <span class="sidebar-label hidden whitespace-nowrap text-xs font-semibold">Keluar</span>
                    </button>
                </form>

                <div title="{{ auth()->user()->name ?? 'Admin' }}"
                    class="sidebar-link flex h-10 items-center gap-2.5 rounded-full px-1">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-400 font-mono text-[11px] font-bold text-[#1C1D22]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AK', 0, 2)) }}
                    </div>
                    <div class="sidebar-label hidden min-w-0">
                        <p class="truncate text-xs font-bold text-[#1C1D22]">{{ auth()->user()->name ?? 'Admin' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Mobile Sidebar Drawer --}}
        <div id="admin-mobile-drawer" class="fixed inset-0 z-50 hidden bg-black/30 backdrop-blur-xs lg:hidden" onclick="if(event.target===this) this.classList.add('hidden')">
            <div class="flex h-full w-64 flex-col justify-between bg-white p-5 shadow-2xl">
                <div>
                    <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-7 w-auto object-contain" />
                        <button type="button" onclick="document.getElementById('admin-mobile-drawer').classList.add('hidden')" class="flex h-8 w-8 items-center justify-center rounded-full text-stone-400 hover:bg-stone-100 hover:text-stone-700">✕</button>
                    </div>
                    <nav class="mt-4 space-y-1 text-xs font-semibold">
                        @foreach ($navItems as $item)
                            @php $active = request()->routeIs($item['pattern']); @endphp
                            <a href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 {{ $active ? 'bg-[#1C1D22] text-white' : 'text-stone-600 hover:bg-[#F6F5F0]' }}">
                                @include('admin.partials._nav-icon', ['icon' => $item['icon']])
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="border-t border-stone-100 pt-4">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-rose-50 px-3.5 py-2.5 text-left text-xs font-semibold text-rose-600">Keluar</button>
                </form>
            </div>
        </div>

        {{-- Main Content Area (Independent Scroll) --}}
        <div class="flex min-w-0 flex-1 flex-col lg:h-full lg:overflow-y-auto lg:pr-1">
            {{-- Clean Topbar (No Quick Pill Tabs) --}}
            <header class="mb-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    {{-- Mobile Drawer Trigger --}}
                    <button type="button" onclick="document.getElementById('admin-mobile-drawer').classList.remove('hidden')"
                        aria-label="Buka menu"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-stone-200/80 bg-white text-stone-700 shadow-2xs lg:hidden">
                        ☰
                    </button>

                    {{-- Desktop Sidebar Expand/Collapse Trigger --}}
                    <button type="button" id="sidebar-toggle-btn" title="Tampilkan / Sembunyikan Nama Menu"
                        class="hidden h-10 w-10 items-center justify-center rounded-full border border-stone-200/80 bg-white text-stone-600 shadow-2xs transition hover:bg-[#1C1D22] hover:text-white lg:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h10.5" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 rounded-full border border-stone-200/70 bg-white px-4 py-2 shadow-2xs">
                        <span class="text-xs font-bold text-[#1C1D22]">@yield('heading', 'Dashboard')</span>
                        <span class="hidden text-stone-300 sm:inline">/</span>
                        <span class="hidden text-xs text-stone-500 sm:inline">@yield('subheading', 'KalaRuang.live')</span>
                    </div>
                </div>

                {{-- Right Action --}}
                <a href="{{ route('landing') }}" target="_blank"
                    class="inline-flex items-center gap-2 rounded-full bg-[#1C1D22] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-stone-800">
                    <span>Live Preview</span>
                    <span class="text-amber-400">↗</span>
                </a>
            </header>

            <main class="flex-1">
                @if (session('sukses'))
                    <div class="mb-5 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-xs font-semibold text-emerald-800">
                        <span>✓ {{ session('sukses') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                        <p class="font-bold">Terjadi kesalahan input:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('desktop-sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const labels = document.querySelectorAll('#desktop-sidebar .sidebar-label');
            const links = document.querySelectorAll('#desktop-sidebar .sidebar-link');

            function applySidebarState(expanded) {
                if (!sidebar) return;
                sidebar.classList.toggle('w-52', expanded);
                sidebar.classList.toggle('w-16', !expanded);

                labels.forEach((el) => el.classList.toggle('hidden', !expanded));
                links.forEach((el) => {
                    el.classList.toggle('justify-center', !expanded);
                    el.classList.toggle('px-3', expanded);
                    el.classList.toggle('px-2.5', !expanded);
                });
            }

            const saved = localStorage.getItem('kr_admin_sidebar_expanded') === 'true';
            applySidebarState(saved);

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const isExpanded = sidebar.classList.contains('w-52');
                    const next = !isExpanded;
                    applySidebarState(next);
                    localStorage.setItem('kr_admin_sidebar_expanded', String(next));
                });
            }
        })();
    </script>
</body>

</html>
