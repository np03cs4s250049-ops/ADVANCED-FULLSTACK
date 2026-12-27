<x-layouts.app title="Course details">
    <section class="panel">
        <h1>{{ $course->name }}</h1>
        <dl class="detail-grid">
        <div><dt>ID</dt><dd>{{ $course->id ?? "—" }}</dd></div>
        <div><dt>Name</dt><dd>{{ $course->name ?? "—" }}</dd></div>
        <div><dt>Duration</dt><dd>{{ $course->duration ?? "—" }}</dd></div>
        <div><dt>Fee</dt><dd>{{ $course->fee ?? "—" }}</dd></div>
        <div><dt>Difficulty</dt><dd>{{ $course->difficulty ?? "—" }}</dd></div>
        <div><dt>Description</dt><dd>{{ $course->description ?? "—" }}</dd></div>
        <div><dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' ?? "—" }}</dd></div>
        </dl>
        <div class="actions"><a class="btn secondary" href="{{ route('courses.index') }}">Back</a><a class="btn" href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" /></div>
    </section>
</x-layouts.app>
