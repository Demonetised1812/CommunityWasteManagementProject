{{-- Account details and password. Residents must keep their household details. --}}
<x-app-layout :title="__('Profile')">
    <x-page-header :title="__('Profile')" :description="__('Your account and household details.')" />

    <form method="POST" action="{{ route('profile.update') }}" class="grid max-w-3xl gap-6">
        @csrf
        @method('PUT')

        <section class="card">
            <header class="card-header">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$user" size="size-11" />
                    <div>
                        <h2 class="card-title">{{ $user->name }}</h2>
                        <p class="text-[13px] text-neutral-500">{{ $user->role->label() }}</p>
                    </div>
                </div>
            </header>
            <div class="p-5 grid gap-5 sm:grid-cols-2">
                <x-field name="name" :label="__('Name')">
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input" @error('name') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="email" :label="__('Email')">
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input" @error('email') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="block_number" :label="__('Block')" :optional="$user->isStaff()">
                    <select id="block_number" name="block_number" class="input" @unless ($user->isStaff()) required @endunless>
                        <option value="">{{ __('None') }}</option>
                        @foreach (config('wastewise.blocks') as $block)
                            <option value="{{ $block }}" @selected(old('block_number', $user->block_number) == $block)>{{ __('Block :block', ['block' => $block]) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="house_number" :label="__('House number')" :optional="$user->isStaff()">
                    <input id="house_number" name="house_number" type="text" maxlength="10" value="{{ old('house_number', $user->house_number) }}" class="input" @unless ($user->isStaff()) required @endunless @error('house_number') aria-invalid="true" @enderror>
                </x-field>
            </div>
        </section>

        <section class="card">
            <header class="card-header"><h2 class="card-title">{{ __('Change password') }}</h2></header>
            <div class="p-5 grid gap-5 sm:grid-cols-3">
                <x-field name="current_password" :label="__('Current password')">
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input" @error('current_password') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="password" :label="__('New password')">
                    <input id="password" name="password" type="password" autocomplete="new-password" class="input" @error('password') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="password_confirmation" :label="__('Confirm new password')">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                </x-field>
            </div>
        </section>

        <div class="flex justify-end">
            <button class="btn btn-primary btn-block sm:w-auto sm:px-7">{{ __('Save changes') }}</button>
        </div>
    </form>

    {{-- Sign out lives here on phones, where there is no sidebar --}}
    <form method="POST" action="{{ route('logout') }}" class="mt-10 max-w-3xl border-t border-neutral-200 pt-6 lg:hidden">
        @csrf
        <button class="btn btn-outline btn-block"><x-icon name="logout" /> {{ __('Sign out') }}</button>
    </form>
</x-app-layout>
