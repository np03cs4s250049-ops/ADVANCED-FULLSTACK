<x-layouts.app title="Login">
    <section class="panel form-panel">
        <h1>Sign in</h1>
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf
            
            <x-form-input name="email" label="Email" type="email" autocomplete="email" />
            <x-form-input name="password" label="Password" type="password" autocomplete="current-password" />
            
            <div class="actions"><button type="submit" class="btn">Login</button><a href="{{ route('register') }}">Create an account</a></div>
        </form>
    </section>
</x-layouts.app>
