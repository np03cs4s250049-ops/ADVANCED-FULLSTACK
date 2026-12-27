<x-layouts.app title="Student details">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $student->name }}</h1>
        <dl class="my-6 grid grid-cols-1 gap-6 md:grid-cols-2">
        <div><dt class="text-sm font-medium text-slate-500">ID</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->id ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Name</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->name ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Email</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->email ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Phone</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->phone ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Address</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->address ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Date of birth</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->date_of_birth?->format('d M Y') ?? "—" }}</dd></div>
        <div><dt class="text-sm font-medium text-slate-500">Age</dt><dd class="mt-1 font-semibold text-slate-900 break-words">{{ $student->age ?? "—" }}</dd></div>
        </dl>
        <div class="flex flex-wrap items-center gap-2"><a class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed" href="{{ route('students.index') }}">Back</a><a class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.edit', $student) }}">Edit</a><x-delete-form :action="route('students.destroy', $student)" /></div>
    </section>
</x-layouts.app>
