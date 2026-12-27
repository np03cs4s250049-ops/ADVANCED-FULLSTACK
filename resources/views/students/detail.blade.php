<x-layouts.app title="Student details">
    <section class="panel">
        <h1>{{ $student->name }}</h1>
        <dl class="detail-grid">
        <div><dt>ID</dt><dd>{{ $student->id ?? "—" }}</dd></div>
        <div><dt>Name</dt><dd>{{ $student->name ?? "—" }}</dd></div>
        <div><dt>Email</dt><dd>{{ $student->email ?? "—" }}</dd></div>
        <div><dt>Phone</dt><dd>{{ $student->phone ?? "—" }}</dd></div>
        <div><dt>Address</dt><dd>{{ $student->address ?? "—" }}</dd></div>
        <div><dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('d M Y') ?? "—" }}</dd></div>
        <div><dt>Age</dt><dd>{{ $student->age ?? "—" }}</dd></div>
        </dl>
        <div class="actions"><a class="btn secondary" href="{{ route('students.index') }}">Back</a><a class="btn" href="{{ route('students.edit', $student) }}">Edit</a><x-delete-form :action="route('students.destroy', $student)" /></div>
    </section>
</x-layouts.app>
