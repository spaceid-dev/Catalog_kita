@php
    $siteSettings = \App\Models\SiteSetting::allCached();
    $siteNama = $siteSettings['site_nama'] ?? 'Bright Pantura';
    $siteLogoUrl = \App\Models\SiteSetting::assetUrl($siteSettings['site_logo'] ?? null, 'images/bright-pantura-logo.png');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk Admin — {{ $siteNama }}</title>
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}" />
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#F6F5F0] p-4 font-sans text-[#1C1D22] antialiased">
    <div class="w-full max-w-md rounded-3xl border border-stone-200/80 bg-white p-8 shadow-[0_12px_40px_rgba(28,29,34,0.06)]">
        <div class="flex items-center justify-between gap-3">
            <img src="{{ $siteLogoUrl }}" alt="{{ $siteNama }}" class="h-10 w-auto object-contain" />
            <span class="rounded-full bg-[#F6F5F0] px-3 py-1 font-mono text-[10px] font-semibold text-stone-500">ADMIN PANEL</span>
        </div>

        <p class="mt-5 text-sm text-stone-500">Masuk untuk mengelola Layanan, Catalog, Galeri, Mitra, dan Inbox Konsultasi.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" autocomplete="off" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700">Username / Email</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan username atau email" autocomplete="username" required autofocus
                    class="mt-1.5 w-full rounded-2xl border-stone-200 bg-[#F8F7F4] px-4 py-3 text-sm focus:border-[#1C1D22] focus:bg-white focus:ring-[#1C1D22]/10" />
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                    class="mt-1.5 w-full rounded-2xl border-stone-200 bg-[#F8F7F4] px-4 py-3 text-sm focus:border-[#1C1D22] focus:bg-white focus:ring-[#1C1D22]/10" />
            </div>

            <label class="flex items-center gap-2 text-xs text-stone-600">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-[#1C1D22] focus:ring-[#1C1D22]" />
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit"
                class="w-full rounded-full bg-[#1C1D22] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-800">
                Masuk ke Dashboard →
            </button>
        </form>

        <div class="mt-6 border-t border-stone-100 pt-4 text-center">
            <a href="{{ route('landing') }}" class="text-xs font-medium text-stone-500 hover:text-[#1C1D22]">← Kembali ke Landing Page</a>
        </div>
    </div>
</body>

</html>
