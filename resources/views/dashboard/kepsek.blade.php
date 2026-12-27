@php
    $metrics = collect($institutionMetrics ?? $stats ?? []);
    if ($metrics->isEmpty()) {
        $metrics = collect($stats ?? []);
    }
    $components = collect($componentSummary ?? [])->sortByDesc('incomplete');
    $teachers = collect($teacherProgress ?? []);
    $recentActivities = collect($recentAudit ?? []);
    $decisions = $decisionSummary ?? [];
    $statusCounts = $statusCounts ?? [];
    $monitoringRouteAvailable = \Illuminate\Support\Facades\Route::has('admin.grade-monitoring.index');
@endphp
<div class="space-y-8">
    <header class="dashboard-heading">
        <div>
            <h1 class="dashboard-title">Kesiapan rapor</h1>
            @if ($hasPeriod)
                <p>
                    @if ($classSummary->sum('report_count'))
                        {{ $classSummary->sum('incomplete_count') }} dari {{ $classSummary->sum('report_count') }} rapor belum lengkap.
                    @else
                        Belum ada rapor pada periode ini.
                    @endif
                </p>
            @endif
        </div>
        @if ($monitoringRouteAvailable)
            <x-button href="{{ route('admin.grade-monitoring.index') }}" size="lg">Progres nilai</x-button>
        @endif
    </header>
    @if (! $hasPeriod)
        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900" role="status">
            <p class="font-semibold">Periode belum aktif</p>
            <p class="mt-1">Insight akan terisi setelah Admin mengaktifkan tahun pelajaran dan semester.</p>
        </section>
    @endif
    <table class="register">
        <caption class="sr-only">Kesiapan per kelas</caption>
        <thead>
            <tr>
                <th scope="col">Kelas</th>
                <th scope="col" class="hidden md:table-cell">Peserta didik</th>
                <th scope="col" class="hidden md:table-cell">Total rapor</th>
                <th scope="col">Lengkap</th>
                <th scope="col">Belum lengkap</th>
                <th scope="col" class="hidden xl:table-cell">Terkunci</th>
                <th scope="col"><span class="sr-only md:not-sr-only">Tindakan</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classSummary->sortByDesc('incomplete_count') as $class)
                <tr>
                    <td class="font-semibold wrap-anywhere">{{ $class->name }}</td>
                    <td class="hidden md:table-cell">{{ $class->student_count }}</td>
                    <td class="hidden md:table-cell">{{ $class->report_count }}</td>
                    <td>{{ $class->ready_count }}<span class="md:hidden"> / {{ $class->report_count }}</span></td>
                    <td class="font-semibold {{ $class->incomplete_count ? 'text-amber-800' : 'text-accent-700' }}">{{ $class->incomplete_count }}</td>
                    <td class="hidden xl:table-cell">{{ $class->locked_count }}</td>
                    <td>
                        <a href="{{ route('admin.report-cards.index', ['class_id' => $class->id, 'academic_year_id' => $period['academicYear']->id, 'semester_id' => $period['semester']->id]) }}" aria-label="Lihat rapor {{ $class->name }}">
                            <span class="hidden md:inline">Lihat rapor</span><span class="px-2 text-xl" aria-hidden="true">›</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-muted">Belum ada kelas pada periode aktif.</td></tr>
            @endforelse
        </tbody>
    </table>

    <section>
        <div class="dashboard-heading">
            <h2 class="dashboard-section">Status penerbitan</h2>
            <a href="{{ route('admin.report-cards.index') }}" class="font-semibold text-accent-700 hover:underline">Kelengkapan rapor ›</a>
        </div>
        <dl class="mt-4 flex flex-wrap gap-x-8 gap-y-3">
            @foreach (['waiting_review' => 'Belum siap', 'approved' => 'Siap cetak', 'revisions' => 'Perlu diperbarui', 'locked' => 'Terkunci'] as $key => $label)
                <div class="flex gap-2"><dt>{{ $label }}</dt><dd class="font-semibold">{{ $statusCounts[$key] }}</dd></div>
            @endforeach
        </dl>
        <p class="mt-4 text-sm text-muted">Akses hanya baca, tanpa tahap pengajuan atau persetujuan.</p>
    </section>

    <section class="border-t border-rule pt-5" aria-labelledby="kepsek-queue-title">
        <div class="dashboard-heading mb-4">
            <div>
                <h2 id="kepsek-queue-title" class="dashboard-section">Rapor yang perlu dipantau</h2>
                @if ($reviewQueue->isNotEmpty())
                    <p class="mt-1 text-sm text-muted">Maksimal 12 rapor terbaru dengan komponen wajib yang belum lengkap.</p>
                @endif
            </div>
            <a href="{{ route('admin.report-cards.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-brand-200 underline-offset-4 hover:text-brand-950">Lihat semua</a>
        </div>
        <div class="divide-y divide-rule">
            @forelse ($reviewQueue as $reportCard)
                <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $reportCard->enrollment?->student?->full_name ?? 'Peserta didik' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $reportCard->enrollment?->academicClass?->name ?? 'Kelas belum diisi' }} · Diperbarui {{ $reportCard->updated_at?->format('d/m/Y H:i') ?? '—' }}</p>
                    </div>
                    <x-button href="{{ route('admin.report-cards.completeness.edit', $reportCard) }}" variant="secondary" size="sm">Buka rapor</x-button>
                </div>
            @empty
                <p class="py-3 text-sm text-muted">{{ $hasPeriod ? 'Tidak ada rapor yang perlu dipantau pada periode aktif.' : 'Daftar akan tersedia setelah periode diaktifkan.' }}</p>
            @endforelse
        </div>
    </section>
    <section class="border-t border-rule pt-5" aria-labelledby="component-readiness-title">
        <h2 id="component-readiness-title" class="dashboard-section">Kelengkapan komponen</h2>
        <ul class="mt-4 divide-y divide-rule">
            @forelse ($components as $component)
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-1 py-3 sm:grid-cols-[minmax(0,1fr)_minmax(9rem,1fr)_auto]">
                    <span class="text-sm font-medium">{{ $component['label'] }}</span>
                    <span class="text-xs text-muted sm:text-sm">{{ $component['complete'] }} dari {{ $component['total'] }} lengkap</span>
                    <span class="col-span-2 text-xs font-semibold tabular-nums sm:col-span-1 sm:text-right {{ $component['incomplete'] ? 'text-amber-800' : 'text-muted' }}">
                        {{ $component['incomplete'] ? $component['incomplete'].' belum lengkap' : 'Lengkap' }}
                    </span>
                </li>
            @empty
                <li class="py-3 text-sm text-muted">Belum ada data komponen untuk periode ini.</li>
            @endforelse
        </ul>
    </section>
    <section aria-label="Ringkasan institusi" class="border-y border-rule py-6">
        <h2 class="dashboard-section">Ringkasan institusi</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($metrics as $metric)
                <div>
                    <dt class="text-sm text-muted">{{ $metric['label'] }}</dt>
                    <dd class="mt-1 text-xl font-semibold tabular-nums">{{ number_format($metric['value']) }}{{ $metric['suffix'] ?? '' }}</dd>
                    <dd class="text-sm text-muted">{{ $metric['detail'] ?? '' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
    <div class="grid gap-6 lg:grid-cols-2">
        <section class="border-t border-rule pt-5" aria-labelledby="teacher-progress-title">
            <h2 id="teacher-progress-title" class="dashboard-section">Progres guru</h2>
            <div class="mt-5 space-y-4">
                @forelse ($teachers->take(6) as $teacher)
                    @php($teacherPercent = max(0, min(100, (int) data_get($teacher, 'progress_percent', data_get($teacher, 'completion_percent', 0)))))
                    <div><div class="flex items-center justify-between gap-3 text-sm"><p class="truncate font-medium text-slate-800">{{ data_get($teacher, 'name', data_get($teacher, 'teacher_name', 'Guru')) }}</p><span class="shrink-0 text-xs font-semibold tabular-nums text-slate-500">{{ $teacherPercent }}%</span></div><div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $teacherPercent >= 90 ? 'bg-emerald-500' : ($teacherPercent >= 60 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ $teacherPercent }}%"></div></div><p class="mt-1 text-xs text-slate-500">{{ data_get($teacher, 'detail', data_get($teacher, 'pending', data_get($teacher, 'missing_count', 0)).' data perlu ditinjau') }}</p></div>
                @empty
                    <p class="py-3 text-sm text-muted">Belum ada progres guru untuk periode ini.</p>
                @endforelse
            </div>
        </section>

        <section class="border-t border-rule pt-5" aria-labelledby="decision-summary-title">
            <div class="flex items-start justify-between gap-3"><h2 id="decision-summary-title" class="dashboard-section">Kenaikan & kelulusan</h2><a href="{{ route('academic-decisions.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-brand-200 underline-offset-4">Buka data</a></div>
            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ([['label' => 'Sudah diputuskan', 'key' => 'decided'], ['label' => 'Belum diputuskan', 'key' => 'pending'], ['label' => 'Naik kelas', 'key' => 'promote'], ['label' => 'Tetap tingkat', 'key' => 'repeat'], ['label' => 'Lulus', 'key' => 'graduate'], ['label' => 'Belum lulus', 'key' => 'not_graduated']] as $decision)
                    <div class="border-t border-rule pt-3"><p class="text-xs leading-5 text-slate-500">{{ $decision['label'] }}</p><p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format((int) data_get($decisions, $decision['key'], 0)) }}</p></div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="border-t border-rule pt-5" aria-labelledby="audit-insight-title">
        <div class="flex items-end justify-between gap-3"><h2 id="audit-insight-title" class="dashboard-section">Aktivitas terbaru</h2><a href="{{ route('admin.audit-logs.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-brand-200 underline-offset-4">Buka histori audit</a></div>
        <div class="mt-4 divide-y divide-rule">
            @forelse ($recentActivities->take(6) as $activity)
                <article class="py-3"><p class="text-sm font-semibold text-slate-900">{{ data_get($activity, 'action_label', data_get($activity, 'action', 'Aktivitas')) }}</p><p class="mt-1 text-xs leading-5 text-slate-500">{{ data_get($activity, 'actor_name', data_get($activity, 'actor', 'Pengguna')) }} · {{ data_get($activity, 'entity_label', data_get($activity, 'entity_type', 'Data institusi')) }}</p><p class="mt-2 text-xs text-slate-400">{{ data_get($activity, 'created_at_label', data_get($activity, 'created_at', '—')) }}</p></article>
            @empty
                <p class="py-3 text-sm text-muted">Belum ada aktivitas terbaru yang perlu ditampilkan.</p>
            @endforelse
        </div>
    </section>
</div>
