{{-- Management: add or edit one item in the recycling guide. --}}
<x-app-layout :title="$item->exists ? __('Edit item') : __('Add item')">
    <x-page-header :title="$item->exists ? __('Edit “:name”', ['name' => $item->name]) : __('Add a guide item')" :back="route('admin.guide-items.index')" />

    <form method="POST" action="{{ $item->exists ? route('admin.guide-items.update', $item) : route('admin.guide-items.store') }}" class="card max-w-2xl">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="p-5 grid gap-5 sm:grid-cols-2">
            <x-field name="name" :label="__('Item name')" class="sm:col-span-2">
                <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" required maxlength="80" placeholder="{{ __('e.g. Drink can') }}" class="input" @error('name') aria-invalid="true" @enderror>
            </x-field>

            <x-field name="material" :label="__('Material group')">
                <select id="material" name="material" class="input" required>
                    @foreach (config('wastewise.materials') as $value => $material)
                        <option value="{{ $value }}" @selected(old('material', $item->material) === $value)>{{ __($material['label']) }}</option>
                    @endforeach
                </select>
            </x-field>

            <fieldset>
                <legend class="label">{{ __('Collected?') }}</legend>
                <div class="grid grid-cols-2 gap-2">
                    <label class="choice"><input type="radio" name="accepted" value="1" @checked(old('accepted', (int) $item->accepted) == 1)> {{ __('Accepted') }}</label>
                    <label class="choice"><input type="radio" name="accepted" value="0" @checked(old('accepted', (int) $item->accepted) == 0)> {{ __('Not accepted') }}</label>
                </div>
            </fieldset>

            <x-field name="bin" :label="__('Bin or drop-off point')" class="sm:col-span-2">
                <input id="bin" name="bin" type="text" value="{{ old('bin', $item->bin) }}" required maxlength="80" placeholder="{{ __('e.g. Yellow bin · Metals') }}" class="input" @error('bin') aria-invalid="true" @enderror>
            </x-field>

            <x-field name="preparation" :label="__('Preparation instructions')" class="sm:col-span-2">
                <textarea id="preparation" name="preparation" rows="3" required maxlength="500" class="input" @error('preparation') aria-invalid="true" @enderror>{{ old('preparation', $item->preparation) }}</textarea>
            </x-field>

            <x-field name="keywords" :label="__('Other names residents might use')" optional :hint="__('Comma separated, e.g. soda can, tin can, 100plus')" class="sm:col-span-2">
                <input id="keywords" name="keywords" type="text" value="{{ old('keywords', $item->keywords) }}" maxlength="255" class="input">
            </x-field>
        </div>

        <div class="flex justify-end gap-2 border-t border-neutral-100 px-5 py-4">
            <a href="{{ route('admin.guide-items.index') }}" class="btn btn-ghost">{{ __('Cancel') }}</a>
            <button class="btn btn-primary">{{ $item->exists ? __('Save changes') : __('Add item') }}</button>
        </div>
    </form>
</x-app-layout>
