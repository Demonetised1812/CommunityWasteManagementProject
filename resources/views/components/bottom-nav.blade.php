@php($user = auth()->user())

<nav class="pb-safe fixed inset-x-0 bottom-0 z-30 border-t border-zinc-200/80 bg-white/90 backdrop-blur-md lg:hidden" aria-label="Main">
    <div class="mx-auto flex max-w-md items-end px-2">
        <a href="{{ route('dashboard') }}" class="tab-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="home" /> Home
        </a>
        <a href="{{ route('report.index') }}" class="tab-link" @if (request()->routeIs('report.*')) aria-current="page" @endif>
            <x-icon name="report" /> Reports
        </a>
        <div class="flex flex-1 justify-center">
            <a href="{{ $user->isStaff() && ! $user->role->canHandleReports() ? route('recycling.index') : route('report.create') }}" class="-mt-5 grid size-14 place-items-center rounded-2xl bg-brand-600 text-white shadow-pop ring-4 ring-white transition active:scale-95" aria-label="New waste report">
                <x-icon name="plus" class="size-6" />
            </a>
        </div>
        <a href="{{ route('recycling.index') }}" class="tab-link" @if (request()->routeIs(['recycling.index', 'recycling.create'])) aria-current="page" @endif>
            <x-icon name="recycle" /> Recycling
        </a>
        <a href="{{ route('recycling.guide') }}" class="tab-link" @if (request()->routeIs('recycling.guide')) aria-current="page" @endif>
            <x-icon name="sparkles" /> Guide
        </a>
    </div>
</nav>
