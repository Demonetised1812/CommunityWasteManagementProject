{{-- Desktop navigation. Labels change with the user's role. --}}
@props(['user'])

<aside class="sticky top-0 hidden h-dvh w-60 shrink-0 flex-col border-r border-neutral-200 bg-white px-3 py-5 lg:flex">
    <x-logo class="px-3" />

    <nav class="mt-6 flex flex-1 flex-col gap-0.5" aria-label="Main">
        <a href="{{ route('dashboard') }}" class="nav-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="home" /> Home
        </a>
        <a href="{{ route('report.index') }}" class="nav-link" @if (request()->routeIs('report.*')) aria-current="page" @endif>
            <x-icon name="report" /> {{ $user->role->canHandleReports() ? 'Report queue' : 'My reports' }}
        </a>
        <a href="{{ route('recycling.index') }}" class="nav-link" @if (request()->routeIs('recycling.index', 'recycling.create')) aria-current="page" @endif>
            <x-icon name="recycle" /> {{ $user->role->canVerifyRecycling() ? 'Verify recycling' : 'Recycling' }}
        </a>
        <a href="{{ route('recycling.guide') }}" class="nav-link" @if (request()->routeIs('recycling.guide')) aria-current="page" @endif>
            <x-icon name="search" /> Recycling guide
        </a>
        <a href="{{ route('impact') }}" class="nav-link">
            <x-icon name="chart" /> Community impact
        </a>

        @can('manage', App\Models\GuideItem::class)
            <p class="nav-heading">Management</p>
            <a href="{{ route('admin.guide-items.index') }}" class="nav-link" @if (request()->routeIs('admin.*')) aria-current="page" @endif>
                <x-icon name="list" /> Guide list
            </a>
        @endcan

        @unless ($user->role->isStaff())
            <a href="{{ route('report.create') }}" class="btn btn-primary mt-6">
                <x-icon name="camera" /> Report rubbish
            </a>
        @endunless

        <div class="mt-auto flex items-center gap-3 rounded-xl p-2 hover:bg-neutral-50">
            <x-avatar :user="$user" />
            <a href="{{ route('profile.edit') }}" class="min-w-0 flex-1">
                <span class="block truncate text-sm font-medium text-neutral-900">{{ $user->name }}</span>
                <span class="block truncate text-xs text-neutral-500">{{ $user->household_label ?? $user->role->label() }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-icon btn-sm" title="Sign out" aria-label="Sign out"><x-icon name="logout" /></button>
            </form>
        </div>
    </nav>
</aside>
