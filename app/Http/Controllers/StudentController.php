<?php
namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.list');
    }
    public function data(Request $request)
    {
        $validated = $request->validate(['search'=>'nullable|string|max:255','page'=>'nullable|integer|min:1']);
        $term = trim($validated['search'] ?? '');
        $page = (int) ($validated['page'] ?? 1);
        $size = 10;
        $query = Student::query()->when($term !== '', function ($query) use ($term) {
            $query->where(function ($query) use ($term) {
                $query->where('name','like','%'.$term.'%')->orWhere('email','like','%'.$term.'%');
            });
        });
        $total = $query->count();
        $last = max(1, (int) ceil($total / $size));
        $page = min($page, $last);
        $students = $query->latest('id')->skip(($page - 1) * $size)->take($size)->get();
        return response()->json(['students'=>$students, 'current_page'=>$page, 'last_page'=>$last, 'total'=>$total]);
    }
    public function create()
    {
        return view('students.create', ['student' => new Student()]);
    }
    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));
        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }
    public function show(Student $student)
    {
        return view('students.detail', compact('student'));
    }
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }
    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));
        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
    }
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students','email')->ignore($student?->id)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
