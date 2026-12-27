<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>
    <p>Manage training courses and student records in one place.</p>
    @auth
    <div class="actions"><a class="btn" href="{{ route('courses.index') }}">Manage courses</a><a class="btn" href="{{ route('students.index') }}">Manage students</a></div>
@else
    <div class="actions"><a class="btn" href="{{ route('login') }}">Sign in</a><a class="btn secondary" href="{{ route('register') }}">Register</a></div>
    @endauth
</x-layouts.app>
