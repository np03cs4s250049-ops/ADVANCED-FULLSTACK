<x-layouts.app title="Course details">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $course->name }}</h1>
        <dl class="my-6 grid grid-cols-1 gap-6 md:grid-cols-2">
        <div><dt class="text-sm font-medium text-slate-500">ID</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->id ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Name</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->name ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Duration</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->duration ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Fee</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->fee ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Difficulty</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->difficulty ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Description</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->description ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Active</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $course->is_active ? 'Yes' : 'No' ?? "—" }}</dd></div>
        </dl>
        <div class="flex flex-wrap items-center gap-2"><a class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed" href="{{ route('courses.index') }}">Back</a><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" /></div>
    </section>
</x-layouts.app>
