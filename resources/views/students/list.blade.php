<x-layouts.app title="Students">
    <div class="page-heading"><div><h1>Students</h1><p>Manage students and keep records up to date.</p></div><a class="btn" href="{{ route('students.create') }}">Add Student</a></div>
    <div class="field"><label for="student-search">Search students</label><input type="search" id="student-search" placeholder="Search by name or email" maxlength="255"></div>
    <p id="student-status" role="status" aria-live="polite"></p>
    <div class="panel table-scroll"><table>
        <thead><tr><th scope="col">ID</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Actions</th></tr></thead>
        <tbody id="student-table-body"></tbody>
    </table></div>
    <div id="student-pagination" class="actions pagination">
        <button class="btn secondary" type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button class="btn secondary" type="button" id="student-next" disabled>Next</button>
    </div>
    @push('scripts')
    <script src="{{ asset('js/records.js') }}"></script>
    <script>setupRecords({type: 'student', endpoint: @json(route('students.data')), base: @json(route('students.index'))});</script>
    @endpush
</x-layouts.app>
