<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>
    <p>Manage training courses and student records in one place.</p>
    <div class="actions"><a class="btn" href="{{ route('courses.index') }}">Manage courses</a><a class="btn" href="{{ route('students.index') }}">Manage students</a></div>
</x-layouts.app>
