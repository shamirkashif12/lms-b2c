<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lecture;
use App\Models\Option;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['super_admin', 'manager', 'student'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $admin = User::updateOrCreate(['email' => 'admin@lms.test'], ['name' => 'Super Admin', 'password' => Hash::make('password')]);
        $admin->syncRoles(['super_admin']);

        $manager = User::updateOrCreate(['email' => 'manager@lms.test'], ['name' => 'Course Manager', 'password' => Hash::make('password')]);
        $manager->syncRoles(['manager']);

        $students = collect();
        for ($i = 1; $i <= 8; $i++) {
            $student = User::updateOrCreate(['email' => "student{$i}@lms.test"], ['name' => "Student {$i}", 'password' => Hash::make('password')]);
            $student->syncRoles(['student']);
            $students->push($student);
        }

        $categories = collect(['Web Development', 'Data Science', 'UI/UX Design', 'Digital Marketing', 'Business'])
            ->mapWithKeys(fn ($name) => [$name => Category::firstOrCreate(['name' => $name])]);

        $courseBlueprints = [
            ['title' => 'Laravel for Beginners to Advanced', 'category' => 'Web Development', 'price' => 3999, 'lecturer' => 'Ahmed Raza', 'duration' => '10 weeks', 'level' => 'Beginner'],
            ['title' => 'Python Data Analytics Bootcamp', 'category' => 'Data Science', 'price' => 4999, 'lecturer' => 'Sarah Tariq', 'duration' => '12 weeks', 'level' => 'Intermediate'],
            ['title' => 'Figma UI UX Masterclass', 'category' => 'UI/UX Design', 'price' => 3499, 'lecturer' => 'Ali Hassan', 'duration' => '8 weeks', 'level' => 'Beginner'],
            ['title' => 'Performance Marketing Essentials', 'category' => 'Digital Marketing', 'price' => 2999, 'lecturer' => 'Ayesha Noor', 'duration' => '7 weeks', 'level' => 'Intermediate'],
            ['title' => 'Startup Growth Fundamentals', 'category' => 'Business', 'price' => 2799, 'lecturer' => 'Bilal Khan', 'duration' => '6 weeks', 'level' => 'Beginner'],
        ];

        foreach ($courseBlueprints as $idx => $blueprint) {
            $course = Course::updateOrCreate(['title' => $blueprint['title']], [
                'lecturer_name' => $blueprint['lecturer'],
                'description' => 'A premium career-focused course with practical assignments, lecture checkpoints, and guided progress flow for motivated learners.',
                'what_you_learn' => 'You will build practical confidence, understand real-world concepts, and apply structured techniques with lecture-level tests and progression.',
                'price' => $blueprint['price'],
                'duration' => $blueprint['duration'],
                'difficulty_level' => $blueprint['level'],
                'thumbnail' => "https://picsum.photos/seed/advancedlms{$idx}/900/500",
                'category_id' => $categories[$blueprint['category']]->id,
                'created_by' => $manager->id,
            ]);

            $lectureTopics = ['Foundations & Setup', 'Core Concepts', 'Applied Practice', 'Case Study', 'Final Optimization'];

            foreach ($lectureTopics as $order => $topic) {
                $lecture = Lecture::updateOrCreate(['course_id' => $course->id, 'order' => $order + 1], [
                    'title' => $topic,
                    'content' => "This lecture covers {$topic} for {$course->title}. Complete quiz to unlock next lecture.",
                    'scheduled_at' => Carbon::now()->addDays(($idx * 3) + ($order + 1)),
                ]);

                if ($lecture->questions()->count() > 0) {
                    continue;
                }

                for ($q = 1; $q <= 10; $q++) {
                    $question = Question::create(['lecture_id' => $lecture->id, 'question_text' => "{$course->title}: {$topic} - MCQ {$q}"]);
                    $options = ['Best practice aligned answer', 'Partially correct but incomplete', 'Common beginner mistake', 'Unrelated implementation choice'];
                    foreach ($options as $oIndex => $optionText) {
                        Option::create(['question_id' => $question->id, 'option_text' => $optionText, 'is_correct' => $oIndex === 0]);
                    }
                }
            }

            $enrolled = $students->random(rand(3, 6));
            foreach ($enrolled as $student) {
                $enrollment = Enrollment::firstOrCreate(['user_id' => $student->id, 'course_id' => $course->id], ['progress' => 0, 'completed' => false]);
                $passedLectures = rand(1, 3);

                for ($o = 1; $o <= $passedLectures; $o++) {
                    $lecture = $course->lectures()->where('order', $o)->first();
                    if (! $lecture) {
                        continue;
                    }

                    QuizAttempt::firstOrCreate(['user_id' => $student->id, 'lecture_id' => $lecture->id, 'passed' => true], ['score' => rand(70, 95), 'answers' => []]);
                }

                $enrollment->update(['progress' => (int) round(($passedLectures / 5) * 100), 'completed' => $passedLectures >= 5]);
            }
        }
    }
}
