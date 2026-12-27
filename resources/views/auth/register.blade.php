<x-layouts.app title="Register">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 mx-auto w-full max-w-xl">
        <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create your account</h1>
        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <x-form-input name="name" label="Name" autocomplete="name" />
            <x-form-input name="email" label="Email" type="email" autocomplete="email" />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
            <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            <div class="flex flex-wrap items-center gap-2"><button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Register</button><a class="font-medium text-blue-700 hover:underline" href="{{ route('login') }}">Already have an account? Sign in</a></div>
        </form>
    </section>
</x-layouts.app>
