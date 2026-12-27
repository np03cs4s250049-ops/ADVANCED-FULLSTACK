<nav><div class="nav-inner">
    <a class="brand" href="{{ route('home') }}">Training Institute</a>
    <div class="nav-links">
        @auth
            <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
            <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="btn secondary">Log out</button></form>
        @endauth
        @guest
            <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            <a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</div></nav>
