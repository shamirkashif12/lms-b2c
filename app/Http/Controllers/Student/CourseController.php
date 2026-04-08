<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('category', 'manager')->withCount('enrollments');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->string('search').'%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        return view('courses.index', [
            'courses' => $query->latest()->paginate(9)->withQueryString(),
            'categories' => Category::all(),
        ]);
    }

    public function show(Course $course)
    {
        $course->load('lectures', 'manager')->loadCount('enrollments');
        $isEnrolled = auth()->check() && auth()->user()->enrollments()->where('course_id', $course->id)->exists();

        return view('courses.show', compact('course', 'isEnrolled'));
    }
}
