<x-layouts.app title="Add Student">
    <section class="panel form-panel">
        <h1>Add Student</h1>
        <form method="POST" action="{{ route('students.store') }}" novalidate>
            @csrf 
            @include('students._form')
            <div class="actions"><button type="submit" class="btn">Save student</button><a href="{{ route('students.index') }}" class="btn secondary">Cancel</a></div>
        </form>
    </section>
</x-layouts.app>
