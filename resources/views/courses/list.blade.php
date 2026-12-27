<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Courses</h1><p>Manage courses and keep records up to date.</p></div><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.create') }}">Add Course</a></div>
    <div class="mb-5 space-y-1.5"><label class="block text-sm font-medium text-slate-700" for="course-search">Search courses</label><input class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200 max-w-lg" type="search" id="course-search" placeholder="Search by name" maxlength="255"></div>
    <p class="mb-3 text-sm text-slate-500" id="course-status" role="status" aria-live="polite"></p>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 overflow-x-auto p-0 sm:p-0"><table class="w-full min-w-[650px] text-left text-sm">
        <thead class="bg-slate-100 text-slate-700"><tr class="border-b border-slate-100 hover:bg-slate-50"><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">ID</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Name</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Duration</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Fee</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Difficulty</th><th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Actions</th></tr></thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="border-b border-slate-100 hover:bg-slate-50"><td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td><td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td><td class="whitespace-nowrap px-4 py-3"><div class="flex flex-wrap items-center gap-2"><a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a> <a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a> <x-delete-form :action="route('courses.destroy', $course)" /></div></td></tr>
            @empty
                <tr class="border-b border-slate-100 hover:bg-slate-50"><td class="px-4 py-5 text-slate-500" colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    @push('scripts')
    <script src="{{ asset('js/records.js') }}"></script>
    <script>setupRecords({type: 'course', endpoint: @json(route('courses.search')), base: @json(route('courses.index'))});</script>
    @endpush
</x-layouts.app>
