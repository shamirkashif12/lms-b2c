<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Lecture $lecture)
    {
        abort_unless($lecture->course->created_by === auth()->id(), 403);

        return view('manager.quiz.index', [
            'lecture' => $lecture,
            'questions' => $lecture->questions()->with('options')->get(),
        ]);
    }

    public function store(Request $request, Lecture $lecture): RedirectResponse
    {
        abort_unless($lecture->course->created_by === auth()->id(), 403);

        $data = $request->validate([
            'question_text' => ['required', 'string'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'correct' => ['required', 'integer', 'between:0,3'],
        ]);

        $question = Question::create([
            'lecture_id' => $lecture->id,
            'question_text' => $data['question_text'],
        ]);

        foreach ($data['options'] as $index => $text) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct' => $index === (int) $data['correct'],
            ]);
        }

        return back()->with('success', 'Question added successfully.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        abort_unless($question->lecture->course->created_by === auth()->id(), 403);
        $lecture = $question->lecture;
        $question->delete();

        return to_route('manager.quiz.index', $lecture)->with('success', 'Question removed.');
    }

    public function autoGenerate(Lecture $lecture): RedirectResponse
    {
        abort_unless($lecture->course->created_by === auth()->id(), 403);

        $existing = $lecture->questions()->count();
        if ($existing >= 10) {
            return back()->with('success', 'Lecture already has 10+ questions.');
        }

        for ($q = $existing + 1; $q <= 10; $q++) {
            $question = Question::create([
                'lecture_id' => $lecture->id,
                'question_text' => "{$lecture->title} - Auto Question {$q}",
            ]);

            $options = [
                'Recommended approach',
                'Half-correct approach',
                'Incorrect assumption',
                'Unrelated choice',
            ];
            foreach ($options as $index => $text) {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $text,
                    'is_correct' => $index === 0,
                ]);
            }
        }

        return back()->with('success', 'Auto-generated questions up to 10 MCQs.');
    }
}
