<x-auth-layout title="Create an account">
    <h1>Create an account</h1>
    <p class="auth-description">Set up your household profile for Desa Mentari.</p>

    <p class="form-notice" id="register-preview">Registration is unavailable in this preview.</p>

    <fieldset class="auth-fields" aria-describedby="register-preview">
        <legend class="sr-only">New account details</legend>
        <label class="field">
            <span>House number</span>
            <input type="text" placeholder="e.g. A-12">
        </label>
        <label class="field">
            <span>Email</span>
            <input type="email" placeholder="you@example.com" autocomplete="email">
        </label>
        <label class="field">
            <span>Password</span>
            <input type="password" placeholder="Choose a password" autocomplete="new-password">
        </label>
        <button type="button" class="button button-primary" disabled>Create account</button>
    </fieldset>

    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</x-auth-layout>
