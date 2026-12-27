<nav class="bg-slate-950 text-white"><div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between">
    <a class="text-lg font-bold tracking-tight text-white" href="{{ route('home') }}">Training Institute</a>
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @auth
            <a class="rounded-lg px-3 py-2 font-medium hover:bg-slate-800 {{ request()->routeIs('courses.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}" href="{{ route('courses.index') }}">Courses</a>
            <a class="rounded-lg px-3 py-2 font-medium hover:bg-slate-800 {{ request()->routeIs('students.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}" href="{{ route('students.index') }}">Students</a>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 cursor-pointer hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed">Log out</button></form>
        @endauth
        @guest
            <a class="rounded-lg px-3 py-2 font-medium hover:bg-slate-800 {{ request()->routeIs('login') ? 'bg-slate-800 text-white' : 'text-slate-300' }}" href="{{ route('login') }}">Login</a>
            <a class="rounded-lg px-3 py-2 font-medium hover:bg-slate-800 {{ request()->routeIs('register') ? 'bg-slate-800 text-white' : 'text-slate-300' }}" href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</div></nav>
