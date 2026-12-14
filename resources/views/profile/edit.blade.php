<x-app-layout title="Profile">
    <x-page-header title="Profile" description="Your account and household details." />

    <form method="POST" action="{{ route('profile.update') }}" class="grid max-w-3xl gap-6">
        @csrf
        @method('PUT')

        <section class="card">
            <header class="card-header">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$user" size="size-11" />
                    <div>
                        <h2 class="card-title">{{ $user->name }}</h2>
                        <p class="text-xs text-zinc-500">{{ $user->role->label() }}</p>
                    </div>
                </div>
            </header>
            <div class="card-body grid gap-5 sm:grid-cols-2">
                <x-field name="name" label="Name">
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input" @error('name') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="email" label="Email">
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input" @error('email') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="block_number" label="Block" :optional="$user->isStaff()">
                    <select id="block_number" name="block_number" class="input" @unless ($user->isStaff()) required @endunless>
                        <option value="">—</option>
                        @foreach (config('wastewise.blocks') as $block)
                            <option value="{{ $block }}" @selected(old('block_number', $user->block_number) == $block)>Block {{ $block }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="house_number" label="House number" :optional="$user->isStaff()">
                    <input id="house_number" name="house_number" type="text" maxlength="10" value="{{ old('house_number', $user->house_number) }}" class="input" @unless ($user->isStaff()) required @endunless @error('house_number') aria-invalid="true" @enderror>
                </x-field>
            </div>
        </section>

        <section class="card">
            <header class="card-header"><h2 class="card-title">Change password</h2></header>
            <div class="card-body grid gap-5 sm:grid-cols-3">
                <x-field name="current_password" label="Current password">
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input" @error('current_password') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="password" label="New password">
                    <input id="password" name="password" type="password" autocomplete="new-password" class="input" @error('password') aria-invalid="true" @enderror>
                </x-field>
                <x-field name="password_confirmation" label="Confirm new password">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                </x-field>
            </div>
        </section>

        <div class="flex justify-end">
            <button class="btn btn-primary">Save changes</button>
        </div>
    </form>
</x-app-layout>
