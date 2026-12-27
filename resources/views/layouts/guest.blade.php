<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? (($brandingInstitution?->name ?: 'PKBM').' · E-Rapor') }}</title>
    <link rel="icon" href="{{ $brandingLogoUrl ?: asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ $brandingLogoUrl ?: asset('favicon.svg') }}">
    @include('layouts.partials.font-head')
    @stack('guest-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $flashToasts = collect([
        ['key' => 'success', 'type' => 'success', 'title' => 'Berhasil'],
        ['key' => 'status', 'type' => 'success', 'title' => 'Berhasil'],
        ['key' => 'error', 'type' => 'danger', 'title' => 'Gagal'],
        ['key' => 'warning', 'type' => 'warning', 'title' => 'Perhatian'],
        ['key' => 'info', 'type' => 'info', 'title' => 'Informasi'],
    ])->map(function (array $flash): ?array {
        $message = session()->pull($flash['key']);

        return filled($message) ? ['type' => $flash['type'], 'title' => $flash['title'], 'message' => $message] : null;
    })->filter()->values()->all();
@endphp
<body class="bg-paper font-sans text-ink antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[42.36%_1fr]">
        <header class="book-cover">
            <div class="wordmark lg:hidden @yield('cover-title-font')">E-Rapor <small>PKBM</small></div>
            <div class="flex items-center gap-3 border-t-4 border-double border-accent-200 pt-5 font-serif text-2xl lg:border-0 lg:pt-0 lg:font-sans lg:text-sm lg:font-semibold lg:tracking-widest lg:uppercase">
                @if ($brandingLogoUrl)
                    <x-brand-mark :institution="$brandingInstitution" :logo-url="$brandingLogoUrl" size="md" />
                @else
                    <x-nav-icon name="buku-induk" class="hidden text-accent-200 lg:block" />
                @endif
                <span class="wrap-anywhere">{{ $brandingInstitution?->name ?: 'PKBM' }}</span>
            </div>
            <div class="hidden border-y-[7px] border-double border-accent-200 py-10 font-serif lg:block">
                <h1 class="text-[7.2vw] leading-none @yield('cover-title-font', 'font-bold')">E-Rapor</h1>
                <p class="mt-6 text-[2.2vw] text-accent-200">Pendidikan Kesetaraan</p>
            </div>
            <p class="hidden lg:block">Paket A　 /　 Paket B　 /　 Paket C</p>
        </header>
        <div class="mx-auto w-full max-w-[456px] self-center px-6 py-12">
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert" tabindex="-1">
                    <p class="font-semibold">Periksa kembali data yang diisi.</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>
    </main>
    <x-toast :messages="$flashToasts" />
</body>
</html>
