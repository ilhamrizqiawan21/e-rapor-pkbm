@php
    $remaining = fn ($assignment): int => max(0, $assignment->student_count - $assignment->filled_count);
    $pending = $assignments->filter($remaining);
@endphp

<div class="space-y-8">
    <header class="dashboard-heading">
        <div>
            <h1 class="dashboard-title">Penilaian saya</h1>
            @if ($pending->isNotEmpty())
                <p>{{ $pending->sum($remaining) }} nilai belum terisi di {{ $pending->pluck('class_id')->unique()->count() }} kelas.</p>
            @elseif ($assignments->isNotEmpty())
                <p>Semua nilai dari penugasan aktif sudah terisi.</p>
            @elseif (! $hasPeriod)
                <p role="status">Menunggu Admin mengaktifkan periode dan menugaskan mata pelajaran.</p>
            @endif
        </div>
        <x-button href="{{ route($descriptionBankRoute) }}">Buka bank deskripsi</x-button>
    </header>

    <table class="register">
        <caption class="sr-only">Progres input nilai per mapel</caption>
        <thead>
            <tr>
                <th scope="col">Mata pelajaran</th>
                <th scope="col" class="hidden md:table-cell">Kelas</th>
                <th scope="col" class="hidden md:table-cell">KKM</th>
                <th scope="col">Terisi</th>
                <th scope="col">Sisa</th>
                <th scope="col"><span class="sr-only md:not-sr-only">Tindakan</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($assignments->sortByDesc($remaining) as $assignment)
                <tr>
                    <td class="font-semibold wrap-anywhere">
                        {{ $assignment->subject?->name ?? '—' }}
                        <span class="mt-1 block text-xs font-normal text-muted md:hidden">{{ $assignment->academicClass?->name }} · KKM {{ $assignment->minimum_score }}</span>
                    </td>
                    <td class="hidden md:table-cell">{{ $assignment->academicClass?->name }}</td>
                    <td class="hidden md:table-cell">{{ $assignment->minimum_score }}</td>
                    <td>{{ $assignment->filled_count }} / {{ $assignment->student_count }} <span class="hidden text-sm text-muted xl:inline">({{ $assignment->progress_percent }}%)</span></td>
                    <td class="font-semibold {{ $remaining($assignment) ? 'text-amber-800' : 'text-accent-700' }}">{{ $remaining($assignment) }}</td>
                    <td>
                        <a href="{{ route('admin.grade-entry.index', ['academic_year_id' => $assignment->academicClass?->academic_year_id, 'semester_id' => $period['semester']?->getKey(), 'class_id' => $assignment->class_id, 'subject_id' => $assignment->subject_id]) }}"
                            aria-label="Buka input {{ $assignment->subject?->name }} {{ $assignment->academicClass?->name }}">
                            <span class="hidden md:inline">Buka input</span><span class="px-2 text-xl" aria-hidden="true">›</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Belum ada penugasan mapel pada periode aktif. <a href="{{ route('admin.grade-entry.index') }}">Cek input nilai</a></td></tr>
            @endforelse
        </tbody>
    </table>

    <section>
        <div class="dashboard-heading">
            <h2 class="dashboard-section">Kelas wali</h2>
            <a href="{{ route('admin.report-cards.index') }}" class="font-semibold text-accent-700 hover:underline">Lihat rapor saya ›</a>
        </div>
        <ul class="mt-4 space-y-2">
            @forelse ($homeroomClasses as $class)
                <li>{{ $class->name }}　/　{{ $class->student_count }} peserta didik</li>
            @empty
                <li class="text-sm text-muted">Belum ada kelas wali aktif.</li>
            @endforelse
        </ul>
    </section>
    <dl class="grid grid-cols-2 gap-5 border-t border-rule pt-5 md:grid-cols-4">
        @foreach ($stats as $stat)
            <div><dt class="text-sm text-muted">{{ $stat['label'] }}</dt><dd class="mt-1 text-xl font-semibold">{{ $stat['value'] }}</dd></div>
        @endforeach
    </dl>
</div>
