<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lecture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    public function index(Course $course)
    {
        abort_unless($course->created_by === auth()->id(), 403);

        return view('manager.lectures.index', [
            'course' => $course,
            'lectures' => $course->lectures()->withCount('questions')->get(),
        ]);
    }

    public function create(Course $course)
    {
        abort_unless($course->created_by === auth()->id(), 403);

        return view('manager.lectures.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->created_by === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $data['course_id'] = $course->id;
        $data['order'] = $course->lectures()->max('order') + 1;

        Lecture::create($data);

        return to_route('manager.lectures.index', $course)->with('success', 'Lecture added successfully.');
    }

    public function edit(Course $course, Lecture $lecture)
    {
        abort_unless($course->created_by === auth()->id() && $lecture->course_id === $course->id, 403);

        return view('manager.lectures.edit', compact('course', 'lecture'));
    }

    public function update(Request $request, Course $course, Lecture $lecture): RedirectResponse
    {
        abort_unless($course->created_by === auth()->id() && $lecture->course_id === $course->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'order' => ['required', 'integer', 'min:1'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $lecture->update($data);

        return to_route('manager.lectures.index', $course)->with('success', 'Lecture updated successfully.');
    }

    public function destroy(Course $course, Lecture $lecture): RedirectResponse
    {
        abort_unless($course->created_by === auth()->id() && $lecture->course_id === $course->id, 403);
        $lecture->delete();

        return back()->with('success', 'Lecture deleted successfully.');
    }
}
