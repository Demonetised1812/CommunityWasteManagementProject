<x-auth-layout title="Sign in">
    <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Welcome back</h1>
    <p class="mt-1.5 text-sm text-zinc-500">Sign in to report waste and track your household's recycling.</p>

    <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf

        <x-field name="email" label="Email">
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="input" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        </x-field>

        <x-field name="password" label="Password">
            <input id="password" name="password" type="password" autocomplete="current-password" required class="input">
        </x-field>

        <label class="flex items-center gap-2 text-sm text-zinc-600">
            <input type="checkbox" name="remember" value="1" class="checkbox"> Keep me signed in
        </label>

        <button type="submit" class="btn btn-primary w-full py-2.5">Sign in <x-icon name="arrow-right" /></button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-500">
        New to {{ config('wastewise.community') }}? <a href="{{ route('register') }}" class="link">Register your household</a>
    </p>

    @if ($demoAccounts)
        <section class="mt-10 rounded-2xl border border-zinc-200 bg-zinc-50/70 p-4" aria-labelledby="demo-accounts">
            <div class="flex items-center justify-between">
                <h2 id="demo-accounts" class="text-sm font-semibold text-zinc-900">Demo accounts</h2>
                <x-demo-pill />
            </div>
            <p class="mt-1 text-xs text-zinc-500">Tap a role to sign in instantly. Password for all: <code class="rounded bg-white px-1 py-0.5 font-mono text-zinc-700 ring-1 ring-zinc-200">{{ config('wastewise.demo_password') }}</code></p>
            <div class="mt-3 grid gap-2">
                @foreach ($demoAccounts as $account)
                    <button type="button" data-demo-email="{{ $account['email'] }}" data-demo-password="{{ config('wastewise.demo_password') }}" class="group flex items-center gap-3 rounded-xl border border-zinc-200 bg-white p-2.5 text-left transition hover:border-brand-300 hover:shadow-card">
                        <span class="icon-tile bg-brand-50 text-brand-700">
                            <x-icon :name="match ($account['role']) { App\Enums\UserRole::Resident => 'home', App\Enums\UserRole::Cleaner => 'bin', App\Enums\UserRole::Verifier => 'scale', default => 'shield' }" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-zinc-900">{{ $account['role']->label() }}</span>
                            <span class="block truncate text-xs text-zinc-500">{{ $account['description'] }}</span>
                        </span>
                        <x-icon name="chevron-right" class="size-4 text-zinc-300 transition group-hover:translate-x-0.5 group-hover:text-brand-600" />
                    </button>
                @endforeach
            </div>
        </section>
    @endif
</x-auth-layout>
