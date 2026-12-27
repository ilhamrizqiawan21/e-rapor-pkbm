@php
    $nextStep = collect($setupSteps)->first(fn (array $step): bool => ! $step['done']);
    $remaining = fn ($class): int => max(0, $class->expected_grade_count - $class->filled_grade_count);
    $classes = $progressByClass->sortByDesc($remaining);
    $pending = $classes->filter($remaining)->count();
@endphp

<div class="space-y-8">
    <header class="dashboard-heading">
        <div>
            <h1 class="dashboard-title">Tindak lanjut kelas</h1>
            @if ($classes->isNotEmpty())
                <p>{{ $pending ? "$pending kelas masih perlu melengkapi nilai." : 'Tidak ada nilai tertunda dari penugasan aktif.' }}</p>
            @endif
        </div>
        @if (! $nextStep)
            <div class="hidden md:block">
                <x-button href="{{ route('admin.grade-entry.index') }}" size="lg">Buka input nilai</x-button>
            </div>
        @endif
    </header>

    @if ($nextStep)
        <section class="flex flex-wrap items-center justify-between gap-4 border-y border-rule py-4" role="status">
            <div>
                <h2 class="font-semibold">Langkah berikutnya: {{ $nextStep['label'] }}</h2>
                <p class="mt-1 text-sm text-muted">{{ $nextStep['detail'] }}</p>
            </div>
            <x-button href="{{ route($nextStep['route']) }}">{{ $nextStep['action'] }}</x-button>
        </section>
    @endif

    @if ($classes->isNotEmpty())
        <table class="register">
            <caption class="sr-only">Progres nilai per kelas</caption>
            <thead>
                <tr>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="hidden md:table-cell">Peserta didik</th>
                    <th scope="col">Nilai terisi</th>
                    <th scope="col" class="hidden md:table-cell">Progres</th>
                    <th scope="col">Belum diisi</th>
                    <th scope="col"><span class="sr-only md:not-sr-only">Rapor</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classes as $class)
                    <tr>
                        <td class="max-w-44 font-semibold wrap-anywhere">{{ $class->name }}</td>
                        <td class="hidden md:table-cell">{{ $class->student_count }}</td>
                        <td>
                            {{ $class->filled_grade_count }} / {{ $class->expected_grade_count }}
                            <div class="mt-2 md:hidden"><progress value="{{ $class->progress_percent }}" max="100" aria-label="Progres {{ $class->name }}"></progress></div>
                        </td>
                        <td class="hidden md:table-cell">
                            <div class="flex items-center gap-3">
                                <progress value="{{ $class->progress_percent }}" max="100" aria-label="Progres {{ $class->name }}"></progress>
                                <span class="text-sm text-muted">{{ $class->progress_percent }}%</span>
                            </div>
                        </td>
                        <td class="font-semibold {{ $remaining($class) ? 'text-amber-800' : 'text-accent-700' }}">
                            {{ $class->expected_grade_count ? ($remaining($class) ?: 'Lengkap') : '—' }}
                        </td>
                        <td>
                            <a href="{{ route('admin.report-cards.index', ['class_id' => $class->id, 'academic_year_id' => $period['academicYear']->id, 'semester_id' => $period['semester']->id]) }}" aria-label="Lihat rapor {{ $class->name }}">
                                <span class="hidden md:inline">Lihat rapor</span><span class="px-2 text-xl" aria-hidden="true">›</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">{{ $hasPeriod ? 'Belum ada kelas aktif pada periode ini.' : 'Aktifkan periode untuk melihat progres nilai per kelas.' }}</p>
    @endif
    @if (! $nextStep)
        <div class="md:hidden"><x-button href="{{ route('admin.grade-entry.index') }}" class="w-full">Buka input nilai</x-button></div>
    @endif

    <section>
        <div class="dashboard-heading">
            <h2 class="dashboard-section">Ringkasan semester</h2>
            <a href="{{ route('admin.report-cards.index') }}" class="font-semibold text-accent-700 hover:underline">Kelengkapan rapor ›</a>
        </div>
        <dl class="mt-5 grid grid-cols-2 gap-5 md:grid-cols-4">
            @foreach ($stats as $stat)
                <div>
                    <dt class="text-sm text-muted">{{ $stat['label'] }}</dt>
                    <dd class="mt-1 text-xl font-semibold">{{ ($stat['periodScoped'] && ! $hasPeriod) ? '—' : number_format($stat['value']) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <details class="border-t border-rule py-4" @if ($nextStep) open @endif>
            <summary class="cursor-pointer font-semibold">Persiapan periode · <span>{{ $setupCompleted }}/{{ count($setupSteps) }} selesai</span></summary>
            <ol class="mt-4 space-y-3 text-sm">
                @foreach ($setupSteps as $step)
                    <li class="flex justify-between gap-2">
                        <a href="{{ route($step['route']) }}" class="text-accent-700 hover:underline">{{ $step['label'] }}</a>
                        <span>{{ $step['done'] ? 'Selesai' : 'Belum selesai' }}</span>
                    </li>
                @endforeach
            </ol>
        </details>
        <section class="border-t border-rule py-4">
            <h2 class="font-semibold">Status rapor</h2>
            <dl class="mt-4 space-y-3 text-sm">
                @foreach (['waiting_review' => 'Belum siap dicetak', 'approved' => 'Siap dicetak', 'locked' => 'Terkunci', 'revisions' => 'Perlu diperbarui'] as $key => $label)
                    <div class="flex justify-between"><dt>{{ $label }}</dt><dd>{{ $statusCounts[$key] }}</dd></div>
                @endforeach
            </dl>
        </section>
    </div>

    <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs" aria-labelledby="quick-links-title"><h3 id="quick-links-title" class="font-semibold text-slate-950">Akses cepat</h3><p class="mt-1 text-sm text-slate-500">Buka pekerjaan yang paling sering dipakai Admin.</p><div class="mt-4 grid gap-2">@foreach ($quickLinks as $link)<x-button href="{{ route($link['route']) }}" variant="{{ $link['variant'] }}" class="justify-start">{{ $link['label'] }}</x-button>@endforeach</div></section>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs" aria-labelledby="recent-transfers-title"><div class="border-b border-slate-100 px-6 py-5"><h3 id="recent-transfers-title" class="font-semibold text-slate-950">Perpindahan terbaru</h3><p class="mt-1 text-sm text-slate-500">Riwayat perpindahan yang sudah disetujui Admin.</p></div><div class="hidden overflow-x-auto md:block"><table class="min-w-[560px] divide-y divide-slate-200 text-sm"><thead class="bg-slate-50"><tr><x-table.th>Peserta didik</x-table.th><x-table.th>Asal → tujuan</x-table.th><x-table.th>Tanggal</x-table.th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($recentTransfers as $transfer)<tr><x-table.td>{{ $transfer->student?->full_name ?? '—' }}</x-table.td><x-table.td>{{ $transfer->fromEnrollment?->academicClass?->name ?? '—' }} → {{ $transfer->toEnrollment?->academicClass?->name ?? '—' }}</x-table.td><x-table.td>{{ $transfer->effective_date?->format('d/m/Y') ?? '—' }}</x-table.td></tr>@empty<tr><td colspan="3" class="px-6 py-10 text-center text-sm text-slate-500">{{ $hasPeriod ? 'Belum ada perpindahan terbaru.' : 'Perpindahan akan muncul setelah periode aktif tersedia.' }}</td></tr>@endforelse</tbody></table></div><div class="space-y-3 p-4 md:hidden">@forelse ($recentTransfers as $transfer)<article class="rounded-xl border border-slate-200 p-4" data-responsive-card><p class="font-semibold text-slate-900">{{ $transfer->student?->full_name ?? '—' }}</p><p class="mt-1 text-sm text-slate-600">{{ $transfer->fromEnrollment?->academicClass?->name ?? '—' }} <span class="text-slate-400">→</span> {{ $transfer->toEnrollment?->academicClass?->name ?? '—' }}</p><p class="mt-2 text-xs text-slate-500">{{ $transfer->effective_date?->format('d/m/Y') ?? 'Tanggal belum diisi' }}</p></article>@empty<p class="px-2 py-8 text-center text-sm text-slate-500">{{ $hasPeriod ? 'Belum ada perpindahan terbaru.' : 'Perpindahan akan muncul setelah periode aktif tersedia.' }}</p>@endforelse</div></section>
    </div>
</div>
