{{-- Resident registration. Staff accounts are created by management. --}}
<x-public-layout :title="__('Register')" bare>
    <div class="mx-auto w-full max-w-md px-4 py-12 sm:py-16">
        <h1 class="text-[28px] font-semibold tracking-tight text-neutral-900">{{ __('Register your household') }}</h1>
        <p class="mt-1 text-neutral-500">{{ __('We only ask for what we need to route reports and credit your recycling.') }}</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
            @csrf

            <x-field name="name" :label="__('Your name')" :hint="__('Shown to the cleaning crew and management only. Never shown publicly.')">
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="input" @error('name') aria-invalid="true" @enderror>
            </x-field>

            <div class="grid grid-cols-2 gap-4">
                <x-field name="block_number" :label="__('Block')">
                    <select id="block_number" name="block_number" required class="input" @error('block_number') aria-invalid="true" @enderror>
                        <option value="" disabled @selected(! old('block_number'))>{{ __('Select') }}</option>
                        @foreach (config('wastewise.blocks') as $block)
                            <option value="{{ $block }}" @selected(old('block_number') == $block)>{{ __('Block :block', ['block' => $block]) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="house_number" :label="__('House no.')">
                    <input id="house_number" name="house_number" type="text" value="{{ old('house_number') }}" inputmode="text" maxlength="10" placeholder="{{ __('e.g. 12A') }}" required class="input" @error('house_number') aria-invalid="true" @enderror>
                </x-field>
            </div>

            <x-field name="email" :label="__('Email')">
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="input" @error('email') aria-invalid="true" @enderror>
            </x-field>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="password" :label="__('Password')">
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="input" @error('password') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="password_confirmation" :label="__('Confirm password')">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="input">
                </x-field>
            </div>

            <p class="flex gap-2 rounded-xl bg-neutral-50 p-3.5 text-[13px] text-neutral-600">
                <x-icon name="lock" class="mt-0.5 size-4 text-neutral-400" />
                {{ __('Your household details are only visible to you and community staff. Public impact figures are always anonymous.') }}
            </p>

            <button type="submit" class="btn btn-primary btn-block">{{ __('Create account') }} <x-icon name="arrow-right" /></button>
        </form>

        <p class="mt-6 text-center text-sm text-neutral-500">
            {{ __('Already registered?') }} <a href="{{ route('login') }}" class="link">{{ __('Sign in') }}</a>
        </p>
    </div>
</x-public-layout>
