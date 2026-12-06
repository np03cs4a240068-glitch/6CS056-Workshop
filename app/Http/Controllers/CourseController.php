<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->is_admin
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('courses.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        // Admins search all courses; normal users only their own
        $query = $user->is_admin ? Course::query() : $user->courses();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->latest()->get());
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Request $request, Course $course)
    {
        $this->authorizeCourse($request, $course);

        return view('courses.detail', ['course' => $course]);
    }

    public function edit(Request $request, Course $course)
    {
        $this->authorizeCourse($request, $course);

        return view('courses.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourse($request, $course);
        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Request $request, Course $course)
    {
        $this->authorizeCourse($request, $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        $user = $request->user();
        abort_unless($user->is_admin || $course->user_id === $user->id, 403);
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
