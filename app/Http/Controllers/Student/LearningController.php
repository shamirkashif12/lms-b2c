<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\QuizAttempt;
use App\Models\Result;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    private int $passMark = 60;

    public function dashboard()
    {
        $enrollments = auth()->user()->enrollments()->with('course')->get();
        $recentAttempts = auth()->user()->quizAttempts()->with('lecture.course')->latest()->take(8)->get();

        return view('student.dashboard', compact('enrollments', 'recentAttempts'));
    }

    public function course(Course $course)
    {
        $enrollment = auth()->user()->enrollments()->where('course_id', $course->id)->firstOrFail();
        $lectures = $course->lectures()->with('questions')->get();

        return view('student.learn.course', [
            'course' => $course,
            'lectures' => $lectures,
            'enrollment' => $enrollment,
            'isUnlocked' => fn (Lecture $lecture) => $this->isLectureUnlocked($lecture),
        ]);
    }

    public function lecture(Course $course, Lecture $lecture)
    {
        abort_unless($lecture->course_id === $course->id, 404);
        auth()->user()->enrollments()->where('course_id', $course->id)->firstOrFail();
        abort_unless($this->isLectureUnlocked($lecture), 403, 'Lecture locked.');

        $questions = $lecture->questions()->with('options')->inRandomOrder()->take(10)->get();

        return view('student.learn.lecture', compact('course', 'lecture', 'questions'));
    }

    public function submitQuiz(Request $request, Course $course, Lecture $lecture): RedirectResponse
    {
        abort_unless($lecture->course_id === $course->id, 404);
        auth()->user()->enrollments()->where('course_id', $course->id)->firstOrFail();

        $questionIds = $lecture->questions()->pluck('id')->all();
        $answers = $request->input('answers', []);
        $correct = 0;

        $questions = $lecture->questions()->with('options')->whereIn('id', $questionIds)->get();
        foreach ($questions as $question) {
            $selected = (int) ($answers[$question->id] ?? 0);
            $isCorrect = $question->options->firstWhere('id', $selected)?->is_correct ?? false;
            if ($isCorrect) {
                $correct++;
            }
        }

        $total = max(count($questions), 1);
        $score = (int) round(($correct / $total) * 100);
        $passed = $score >= $this->passMark;

        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'lecture_id' => $lecture->id,
            'score' => $score,
            'passed' => $passed,
            'answers' => $answers,
        ]);

        Result::create([
            'quiz_attempt_id' => $attempt->id,
            'user_id' => auth()->id(),
            'lecture_id' => $lecture->id,
            'score' => $score,
            'passed' => $passed,
        ]);

        $this->syncProgress($course);

        return to_route('student.learn.course', $course)
            ->with('success', $passed ? "Great job! You scored {$score}% and unlocked the next lecture." : "You scored {$score}%. Minimum {$this->passMark}% required. Please retry.")
            ->with('score', $score);
    }

    private function isLectureUnlocked(Lecture $lecture): bool
    {
        if ($lecture->order === 1) {
            return true;
        }

        $previous = $lecture->course->lectures()->where('order', $lecture->order - 1)->first();
        if (! $previous) {
            return true;
        }

        return QuizAttempt::where('user_id', auth()->id())
            ->where('lecture_id', $previous->id)
            ->where('passed', true)
            ->exists();
    }

    private function syncProgress(Course $course): void
    {
        $totalLectures = $course->lectures()->count();
        if ($totalLectures === 0) {
            return;
        }

        $passedCount = QuizAttempt::where('user_id', auth()->id())
            ->whereIn('lecture_id', $course->lectures()->pluck('id'))
            ->where('passed', true)
            ->distinct('lecture_id')
            ->count('lecture_id');

        $progress = (int) round(($passedCount / $totalLectures) * 100);

        auth()->user()->enrollments()->where('course_id', $course->id)->update([
            'progress' => $progress,
            'completed' => $progress >= 100,
        ]);
    }
}
