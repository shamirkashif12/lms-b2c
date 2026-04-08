<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class ManagerDashboardController extends Controller
{
    public function __invoke()
    {
        $courseIds = Course::where('created_by', auth()->id())->pluck('id');

        return view('manager.dashboard', [
            'totalCourses' => $courseIds->count(),
            'totalStudents' => Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id'),
            'revenue' => Enrollment::join('courses', 'courses.id', '=', 'enrollments.course_id')
                ->whereIn('courses.id', $courseIds)
                ->sum('courses.price'),
            'coursePerformance' => Course::whereIn('id', $courseIds)
                ->withCount('enrollments')
                ->with('lectures')
                ->get(),
        ]);
    }
}
