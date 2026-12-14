{{--
    New waste report. Built for a phone held in one hand:
    photo first, big tap targets, and the submit button pinned to the bottom.
--}}
<x-app-layout :title="__('Report rubbish')" focus>
    <x-page-header :title="__('Report rubbish')" :description="__('The cleaning crew is notified as soon as you send this.')" :back="route('dashboard')" />

    <form method="POST" action="{{ route('report.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-8">
        @csrf

        <section>
            <h2 class="label">{{ __('1. Take a photo') }}</h2>
            <x-photo-picker consent />
        </section>

        <section>
            <h2 class="label" id="category-label">{{ __('2. What\'s the problem?') }}</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3" role="radiogroup" aria-labelledby="category-label">
                @foreach (config('wastewise.report_categories') as $value => $category)
                    <label class="choice">
                        <input type="radio" name="category" value="{{ $value }}" required @checked(old('category') === $value)>
                        <x-icon :name="$category['icon']" /> {{ __($category['label']) }}
                    </label>
                @endforeach
            </div>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </section>

        <section class="space-y-4">
            <h2 class="label mb-0">{{ __('3. Where is it?') }}</h2>
            <div class="grid grid-cols-[7rem_1fr] gap-3">
                <x-field name="block_number" :label="__('Block')">
                    <select id="block_number" name="block_number" required class="input">
                        @foreach (config('wastewise.blocks') as $block)
                            <option value="{{ $block }}" @selected((int) old('block_number', $defaultBlock) === $block)>{{ $block }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="location_detail" :label="__('Landmark')" optional>
                    <input id="location_detail" name="location_detail" value="{{ old('location_detail') }}" maxlength="120" placeholder="{{ __('e.g. next to the playground') }}" class="input">
                </x-field>
            </div>
        </section>

        <x-field name="description" :label="__('4. Anything the crew should know?')" :hint="__('A few words is enough.')">
            <textarea id="description" name="description" rows="3" required minlength="5" maxlength="1000" placeholder="{{ __('e.g. Bags of rubbish left beside the bin since Monday') }}" class="input" @error('description') aria-invalid="true" @enderror>{{ old('description') }}</textarea>
        </x-field>

        {{-- Sticky on phones so the button is always within thumb reach --}}
        <div class="pb-safe fixed inset-x-0 bottom-0 z-20 border-t border-neutral-200 bg-surface p-3 lg:static lg:border-0 lg:bg-transparent lg:p-0">
            <button type="submit" class="btn btn-primary btn-block lg:w-auto lg:px-8">{{ __('Send report') }} <x-icon name="arrow-right" /></button>
        </div>
    </form>
</x-app-layout>
