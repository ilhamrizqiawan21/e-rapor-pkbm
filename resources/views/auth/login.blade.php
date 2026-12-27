@extends('layouts.guest')

@section('cover-title-font', 'font-[family-name:Geist,Inter,system-ui,sans-serif] font-semibold tracking-tight')

@push('guest-head')
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@600&display=swap" rel="stylesheet">
@endpush

@section('content')
    <section>
        <div class="mb-10">
            <h2 class="dashboard-title @yield('cover-title-font')">Masuk<span class="sr-only"> ke aplikasi</span></h2>
            <p class="mt-3 text-muted">Gunakan akun yang terdaftar di PKBM.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-7" x-data="{ isSubmitting: false }" @submit="isSubmitting = true" :aria-busy="isSubmitting.toString()">
            @csrf

            <x-input
                name="login"
                label="Username atau email"
                class="min-h-[52px]"
                :value="old('login')"
                :error="$errors->first('login')"
                autocomplete="username"
                required
                autofocus
            />

            <x-input
                name="password"
                type="password"
                label="Kata sandi"
                class="min-h-[52px]"
                :error="$errors->first('password')"
                autocomplete="current-password"
                required
            />

            <div class="flex flex-wrap items-start justify-between gap-3">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                    Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-accent-700 hover:text-brand-950">Lupa password?</a>
            </div>

            <button type="submit" :disabled="isSubmitting" class="inline-flex w-full items-center justify-center rounded-lg min-h-[52px] bg-accent-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-800 focus:outline-hidden focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-70">
                <span x-show="!isSubmitting">Masuk</span>
                <span x-cloak x-show="isSubmitting" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
                    Memproses…
                </span>
            </button>
        </form>
    </section>
@endsection
