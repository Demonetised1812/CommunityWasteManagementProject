{{--
    Desktop navigation: logo, the main action for the role, pages, then the
    theme switch and the signed-in user at the bottom.
--}}
@props(['user'])

<aside class="sticky top-0 hidden h-dvh w-64 shrink-0 flex-col border-r border-neutral-200 bg-surface px-3 py-5 lg:flex">
    <x-logo class="px-3" />

    {{-- Main action, always in the same place --}}
    @if (! $user->role->isStaff())
        <a href="{{ route('report.create') }}" class="btn btn-primary mt-6"><x-icon name="camera" /> {{ __('Report rubbish') }}</a>
    @elseif ($user->role->canVerifyRecycling())
        <a href="{{ route('recycling.index', ['status' => 'pending']) }}" class="btn btn-primary mt-6"><x-icon name="scale" /> {{ __('Verify drop-offs') }}</a>
    @else
        <a href="{{ route('report.index', ['status' => 'pending']) }}" class="btn btn-primary mt-6"><x-icon name="list" /> {{ __('Open queue') }}</a>
    @endif

    <nav class="mt-6 flex flex-1 flex-col gap-0.5" aria-label="{{ __('Main') }}">
        <a href="{{ route('dashboard') }}" class="nav-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="home" /> {{ __('Home') }}
        </a>
        <a href="{{ route('report.index') }}" class="nav-link" @if (request()->routeIs('report.*')) aria-current="page" @endif>
            <x-icon name="report" /> {{ $user->role->canHandleReports() ? __('Report queue') : __('My reports') }}
        </a>
        <a href="{{ route('recycling.index') }}" class="nav-link" @if (request()->routeIs('recycling.index', 'recycling.create')) aria-current="page" @endif>
            <x-icon name="recycle" /> {{ __('Recycling') }}
        </a>
        <a href="{{ route('recycling.guide') }}" class="nav-link" @if (request()->routeIs('recycling.guide')) aria-current="page" @endif>
            <x-icon name="search" /> {{ __('Recycling guide') }}
        </a>
        <a href="{{ route('impact') }}" class="nav-link">
            <x-icon name="chart" /> {{ __('Community impact') }}
        </a>

        @can('manage', App\Models\GuideItem::class)
            <p class="nav-heading">{{ __('Management') }}</p>
            <a href="{{ route('admin.guide-items.index') }}" class="nav-link" @if (request()->routeIs('admin.*')) aria-current="page" @endif>
                <x-icon name="list" /> {{ __('Guide list') }}
            </a>
        @endcan
    </nav>

    <div class="space-y-3 border-t border-neutral-200 pt-4">
        <div class="flex items-center gap-2 px-2"><x-theme-switcher /><x-language-switcher /></div>
        <div class="flex items-center gap-3 rounded-xl p-2 hover:bg-neutral-50">
            <x-avatar :user="$user" />
            <a href="{{ route('profile.edit') }}" class="min-w-0 flex-1">
                <span class="block truncate text-sm font-medium text-neutral-900">{{ $user->name }}</span>
                <span class="block truncate text-xs text-neutral-500">{{ $user->household_label ?? $user->role->label() }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-icon btn-sm" title="{{ __('Sign out') }}" aria-label="{{ __('Sign out') }}"><x-icon name="logout" /></button>
            </form>
        </div>
    </div>
</aside>
