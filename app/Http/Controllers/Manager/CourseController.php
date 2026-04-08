<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category', 'lectures'])->where('created_by', auth()->id())->latest()->get();

        return view('manager.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('manager.courses.create', ['categories' => Category::all()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'lecturer_name' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'what_you_learn' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:255'],
            'difficulty_level' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'url'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $data['created_by'] = auth()->id();
        Course::create($data);

        return to_route('manager.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        abort_unless($course->created_by === auth()->id(), 403);

        return view('manager.courses.edit', [
            'course' => $course,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->created_by === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'lecturer_name' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'what_you_learn' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:255'],
            'difficulty_level' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'url'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $course->update($data);

        return to_route('manager.courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        abort_unless($course->created_by === auth()->id(), 403);
        $course->delete();

        return back()->with('success', 'Course deleted successfully.');
    }
}
