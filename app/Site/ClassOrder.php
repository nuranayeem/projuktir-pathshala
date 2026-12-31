<?php

namespace App\Site;

use App\Models\Assignment;
use App\Models\Quiz;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* A module goes: all classes, then the quizzes, then the assignments. That is how the page shows it, but EduEx counts
   each kind from 0 and mixes them: after class 1 came quiz 1, and class 2 stayed locked until quiz 1 was passed.
   Here the quizzes and assignments get higher numbers, only while a student looks. The database stays as it is */
class ClassOrder
{
    private const FIRST_QUIZ = 10000;

    private const FIRST_ASSIGNMENT = 20000;

    private static bool $isStudent = false;

    public static function listen(): void
    {
        Quiz::retrieved(fn (Quiz $quiz) => self::move($quiz, self::FIRST_QUIZ));
        Assignment::retrieved(fn (Assignment $assignment) => self::move($assignment, self::FIRST_ASSIGNMENT));
    }

    public function handle(Request $request, Closure $next): Response
    {
        self::$isStudent = $request->is('student/courses/*', 'api/user/courses/*');
        try {
            return $next($request);
        } finally {
            self::$isStudent = false;
        }
    }

    private static function move(Model $item, int $first): void
    {
        if (self::$isStudent && array_key_exists('order', $item->getAttributes())) {
            $item->order += $first;
            $item->syncOriginalAttribute('order'); // so it is never saved
        }
    }
}
