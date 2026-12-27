<x-layouts.app title="Edit Student">
    <section class="panel form-panel">
        <h1>Edit Student</h1>
        <form method="POST" action="{{ route('students.update', $student) }}" novalidate>
            @csrf @method('PUT')
            @include('students._form')
            <div class="actions"><button type="submit" class="btn">Save student</button><a href="{{ route('students.index') }}" class="btn secondary">Cancel</a></div>
        </form>
    </section>
</x-layouts.app>
