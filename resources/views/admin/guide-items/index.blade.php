<x-app-layout title="Guide list">
    <x-page-header title="Accepted-materials list" eyebrow="Management"
        description="The list the “Can I recycle this?” guide matches against. Keep it in line with what the recycling partner has agreed to collect.">
        <x-slot:actions>
            <a href="{{ route('recycling.guide') }}" class="btn btn-secondary"><x-icon name="sparkles" /> Preview guide</a>
            <a href="{{ route('admin.guide-items.create') }}" class="btn btn-primary"><x-icon name="plus" /> Add item</a>
        </x-slot:actions>
    </x-page-header>

    <section class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Item</th>
                        <th scope="col">Material</th>
                        <th scope="col">Bin</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <p class="font-semibold text-zinc-900">{{ $item->name }}</p>
                                <p class="mt-0.5 max-w-sm truncate text-xs text-zinc-500">{{ $item->preparation }}</p>
                            </td>
                            <td class="text-sm whitespace-nowrap">{{ $item->material_label }}</td>
                            <td class="text-sm whitespace-nowrap">{{ $item->bin }}</td>
                            <td>
                                <span @class(['badge', 'badge-emerald' => $item->accepted, 'badge-rose' => ! $item->accepted])><span class="badge-dot"></span>{{ $item->accepted ? 'Accepted' : 'Not accepted' }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.guide-items.edit', $item) }}" class="btn btn-ghost btn-sm"><x-icon name="pencil" /> Edit</a>
                                <form method="POST" action="{{ route('admin.guide-items.destroy', $item) }}" class="inline" data-confirm="Remove “{{ $item->name }}” from the guide?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm text-rose-600 hover:bg-rose-50 hover:text-rose-700" aria-label="Remove {{ $item->name }}"><x-icon name="trash" /></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state icon="list" title="The list is empty" description="Add the materials your recycling partner accepts." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
