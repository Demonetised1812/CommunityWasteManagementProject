<x-auth-layout title="Sign in">
    <h1>Sign in</h1>
    <p class="auth-description">Access your household recycling and waste reports.</p>

    <p class="form-notice" id="login-preview">Sign-in is unavailable in this preview.</p>

    <fieldset class="auth-fields" aria-describedby="login-preview">
        <legend class="sr-only">Sign-in details</legend>
        <label class="field">
            <span>Email</span>
            <input type="email" placeholder="you@example.com" autocomplete="email">
        </label>
        <label class="field">
            <span>Password</span>
            <input type="password" placeholder="Enter your password" autocomplete="current-password">
        </label>
        <button type="button" class="button button-primary" disabled>Sign in</button>
    </fieldset>

    <p class="auth-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
</x-auth-layout>
