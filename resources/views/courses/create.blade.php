<x-layouts.app title="Add Course">
    <section class="panel form-panel">
        <h1>Add Course</h1>
        <form method="POST" action="{{ route('courses.store') }}" novalidate>
            @csrf 
            @include('courses._form')
            <div class="actions"><button type="submit" class="btn">Save course</button><a href="{{ route('courses.index') }}" class="btn secondary">Cancel</a></div>
        </form>
    </section>
</x-layouts.app>
