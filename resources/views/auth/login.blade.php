{{-- Sign in. When demo mode is on, one-tap demo accounts are listed underneath. --}}
<x-public-layout :title="__('Sign in')" bare>
    <div class="mx-auto w-full max-w-sm px-4 py-12 sm:py-20">
        <h1 class="text-[28px] font-semibold tracking-tight text-neutral-900">{{ __('Welcome back') }}</h1>
        <p class="mt-1 text-neutral-500">{{ __('Sign in to report rubbish and track your recycling.') }}</p>

        <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-field name="email" :label="__('Email')">
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="input" @error('email') aria-invalid="true" @enderror>
            </x-field>
            <x-field name="password" :label="__('Password')">
                <input id="password" name="password" type="password" autocomplete="current-password" required class="input">
            </x-field>
            <label class="flex items-center gap-2.5 text-sm text-neutral-700">
                <input type="checkbox" name="remember" value="1" class="checkbox" checked> {{ __('Keep me signed in') }}
            </label>
            <button type="submit" class="btn btn-primary btn-block">{{ __('Sign in') }}</button>
        </form>

        <p class="mt-6 text-center text-sm text-neutral-500">
            {{ __('New here?') }} <a href="{{ route('register') }}" class="link">{{ __('Register your household') }}</a>
        </p>

        @if ($demoAccounts)
            <div class="mt-10 border-t border-neutral-200 pt-6">
                <p class="text-sm font-medium text-neutral-900">{{ __('Try a demo account') }}</p>
                <p class="text-sm text-neutral-500">{{ __('Each role sees a different version of the app.') }}</p>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    @foreach ($demoAccounts as $account)
                        <button type="button" class="btn btn-outline btn-sm justify-start" data-demo-email="{{ $account['email'] }}" data-demo-password="{{ config('wastewise.demo_password') }}">
                            {{ $account['role']->label() }}
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-public-layout>
