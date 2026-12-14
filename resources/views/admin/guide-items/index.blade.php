{{-- Management: the accepted-materials list the recycling guide matches against. --}}
<x-app-layout :title="__('Guide list')">
    <x-page-header :title="__('Accepted-materials list')"
        :description="__('The list the “Can I recycle this?” guide matches against. Keep it in line with what the recycling partner has agreed to collect.')">
        <x-slot:actions>
            <a href="{{ route('recycling.guide') }}" class="btn btn-outline"><x-icon name="search" /> {{ __('Preview guide') }}</a>
            <a href="{{ route('admin.guide-items.create') }}" class="btn btn-primary"><x-icon name="plus" /> {{ __('Add item') }}</a>
        </x-slot:actions>
    </x-page-header>

    <section class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Item') }}</th>
                        <th scope="col">{{ __('Material') }}</th>
                        <th scope="col">{{ __('Bin') }}</th>
                        <th scope="col">{{ __('Status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('Actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <p class="font-medium text-neutral-900">{{ $item->name }}</p>
                                <p class="mt-0.5 max-w-sm truncate text-xs text-neutral-500">{{ $item->preparation }}</p>
                            </td>
                            <td class="text-sm whitespace-nowrap">{{ $item->material_label }}</td>
                            <td class="text-sm whitespace-nowrap">{{ $item->bin }}</td>
                            <td>
                                <span @class(['badge', 'badge-done' => $item->accepted, 'badge-rejected' => ! $item->accepted])>{{ $item->accepted ? __('Accepted') : __('Not accepted') }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.guide-items.edit', $item) }}" class="btn btn-ghost btn-sm"><x-icon name="pencil" /> {{ __('Edit') }}</a>
                                <form method="POST" action="{{ route('admin.guide-items.destroy', $item) }}" class="inline" data-confirm="{{ __('Remove “:name” from the guide?', ['name' => $item->name]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 hover:text-red-700" aria-label="{{ __('Remove :name', ['name' => $item->name]) }}"><x-icon name="trash" /></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state icon="list" :title="__('The list is empty')" :description="__('Add the materials your recycling partner accepts.')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
