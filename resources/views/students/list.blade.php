<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Students</h1><p>Manage students and keep records up to date.</p></div><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.create') }}">Add Student</a></div>
    <div class="mb-5 space-y-1.5"><label class="block text-sm font-medium text-slate-700" for="student-search">Search students</label><input class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200 max-w-lg" type="search" id="student-search" placeholder="Search by name or email" maxlength="255"></div>
    <p class="mb-3 text-sm text-slate-500" id="student-status" role="status" aria-live="polite"></p>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 overflow-x-auto p-0 sm:p-0"><table class="w-full min-w-[650px] text-left text-sm">
        <thead class="bg-slate-100 text-slate-700"><tr class="border-b border-slate-100 hover:bg-slate-50"><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">ID</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Name</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Email</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Phone</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Actions</th></tr></thead>
        <tbody id="student-table-body"></tbody>
    </table></div>
    <div id="student-pagination" class="flex flex-wrap items-center gap-2 mt-5 justify-center">
        <button class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed" type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed" type="button" id="student-next" disabled>Next</button>
    </div>
    @push('scripts')
    <script src="{{ asset('js/records.js') }}"></script>
    <script>setupRecords({type: 'student', endpoint: @json(route('students.data')), base: @json(route('students.index'))});</script>
    @endpush
</x-layouts.app>
