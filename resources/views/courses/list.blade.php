<x-layouts.app title="Courses">
    <div class="page-heading"><div><h1>Courses</h1><p>Manage courses and keep records up to date.</p></div><a class="btn" href="{{ route('courses.create') }}">Add Course</a></div>
    <div class="field"><label for="course-search">Search courses</label><input type="search" id="course-search" placeholder="Search by name" maxlength="255"></div>
    <p id="course-status" role="status" aria-live="polite"></p>
    <div class="panel table-scroll"><table>
        <thead><tr><th scope="col">ID</th><th scope="col">Name</th><th scope="col">Duration</th><th scope="col">Fee</th><th scope="col">Difficulty</th><th scope="col">Actions</th></tr></thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr><td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }}</td><td>Rs. {{ number_format($course->fee, 2) }}</td><td>{{ $course->difficulty }}</td><td class="actions"><a href="{{ route('courses.show', $course) }}">View</a> <a href="{{ route('courses.edit', $course) }}">Edit</a> <x-delete-form :action="route('courses.destroy', $course)" /></td></tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    @push('scripts')
    <script src="{{ asset('js/records.js') }}"></script>
    <script>setupRecords({type: 'course', endpoint: @json(route('courses.search')), base: @json(route('courses.index'))});</script>
    @endpush
</x-layouts.app>
