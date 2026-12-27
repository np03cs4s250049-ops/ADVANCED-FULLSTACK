<nav><div class="nav-inner">
    <a class="brand" href="{{ route('home') }}">Training Institute</a>
    <div class="nav-links">
        <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
        <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
    </div>
</div></nav>
