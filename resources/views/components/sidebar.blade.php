@php
    $user = auth()->user();
    $workspace = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'dashboard'],
        ['label' => $user->role->canHandleReports() ? 'Report queue' : 'Waste reports', 'route' => 'report.index', 'pattern' => 'report.*', 'icon' => 'report'],
        ['label' => $user->role->canVerifyRecycling() ? 'Verification' : 'Recycling', 'route' => 'recycling.index', 'pattern' => ['recycling.index', 'recycling.create'], 'icon' => 'recycle'],
        ['label' => 'Can I recycle this?', 'route' => 'recycling.guide', 'pattern' => 'recycling.guide', 'icon' => 'sparkles'],
    ];
    $community = [
        ['label' => 'Impact board', 'route' => 'impact', 'pattern' => 'impact', 'icon' => 'chart'],
    ];
@endphp

<aside class="sticky top-0 hidden h-dvh w-64 shrink-0 flex-col border-r border-zinc-200/70 bg-zinc-50/60 px-4 py-5 lg:flex">
    <x-brand class="px-2" />

    <nav class="mt-6 flex flex-1 flex-col" aria-label="Main">
        <p class="nav-section">Workspace</p>
        @foreach ($workspace as $link)
            <a href="{{ route($link['route']) }}" class="nav-link" @if (request()->routeIs($link['pattern'])) aria-current="page" @endif>
                <x-icon :name="$link['icon']" /> {{ $link['label'] }}
            </a>
        @endforeach

        <p class="nav-section">Community</p>
        @foreach ($community as $link)
            <a href="{{ route($link['route']) }}" class="nav-link" @if (request()->routeIs($link['pattern'])) aria-current="page" @endif>
                <x-icon :name="$link['icon']" /> {{ $link['label'] }}
            </a>
        @endforeach

        @can('manage', App\Models\GuideItem::class)
            <p class="nav-section">Management</p>
            <a href="{{ route('admin.guide-items.index') }}" class="nav-link" @if (request()->routeIs('admin.guide-items.*')) aria-current="page" @endif>
                <x-icon name="list" /> Guide list
            </a>
            @if (config('wastewise.demo_mode'))
                <form method="POST" action="{{ route('admin.demo.reset') }}" data-confirm="Restore the starting demo dataset? Everything added during the demo will be removed and everyone will be signed out.">
                    @csrf
                    <button class="nav-link w-full"><x-icon name="refresh" /> Reset demo data</button>
                </form>
            @endif
        @endcan

        <div class="mt-auto space-y-3">
            @if (config('wastewise.demo_mode'))
                <div class="rounded-xl border border-amber-200/70 bg-amber-50/70 p-3 text-xs text-amber-900">
                    <p class="font-semibold">Demo environment</p>
                    <p class="mt-0.5 text-amber-800/80">Records and reward rates are samples for Demo Day.</p>
                </div>
            @endif

            <div class="flex items-center gap-3 rounded-xl border border-zinc-200/80 bg-white p-2.5 shadow-card">
                <x-avatar :user="$user" />
                <a href="{{ route('profile.edit') }}" class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-zinc-900">{{ $user->name }}</p>
                    <p class="truncate text-xs text-zinc-500">{{ $user->household_label ?? $user->role->label() }}</p>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" aria-label="Sign out" title="Sign out"><x-icon name="logout" /></button>
                </form>
            </div>
        </div>
    </nav>
</aside>
