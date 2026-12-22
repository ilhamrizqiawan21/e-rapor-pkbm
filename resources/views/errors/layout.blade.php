<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · E-Rapor PKBM</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-6 text-slate-900 antialiased">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <h1 class="text-xl font-semibold text-slate-950">@yield('title')</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">@yield('message')</p>
        @hasSection('back')
            <a href="@yield('back')" class="mr-2 mt-6 inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-500">Kembali</a>
        @endif
        <a href="{{ url('/') }}" class="mt-6 inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-900 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-950 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">Kembali ke dashboard</a>
    </main>
</body>
</html>
