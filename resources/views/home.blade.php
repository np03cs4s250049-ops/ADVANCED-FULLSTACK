<x-layouts.app title="Home">
    <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Training Institute Management System</h1>
    <p>Manage training courses and student records in one place.</p>
    @auth
    <div class="flex flex-wrap items-center gap-2"><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.index') }}">Manage courses</a><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.index') }}">Manage students</a></div>
@else
    <div class="flex flex-wrap items-center gap-2"><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('login') }}">Sign in</a><a class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed" href="{{ route('register') }}">Register</a></div>
    @endauth
</x-layouts.app>
