@php
    // The same navigation contract renders in the desktop sidebar and mobile drawer.
    $mobile = $mobile ?? false;
    $isAdmin = auth()->check() && auth()->user()->hasRole('ADMIN');
    $isGuru = auth()->check() && auth()->user()->hasRole('GURU');
    $isKepsek = auth()->check() && auth()->user()->hasRole('KEPSEK');
    $isActive = fn (array $patterns): bool => request()->routeIs(...$patterns);
    $linkBase = 'group flex min-h-10 items-center gap-3 rounded-xl text-sm transition-colors duration-150 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-accent-300';
    $linkIdle = 'text-brand-100 hover:bg-white/10 hover:text-white';
    $linkActive = 'bg-[#ccf2ea] font-semibold text-brand-900';
    $workspaceDescription = match (true) {
        $isAdmin => 'Kelola data sampai rapor siap dicetak.',
        $isKepsek => 'Pantau kelengkapan dan hasil rapor.',
        default => 'Fokus pada penilaian, kelas, dan rapor yang menjadi tanggung jawab Anda.',
    };
    $reportGroupLabel = 'Rapor & leger';
    $reportCompletenessLabel = 'Kelengkapan rapor';
    $settingsActive = $isActive([
        'admin.institutions.*',
        'admin.signatory-settings.*',
        'admin.settings.format.*',
        'admin.backups.*',
    ]);
    $accountActive = $isActive(['profile.*', 'password.*']);
@endphp

