<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return view('courses.list', ['courses' => $this->visibleCourses($request)->latest('id')->get()]);
    }
    public function search(Request $request)
    {
        $validated = $request->validate(['search' => 'nullable|string|max:255']);
        $term = trim($validated['search'] ?? '');
        $courses = $this->visibleCourses($request)
            ->when($term !== '', fn ($query) => $query->where('name', 'like', '%'.$term.'%'))
            ->latest('id')->get();
        return response()->json($courses);
    }
    public function create()
    {
        return view('courses.create', ['course' => new Course()]);
    }
    public function store(Request $request)
    {
        $course = $request->user()->courses()->create($request->validate($this->rules()));
        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('courses.detail', compact('course'));
    }
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('courses.edit', compact('course'));
    }
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));
        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
    private function visibleCourses(Request $request)
    {
        return $request->user()->isAdmin() ? Course::query() : $request->user()->courses();
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:9999999999.99',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
