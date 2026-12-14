@if (session('status'))
    <div class="pointer-events-none fixed inset-x-0 top-3 z-50 flex justify-center px-4 lg:top-5" role="status" aria-live="polite">
        <div data-toast class="toast-enter pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl border border-zinc-200 bg-white p-3.5 pr-2.5 shadow-pop">
            <span class="icon-tile size-8 bg-brand-50 text-brand-600"><x-icon name="check-circle" /></span>
            <p class="flex-1 pt-1 text-sm font-medium text-zinc-800">{{ session('status') }}</p>
            <button type="button" data-toast-close class="btn btn-ghost btn-sm" aria-label="Dismiss"><x-icon name="x" /></button>
        </div>
    </div>
@endif
