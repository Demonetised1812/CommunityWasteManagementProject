{{--
    Phone navigation. The raised middle button is the main job for each role:
    residents report rubbish, cleaners open the report queue, management verifies drop-offs.
--}}
@props(['user'])

@php
    $mainAction = match (true) {
        ! $user->role->isStaff() => ['href' => route('report.create'), 'label' => __('Report'), 'icon' => 'camera'],
        $user->role->canHandleReports() => ['href' => route('report.index', ['status' => 'pending']), 'label' => __('Queue'), 'icon' => 'list'],
        default => ['href' => route('recycling.index', ['status' => 'pending']), 'label' => __('Verify'), 'icon' => 'scale'],
    };
@endphp

<nav class="pb-safe fixed inset-x-0 bottom-0 z-30 border-t border-neutral-200 bg-surface lg:hidden" aria-label="{{ __('Main') }}">
    <div class="mx-auto flex h-16 max-w-md items-stretch px-1">
        <a href="{{ route('dashboard') }}" class="tab" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="home" /> {{ __('Home') }}
        </a>
        <a href="{{ route('report.index') }}" class="tab" @if (request()->routeIs('report.index', 'report.show')) aria-current="page" @endif>
            <x-icon name="report" /> {{ __('Reports') }}
        </a>
        <a href="{{ $mainAction['href'] }}" class="tab">
            <span class="grid h-9 w-14 place-items-center rounded-full bg-lime-400 text-forest-950"><x-icon :name="$mainAction['icon']" class="size-5" /></span>
            {{ $mainAction['label'] }}
        </a>
        <a href="{{ route('recycling.index') }}" class="tab" @if (request()->routeIs('recycling.index')) aria-current="page" @endif>
            <x-icon name="recycle" /> {{ __('Recycle') }}
        </a>
        <a href="{{ route('recycling.guide') }}" class="tab" @if (request()->routeIs('recycling.guide')) aria-current="page" @endif>
            <x-icon name="search" /> {{ __('Guide') }}
        </a>
    </div>
</nav>