<nav id="{{ $mobile ? 'mobile-sidebar-navigation' : 'desktop-sidebar-navigation' }}" aria-label="Navigasi utama" class="sidebar-scrollbar flex min-h-0 flex-1 flex-col overflow-y-auto px-3 py-4 {{ $mobile ? 'text-sm' : '' }}">
    <p class="sr-only">{{ $workspaceDescription }}</p>

    {{-- Dashboard stays visible as the stable home destination. --}}
    <a href="{{ route('dashboard') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif title="Dashboard" @if ($isActive(['dashboard*'])) aria-current="page" @endif class="{{ $linkBase }} {{ $isActive(['dashboard*']) ? $linkActive : $linkIdle }} px-3 py-2.5">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $isActive(['dashboard*']) ? 'text-brand-900' : 'text-brand-200 group-hover:text-accent-200' }}"><x-nav-icon name="dashboard" /></span>
        @if ($mobile)<span>Dashboard</span>@else<span x-show="!sidebarCollapsed" x-transition.opacity>Dashboard</span>@endif
    </a>

    {{-- Data foundation is a collapsible submenu because it contains the largest menu group. --}}
    <div class="mt-1">
        <button type="button" @click="toggleNavGroup('foundation')" :aria-expanded="isGroupOpen('foundation').toString()" @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-white transition-colors hover:bg-white/10 hover:text-white focus:outline-hidden focus-visible:ring-2 focus-visible:ring-accent-300" title="Data inti">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center text-brand-100"><x-nav-icon name="institution" /></span>
            @if ($mobile)<span class="flex-1 font-semibold">Data inti</span>@else<span x-show="!sidebarCollapsed" class="flex-1 font-semibold">Data inti</span>@endif
            <svg @if (! $mobile) x-show="!sidebarCollapsed" @endif :class="{ 'rotate-180': navGroups.foundation }" class="h-4 w-4 shrink-0 text-brand-200 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" /></svg>
        </button>
        <div x-cloak x-show="isGroupOpen('foundation')" x-transition.opacity class="mt-1 space-y-1 pl-8">
            @auth
                @if ($isAdmin)
                    @php($active = $isActive(['admin.teachers.*']))
                    <a href="{{ route('admin.teachers.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Data Guru" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Data Guru</a>
                @endif
                @php($active = $isActive(['admin.students.*']))
                <a href="{{ route('admin.students.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Peserta didik" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Peserta didik</a>
                @php($active = $isActive(['admin.subjects.*']))
                <a href="{{ route('admin.subjects.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Mata pelajaran" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Mata pelajaran</a>
                @if ($isAdmin || $isGuru)
                    @php($active = $isActive(['admin.description-snippets.*']))
                    <a href="{{ route('admin.description-snippets.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Bank deskripsi" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Bank deskripsi</a>
                @endif
                @if ($isAdmin)
                    @php($active = $isActive(['admin.predicate-ranges.*']))
                    <a href="{{ route('admin.predicate-ranges.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Rentang predikat" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Rentang predikat</a>
                @endif
                @php($active = $isActive(['admin.academic-years.*']))
                <a href="{{ route('admin.academic-years.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Tahun pelajaran" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Tahun pelajaran</a>
                @if ($isAdmin || $isKepsek)
                    @php($active = $isActive(['admin.programs.*']))
                    <a href="{{ route('admin.programs.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Program & tingkat" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Program & tingkat</a>
                @endif
                @php($active = $isActive(['admin.academic-classes.*']))
                <a href="{{ route('admin.academic-classes.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Kelas / rombel" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Kelas / rombel</a>
                @if ($isAdmin)
                    @php($active = $isActive(['admin.academic-classes.subject-assignments.bulk-create']))
                    <a href="{{ route('admin.academic-classes.subject-assignments.bulk-create') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Penugasan guru & mapel" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Penugasan guru & mapel</a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Assessment is intentionally a separate step from data foundation. --}}
    @if (! $isKepsek)
    <div class="mt-1">
        <button type="button" @click="toggleNavGroup('assessment')" :aria-expanded="isGroupOpen('assessment').toString()" @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-white transition-colors hover:bg-white/10 hover:text-white focus:outline-hidden focus-visible:ring-2 focus-visible:ring-accent-300" title="Penilaian">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center text-brand-100"><x-nav-icon name="grades" /></span>
            @if ($mobile)<span class="flex-1 font-semibold">Penilaian</span>@else<span x-show="!sidebarCollapsed" class="flex-1 font-semibold">Penilaian</span>@endif
            <svg @if (! $mobile) x-show="!sidebarCollapsed" @endif :class="{ 'rotate-180': navGroups.assessment }" class="h-4 w-4 shrink-0 text-brand-200 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" /></svg>
        </button>
        <div x-cloak x-show="isGroupOpen('assessment')" x-transition.opacity class="mt-1 space-y-1 pl-8">
            @php($active = $isActive(['admin.grade-entry.*']))
            <a href="{{ route('admin.grade-entry.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Input nilai" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Input nilai</a>
        </div>
    </div>
    @endif

    {{-- Report and ledger work share one review-oriented group. --}}
    <div class="mt-1">
        <button type="button" @click="toggleNavGroup('reports')" :aria-expanded="isGroupOpen('reports').toString()" @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-white transition-colors hover:bg-white/10 hover:text-white focus:outline-hidden focus-visible:ring-2 focus-visible:ring-accent-300" title="{{ $reportGroupLabel }}">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center text-brand-100"><x-nav-icon name="report" /></span>
            @if ($mobile)<span class="flex-1 font-semibold">{{ $reportGroupLabel }}</span>@else<span x-show="!sidebarCollapsed" class="flex-1 font-semibold">{{ $reportGroupLabel }}</span>@endif
            <svg @if (! $mobile) x-show="!sidebarCollapsed" @endif :class="{ 'rotate-180': navGroups.reports }" class="h-4 w-4 shrink-0 text-brand-200 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" /></svg>
        </button>
        <div x-cloak x-show="isGroupOpen('reports')" x-transition.opacity class="mt-1 space-y-1 pl-8">
            @if ($isKepsek && \Illuminate\Support\Facades\Route::has('admin.grade-monitoring.index'))
                @php($active = $isActive(['admin.grade-monitoring.*']))
                <a href="{{ route('admin.grade-monitoring.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Progres nilai" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Progres nilai</a>
            @endif
            @if($isAdmin || $isKepsek || ($hasHomeroomClass ?? false))
                @php($active = $isActive(['academic-decisions.*']))
                <a href="{{ route('academic-decisions.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Kenaikan & Kelulusan" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Kenaikan & Kelulusan</a>
            @endif
            @php($active = $isActive(['admin.report-cards.*']))
            <a href="{{ route('admin.report-cards.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="{{ $reportCompletenessLabel }}" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">{{ $reportCompletenessLabel }}</a>
            @php($active = $isActive(['admin.ledger.*']))
            <a href="{{ route('admin.ledger.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Generator leger" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Generator leger</a>
            @php($active = $isActive(['admin.buku-induk.*']))
            <a href="{{ route('admin.buku-induk.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Buku Induk" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Buku Induk</a>
            @if (auth()->check() && auth()->user()->hasAnyRole(['ADMIN', 'KEPSEK']))
                @php($active = $isActive(['admin.audit-logs.*']))
                <a href="{{ route('admin.audit-logs.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if ($active) aria-current="page" @endif title="Histori audit" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2">Histori audit</a>
            @endif
        </div>
    </div>

    {{-- Account and PKBM settings are intentionally two direct menu links. --}}
    @auth
        <div class="mt-1 space-y-1">
            @php($active = $accountActive)
            <a href="{{ route('profile.edit') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif @if ($active) aria-current="page" @endif title="Akun" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2.5">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $active ? 'text-brand-900' : 'text-brand-100' }}"><x-nav-icon name="profile" /></span>
                @if ($mobile)<span>Akun</span>@else<span x-show="!sidebarCollapsed">Akun</span>@endif
            </a>
            @if ($isAdmin)
                @php($active = $settingsActive)
                <a href="{{ route('admin.institutions.index') }}" @if ($mobile) @click="closeMobileSidebar()" @endif @if (! $mobile) :class="sidebarCollapsed ? 'justify-center !px-2' : 'px-3'" @endif @if ($active) aria-current="page" @endif title="Pengaturan PKBM" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }} px-3 py-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $active ? 'text-brand-900' : 'text-brand-100' }}"><x-nav-icon name="format" /></span>
                    @if ($mobile)<span>Pengaturan PKBM</span>@else<span x-show="!sidebarCollapsed">Pengaturan PKBM</span>@endif
                </a>
            @endif
        </div>
    @endauth

    @if ($mobile)
        <div class="mt-auto border-t border-white/15 px-3 py-5 text-sm">
            <p class="truncate font-semibold text-white">{{ $currentUser?->name }}</p>
            <p class="mt-1 truncate text-brand-200">{{ $brandingInstitution?->name ?: 'PKBM' }}</p>
        </div>
    @endif
</nav>
