<x-layouts.app title="Edit Course">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 mx-auto w-full max-w-xl">
        <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Course</h1>
        <form method="POST" action="{{ route('courses.update', $course) }}" novalidate>
            @csrf @method('PUT')
            @include('courses._form')
            <div class="flex flex-wrap items-center gap-2"><button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Save course</button><a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed">Cancel</a></div>
        </form>
    </section>
</x-layouts.app>
