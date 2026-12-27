<x-layouts.app title="Register">
    <section class="panel form-panel">
        <h1>Create your account</h1>
        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <x-form-input name="name" label="Name" autocomplete="name" />
            <x-form-input name="email" label="Email" type="email" autocomplete="email" />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
            <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            <div class="actions"><button type="submit" class="btn">Register</button><a href="{{ route('login') }}">Already have an account? Sign in</a></div>
        </form>
    </section>
</x-layouts.app>
