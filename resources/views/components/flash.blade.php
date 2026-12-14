{{-- One-line confirmation shown after a form is saved (session "status"). --}}
@if (session('status'))
    <div data-flash role="status" class="fixed inset-x-3 top-3 z-50 mx-auto flex max-w-md items-center gap-3 rounded-2xl bg-forest-900 py-3 pr-2 pl-4 text-sm text-white shadow-lg sm:top-5">
        <x-icon name="check" class="size-5 text-lime-400" />
        <p class="flex-1">{{ session('status') }}</p>
        <button type="button" data-flash-close class="grid size-8 place-items-center rounded-full text-white/70 hover:bg-surface/10 hover:text-white" aria-label="{{ __('Dismiss') }}">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif
