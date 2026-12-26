<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseLanguage;
use App\Models\CourseTopic;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Assignment;
use App\Models\AssignmentFile;
use App\Models\Enrollment;
use App\Services\FileUploadService;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of courses for instructor.
     */
    public function index(Request $request)
    {
        $courses = $request->user()->courses()
            ->withCount([
                'enrollments as students_count' => fn($q) => $q->whereIn('status', [
                    Enrollment::STATUS_APPROVED,
                    Enrollment::STATUS_COMPLETED,
                ]),
                'bundles as bundles_count',
            ])
            ->withAvg('reviews as average_rating', 'rating')
            ->latest()
            ->paginate(15);

        // Transform to include full featured_image_url
        $courses->getCollection()->transform(function ($c) {
            $c->featured_image_url = $c->featured_image ? asset('storage/' . $c->featured_image) : null;
            return $c;
        });

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Get form metadata for building a course (categories, languages, etc.).
     */
    public function formData(Request $request): JsonResponse
    {
        $categories = CourseCategory::query()
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        $languages = CourseLanguage::query()
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'native_name']);

        return response()->json([
            'success' => true,
            'data' => [
                'categories' => $categories,
                'languages' => $languages,
                'difficulties' => ['beginner', 'intermediate', 'advanced'],
                'visibilities' => ['public', 'private', 'draft'],
                'pricing_models' => ['free', 'paid'],
            ]
        ]);
    }

    /**
     * Display a single course.
     */
    public function show(Request $request, $id)
    {
        $course = $request->user()->courses()
            ->with([
                'topics.lessons:id,course_topic_id,title,duration,is_preview,video_type,video_url,video_path,is_live',
                'topics.quizzes.questions',
                'topics.assignments.files',
                'category:id,name',
                'language:id,name',
                'bundles:id,title,price',
                'bundles.courses:id,title,featured_image',
            ])
            ->withCount([
                'enrollments as students_count' => fn($q) => $q->whereIn('status', [
                    Enrollment::STATUS_APPROVED,
                    Enrollment::STATUS_COMPLETED,
                ]),
                'reviews as reviews_count',
            ])
            ->withAvg('reviews as average_rating', 'rating')
            ->findOrFail($id);

        $course->featured_image_url = $course->featured_image ? asset('storage/' . $course->featured_image) : null;
        $course->intro_video_url = $course->intro_video ? asset('storage/' . $course->intro_video) : null;

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    /**
     * Get full course builder details for editing.
     */
    public function builder(Request $request, $id): JsonResponse
    {
        $course = $request->user()->courses()
            ->with([
                'topics.lessons',
                'topics.quizzes.questions',
                'topics.assignments.files',
                'category:id,name',
                'language:id,name',
            ])
            ->findOrFail($id);

        $course->featured_image_url = $course->featured_image ? asset('storage/' . $course->featured_image) : null;
        $course->intro_video_url = $course->intro_video ? asset('storage/' . $course->intro_video) : null;

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    /**
     * Store a newly created course with curriculum.
     */
    public function store(Request $request, FileUploadService $fileUploadService): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'visibility' => 'nullable|in:public,private,draft',
            'public_course' => 'nullable',
            'max_students' => 'nullable|integer|min:1',
            'difficulty' => 'nullable|in:beginner,intermediate,advanced',
            'pricing_model' => 'required|in:free,paid',
            'regular_price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'schedule_enabled' => 'nullable',
            'schedule_date' => 'nullable|string',
            'course_category_id' => 'nullable|exists:course_categories,id',
            'course_language_id' => 'nullable|exists:course_languages,id',
            'tags' => 'nullable|string',
            'requirements' => 'nullable|string',
            'objectives' => 'nullable|string',
            'status' => 'nullable|in:published,draft,pending',
            'is_live_course' => 'nullable',
            'featured_image' => 'nullable|image|max:5120',
            'intro_video' => 'nullable|file|mimes:mp4,mov,avi,wmv,webm|max:51200',
        ]);

        $categoryModel = null;
        if (!empty($validated['course_category_id'])) {
            $categoryModel = CourseCategory::find($validated['course_category_id']);
        }

        $languageModel = null;
        if (!empty($validated['course_language_id'])) {
            $languageModel = CourseLanguage::find($validated['course_language_id']);
        }

        DB::beginTransaction();

        try {
            $featuredImagePath = null;
            if ($request->hasFile('featured_image')) {
                $featuredImagePath = $fileUploadService->uploadCourseImage($request->file('featured_image'));
            }

            $introVideoPath = null;
            if ($request->hasFile('intro_video')) {
                $introVideoPath = $fileUploadService->uploadIntroVideo($request->file('intro_video'));
            }

            $isPublicCourse = filter_var($request->input('public_course', false), FILTER_VALIDATE_BOOLEAN);
            $scheduleEnabled = filter_var($request->input('schedule_enabled', false), FILTER_VALIDATE_BOOLEAN);
            $isLiveCourse = filter_var($request->input('is_live_course', false), FILTER_VALIDATE_BOOLEAN);

            $course = Course::create([
                'instructor_id' => $user->id,
                'title' => trim($validated['title']),
                'description' => $validated['description'] ?? null,
                'featured_image' => $featuredImagePath,
                'intro_video' => $introVideoPath,
                'visibility' => $validated['visibility'] ?? 'public',
                'public_course' => $isPublicCourse,
                'max_students' => $isPublicCourse ? null : ($validated['max_students'] ?? 20),
                'difficulty' => $validated['difficulty'] ?? 'beginner',
                'pricing_model' => $validated['pricing_model'],
                'regular_price' => $validated['pricing_model'] === 'paid' ? ($validated['regular_price'] ?? 0) : null,
                'sale_price' => $validated['pricing_model'] === 'paid' ? ($validated['sale_price'] ?? null) : null,
                'schedule_enabled' => $scheduleEnabled,
                'schedule_date' => $scheduleEnabled ? ($validated['schedule_date'] ?? null) : null,
                'course_category_id' => $categoryModel?->id,
                'course_language_id' => $languageModel?->id,
                'category' => $categoryModel?->name ?? $request->input('category'),
                'language' => $languageModel?->name ?? $request->input('language'),
                'tags' => $validated['tags'] ?? null,
                'requirements' => $validated['requirements'] ?? null,
                'objectives' => $validated['objectives'] ?? null,
                'status' => ($request->input('status') === 'published' || $request->input('status') === 'active') ? 'pending' : 'draft',
                'is_live_course' => $isLiveCourse,
            ]);

            // Save Topics & Lessons
            $topicsInput = $request->input('topics', []);
            if (is_string($topicsInput)) {
                $topicsInput = json_decode($topicsInput, true) ?? [];
            }

            if (is_array($topicsInput)) {
                $this->saveCurriculum($course, $topicsInput, $request, $fileUploadService);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course created successfully.',
                'data' => $this->formatCourseForResponse($course->fresh(['topics.lessons', 'topics.quizzes', 'topics.assignments'])),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create course: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an existing course with curriculum.
     */
    public function update(Request $request, $id, FileUploadService $fileUploadService): JsonResponse
    {
        $user = $request->user();
        $course = Course::where('instructor_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'visibility' => 'nullable|in:public,private,draft',
            'public_course' => 'nullable',
            'max_students' => 'nullable|integer|min:1',
            'difficulty' => 'nullable|in:beginner,intermediate,advanced',
            'pricing_model' => 'required|in:free,paid',
            'regular_price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'schedule_enabled' => 'nullable',
            'schedule_date' => 'nullable|string',
            'course_category_id' => 'nullable|exists:course_categories,id',
            'course_language_id' => 'nullable|exists:course_languages,id',
            'tags' => 'nullable|string',
            'requirements' => 'nullable|string',
            'objectives' => 'nullable|string',
            'status' => 'nullable|in:published,draft,pending,active',
            'is_live_course' => 'nullable',
            'featured_image' => 'nullable|image|max:5120',
            'intro_video' => 'nullable|file|mimes:mp4,mov,avi,wmv,webm|max:51200',
        ]);

        $categoryModel = null;
        if (!empty($validated['course_category_id'])) {
            $categoryModel = CourseCategory::find($validated['course_category_id']);
        }

        $languageModel = null;
        if (!empty($validated['course_language_id'])) {
            $languageModel = CourseLanguage::find($validated['course_language_id']);
        }

        DB::beginTransaction();

        try {
            $featuredImagePath = $course->featured_image;
            if ($request->hasFile('featured_image')) {
                if ($featuredImagePath) {
                    Storage::disk('public')->delete($featuredImagePath);
                }
                $featuredImagePath = $fileUploadService->uploadCourseImage($request->file('featured_image'));
            }

            $introVideoPath = $course->intro_video;
            if ($request->hasFile('intro_video')) {
                if ($introVideoPath) {
                    Storage::disk('public')->delete($introVideoPath);
                }
                $introVideoPath = $fileUploadService->uploadIntroVideo($request->file('intro_video'));
            }

            $isPublicCourse = filter_var($request->input('public_course', false), FILTER_VALIDATE_BOOLEAN);
            $scheduleEnabled = filter_var($request->input('schedule_enabled', false), FILTER_VALIDATE_BOOLEAN);
            $isLiveCourse = filter_var($request->input('is_live_course', false), FILTER_VALIDATE_BOOLEAN);

            $course->update([
                'title' => trim($validated['title']),
                'description' => $validated['description'] ?? null,
                'featured_image' => $featuredImagePath,
                'intro_video' => $introVideoPath,
                'visibility' => $validated['visibility'] ?? $course->visibility,
                'public_course' => $isPublicCourse,
                'max_students' => $isPublicCourse ? null : ($validated['max_students'] ?? $course->max_students),
                'difficulty' => $validated['difficulty'] ?? $course->difficulty,
                'pricing_model' => $validated['pricing_model'],
                'regular_price' => $validated['pricing_model'] === 'paid' ? ($validated['regular_price'] ?? 0) : null,
                'sale_price' => $validated['pricing_model'] === 'paid' ? ($validated['sale_price'] ?? null) : null,
                'schedule_enabled' => $scheduleEnabled,
                'schedule_date' => $scheduleEnabled ? ($validated['schedule_date'] ?? null) : null,
                'course_category_id' => $categoryModel?->id ?? $course->course_category_id,
                'course_language_id' => $languageModel?->id ?? $course->course_language_id,
                'category' => $categoryModel?->name ?? $request->input('category', $course->category),
                'language' => $languageModel?->name ?? $request->input('language', $course->language),
                'tags' => $validated['tags'] ?? $course->tags,
                'requirements' => $validated['requirements'] ?? $course->requirements,
                'objectives' => $validated['objectives'] ?? $course->objectives,
                'status' => $request->input('status') ? ($request->input('status') === 'published' ? 'pending' : $request->input('status')) : $course->status,
                'is_live_course' => $isLiveCourse,
            ]);

            // Save / Sync Topics & Lessons
            $topicsInput = $request->input('topics', []);
            if (is_string($topicsInput)) {
                $topicsInput = json_decode($topicsInput, true) ?? [];
            }

            if (is_array($topicsInput)) {
                $this->syncCurriculum($course, $topicsInput, $request, $fileUploadService);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully.',
                'data' => $this->formatCourseForResponse($course->fresh(['topics.lessons', 'topics.quizzes', 'topics.assignments'])),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update course: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete course.
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $course = Course::where('instructor_id', $request->user()->id)->findOrFail($id);

        if ($course->featured_image) {
            Storage::disk('public')->delete($course->featured_image);
        }
        if ($course->intro_video) {
            Storage::disk('public')->delete($course->intro_video);
        }

        // Delete all topic lessons and video files
        foreach ($course->topics as $topic) {
            foreach ($topic->lessons as $lesson) {
                if ($lesson->video_path) {
                    Storage::disk('public')->delete($lesson->video_path);
                }
            }
            $topic->lessons()->delete();
            $topic->quizzes()->delete();
            $topic->assignments()->delete();
        }

        $course->topics()->delete();
        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully.',
        ]);
    }

    /**
     * Generate course description using AI.
     */
    public function generateDescription(Request $request, GeminiService $geminiService): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        try {
            $prompt = "Write a comprehensive and engaging course description for a course titled '{$request->title}'. 
                      The description should be structured with HTML tags suitable for a rich text editor.
                      
                      Requirements:
                      1. Structure:
                         - Start with a compelling Introduction (use <p>).
                         - Include a What You Will Learn section with a bulleted list (<ul><li>...</li></ul>).
                         - Include a Target Audience section (use <p>).
                         - End with a Conclusion or call to action (use <p>).
                      2. Formatting:
                         - Use <h2> for section headings.
                         - Use <strong> for emphasis.
                         - Do NOT use markdown code blocks (like ```html ... ```). Return raw HTML only.
                      3. Tone: Professional, encouraging, and informative.
                      4. Length: detailed enough to sell the course (approx. 250-400 words).";

            $description = $geminiService->generateContent($prompt);
            $description = preg_replace('/^```html\s*|\s*```$/', '', trim($description));
            $description = preg_replace('/^```\s*|\s*```$/', '', trim($description));

            return response()->json([
                'success' => true,
                'data' => [
                    'description' => $description,
                ],
                'description' => $description,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate AI description: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper to save curriculum when creating a course.
     */
    private function saveCurriculum(Course $course, array $topicsInput, Request $request, FileUploadService $fileUploadService): void
    {
        foreach ($topicsInput as $topicIndex => $topicData) {
            $topic = CourseTopic::create([
                'course_id' => $course->id,
                'title' => $topicData['title'] ?? 'Section ' . ($topicIndex + 1),
                'description' => $topicData['description'] ?? null,
                'order' => $topicIndex,
            ]);

            // Lessons
            if (isset($topicData['lessons']) && is_array($topicData['lessons'])) {
                foreach ($topicData['lessons'] as $lessonIndex => $lessonData) {
                    $lessonVideoPath = null;
                    $lessonVideoUrl = $lessonData['video_url'] ?? null;
                    $isLiveLesson = ($lessonData['video_type'] ?? 'url') === 'live';

                    if (!$isLiveLesson && ($lessonData['video_type'] ?? 'url') === 'upload') {
                        $simpleKey = "lesson_video_{$topicIndex}_{$lessonIndex}";
                        if ($request->hasFile($simpleKey)) {
                            $lessonVideoPath = $fileUploadService->uploadLessonVideo($request->file($simpleKey));
                        } elseif (!empty($lessonData['video_path'])) {
                            $lessonVideoPath = str_replace(asset('storage/'), '', $lessonData['video_path']);
                        }
                    }

                    Lesson::create([
                        'course_topic_id' => $topic->id,
                        'title' => $lessonData['title'] ?? 'Lesson ' . ($lessonIndex + 1),
                        'description' => $lessonData['description'] ?? null,
                        'video_type' => $lessonData['video_type'] ?? 'url',
                        'video_url' => $isLiveLesson ? null : $lessonVideoUrl,
                        'video_path' => $isLiveLesson ? null : $lessonVideoPath,
                        'duration' => $this->parseDuration($lessonData['duration'] ?? null),
                        'is_preview' => filter_var($lessonData['is_preview'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'is_live' => $isLiveLesson,
                        'order' => $lessonIndex,
                    ]);
                }
            }

            // Quizzes
            if (isset($topicData['quizzes']) && is_array($topicData['quizzes'])) {
                foreach ($topicData['quizzes'] as $quizIndex => $quizData) {
                    $quiz = Quiz::create([
                        'course_topic_id' => $topic->id,
                        'title' => $quizData['title'] ?? 'Quiz',
                        'description' => $quizData['description'] ?? null,
                        'passing_score' => $quizData['passing_score'] ?? 60,
                        'time_limit' => $quizData['time_limit'] ?? null,
                        'order' => $quizIndex,
                    ]);

                    if (isset($quizData['questions']) && is_array($quizData['questions'])) {
                        foreach ($quizData['questions'] as $qIndex => $qData) {
                            $options = $qData['options'] ?? [];
                            if (is_string($options)) {
                                $options = json_decode($options, true) ?? [];
                            }

                            QuizQuestion::create([
                                'quiz_id' => $quiz->id,
                                'question' => $qData['question'] ?? '',
                                'type' => $qData['type'] ?? 'multiple-choice',
                                'options' => $options,
                                'correct_answer' => $qData['correct_answer'] ?? 0,
                                'order' => $qIndex,
                            ]);
                        }
                    }
                }
            }

            // Assignments
            if (isset($topicData['assignments']) && is_array($topicData['assignments'])) {
                foreach ($topicData['assignments'] as $aIndex => $aData) {
                    Assignment::create([
                        'course_topic_id' => $topic->id,
                        'title' => $aData['title'] ?? 'Assignment',
                        'description' => $aData['description'] ?? null,
                        'instructions' => $aData['instructions'] ?? null,
                        'order' => $aIndex,
                    ]);
                }
            }
        }
    }

    /**
     * Helper to sync curriculum when updating course.
     */
    private function syncCurriculum(Course $course, array $topicsInput, Request $request, FileUploadService $fileUploadService): void
    {
        $existingTopicIds = $course->topics->pluck('id')->toArray();
        $requestTopicIds = [];

        foreach ($topicsInput as $topicIndex => $topicData) {
            $topicId = $topicData['id'] ?? null;

            if ($topicId && CourseTopic::where('id', $topicId)->where('course_id', $course->id)->exists()) {
                $topic = CourseTopic::find($topicId);
                $topic->update([
                    'title' => $topicData['title'] ?? '',
                    'description' => $topicData['description'] ?? null,
                    'order' => $topicIndex,
                ]);
            } else {
                $topic = CourseTopic::create([
                    'course_id' => $course->id,
                    'title' => $topicData['title'] ?? '',
                    'description' => $topicData['description'] ?? null,
                    'order' => $topicIndex,
                ]);
            }

            $requestTopicIds[] = $topic->id;

            // Sync Lessons
            $existingLessonIds = $topic->lessons->pluck('id')->toArray();
            $requestLessonIds = [];

            if (isset($topicData['lessons']) && is_array($topicData['lessons'])) {
                foreach ($topicData['lessons'] as $lessonIndex => $lessonData) {
                    $lessonId = $lessonData['id'] ?? null;
                    $lessonVideoPath = null;
                    $lessonVideoUrl = $lessonData['video_url'] ?? null;
                    $isLiveLesson = ($lessonData['video_type'] ?? 'url') === 'live';

                    if (!$isLiveLesson && ($lessonData['video_type'] ?? 'url') === 'upload') {
                        $simpleKey = "lesson_video_{$topicIndex}_{$lessonIndex}";
                        if ($request->hasFile($simpleKey)) {
                            $lessonVideoPath = $fileUploadService->uploadLessonVideo($request->file($simpleKey));
                        } elseif (!empty($lessonData['video_path'])) {
                            $lessonVideoPath = str_replace(asset('storage/'), '', $lessonData['video_path']);
                        }
                    }

                    if ($lessonId && Lesson::where('id', $lessonId)->where('course_topic_id', $topic->id)->exists()) {
                        $lesson = Lesson::find($lessonId);
                        $lesson->update([
                            'title' => $lessonData['title'] ?? '',
                            'description' => $lessonData['description'] ?? null,
                            'video_type' => $lessonData['video_type'] ?? 'url',
                            'video_url' => $isLiveLesson ? null : $lessonVideoUrl,
                            'video_path' => $lessonVideoPath ?? $lesson->video_path,
                            'duration' => $this->parseDuration($lessonData['duration'] ?? null),
                            'is_preview' => filter_var($lessonData['is_preview'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            'is_live' => $isLiveLesson,
                            'order' => $lessonIndex,
                        ]);
                    } else {
                        $lesson = Lesson::create([
                            'course_topic_id' => $topic->id,
                            'title' => $lessonData['title'] ?? '',
                            'description' => $lessonData['description'] ?? null,
                            'video_type' => $lessonData['video_type'] ?? 'url',
                            'video_url' => $isLiveLesson ? null : $lessonVideoUrl,
                            'video_path' => $isLiveLesson ? null : $lessonVideoPath,
                            'duration' => $this->parseDuration($lessonData['duration'] ?? null),
                            'is_preview' => filter_var($lessonData['is_preview'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            'is_live' => $isLiveLesson,
                            'order' => $lessonIndex,
                        ]);
                    }

                    $requestLessonIds[] = $lesson->id;
                }
            }

            $lessonsToDelete = array_diff($existingLessonIds, $requestLessonIds);
            if (!empty($lessonsToDelete)) {
                Lesson::whereIn('id', $lessonsToDelete)->delete();
            }

            // Sync Quizzes
            $existingQuizIds = $topic->quizzes->pluck('id')->toArray();
            $requestQuizIds = [];

            if (isset($topicData['quizzes']) && is_array($topicData['quizzes'])) {
                foreach ($topicData['quizzes'] as $quizIndex => $quizData) {
                    $quizId = $quizData['id'] ?? null;

                    if ($quizId && Quiz::where('id', $quizId)->where('course_topic_id', $topic->id)->exists()) {
                        $quiz = Quiz::find($quizId);
                        $quiz->update([
                            'title' => $quizData['title'] ?? '',
                            'description' => $quizData['description'] ?? null,
                            'passing_score' => $quizData['passing_score'] ?? 60,
                            'time_limit' => $quizData['time_limit'] ?? null,
                            'order' => $quizIndex,
                        ]);
                    } else {
                        $quiz = Quiz::create([
                            'course_topic_id' => $topic->id,
                            'title' => $quizData['title'] ?? '',
                            'description' => $quizData['description'] ?? null,
                            'passing_score' => $quizData['passing_score'] ?? 60,
                            'time_limit' => $quizData['time_limit'] ?? null,
                            'order' => $quizIndex,
                        ]);
                    }

                    $requestQuizIds[] = $quiz->id;

                    // Sync questions
                    if (isset($quizData['questions']) && is_array($quizData['questions'])) {
                        $quiz->questions()->delete();
                        foreach ($quizData['questions'] as $qIndex => $qData) {
                            $options = $qData['options'] ?? [];
                            if (is_string($options)) {
                                $options = json_decode($options, true) ?? [];
                            }

                            QuizQuestion::create([
                                'quiz_id' => $quiz->id,
                                'question' => $qData['question'] ?? '',
                                'type' => $qData['type'] ?? 'multiple-choice',
                                'options' => $options,
                                'correct_answer' => $qData['correct_answer'] ?? 0,
                                'order' => $qIndex,
                            ]);
                        }
                    }
                }
            }

            $quizzesToDelete = array_diff($existingQuizIds, $requestQuizIds);
            if (!empty($quizzesToDelete)) {
                Quiz::whereIn('id', $quizzesToDelete)->delete();
            }

            // Sync Assignments
            $existingAssignmentIds = $topic->assignments->pluck('id')->toArray();
            $requestAssignmentIds = [];

            if (isset($topicData['assignments']) && is_array($topicData['assignments'])) {
                foreach ($topicData['assignments'] as $aIndex => $aData) {
                    $aId = $aData['id'] ?? null;
                    if ($aId && Assignment::where('id', $aId)->where('course_topic_id', $topic->id)->exists()) {
                        $assignment = Assignment::find($aId);
                        $assignment->update([
                            'title' => $aData['title'] ?? '',
                            'description' => $aData['description'] ?? null,
                            'instructions' => $aData['instructions'] ?? null,
                            'order' => $aIndex,
                        ]);
                    } else {
                        $assignment = Assignment::create([
                            'course_topic_id' => $topic->id,
                            'title' => $aData['title'] ?? '',
                            'description' => $aData['description'] ?? null,
                            'instructions' => $aData['instructions'] ?? null,
                            'order' => $aIndex,
                        ]);
                    }
                    $requestAssignmentIds[] = $assignment->id;
                }
            }

            $assignmentsToDelete = array_diff($existingAssignmentIds, $requestAssignmentIds);
            if (!empty($assignmentsToDelete)) {
                Assignment::whereIn('id', $assignmentsToDelete)->delete();
            }
        }

        $topicsToDelete = array_diff($existingTopicIds, $requestTopicIds);
        if (!empty($topicsToDelete)) {
            CourseTopic::whereIn('id', $topicsToDelete)->delete();
        }
    }

    private function formatCourseForResponse(Course $course): array
    {
        return [
            'id' => $course->id,
            'title' => $course->title,
            'slug' => $course->slug,
            'description' => $course->description,
            'featured_image' => $course->featured_image,
            'featured_image_url' => $course->featured_image ? asset('storage/' . $course->featured_image) : null,
            'intro_video' => $course->intro_video,
            'intro_video_url' => $course->intro_video ? asset('storage/' . $course->intro_video) : null,
            'visibility' => $course->visibility,
            'public_course' => (bool) $course->public_course,
            'max_students' => $course->max_students,
            'difficulty' => $course->difficulty,
            'pricing_model' => $course->pricing_model,
            'regular_price' => (float) ($course->regular_price ?? 0),
            'sale_price' => $course->sale_price ? (float) $course->sale_price : null,
            'schedule_enabled' => (bool) $course->schedule_enabled,
            'schedule_date' => $course->schedule_date ? $course->schedule_date->format('Y-m-d H:i:s') : null,
            'course_category_id' => $course->course_category_id,
            'course_language_id' => $course->course_language_id,
            'category' => $course->category,
            'language' => $course->language,
            'tags' => $course->tags,
            'requirements' => $course->requirements,
            'objectives' => $course->objectives,
            'status' => $course->status,
            'is_live_course' => (bool) $course->is_live_course,
            'topics' => $course->topics->map(fn($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'description' => $t->description,
                'order' => $t->order,
                'lessons' => $t->lessons->map(fn($l) => [
                    'id' => $l->id,
                    'title' => $l->title,
                    'description' => $l->description,
                    'video_type' => $l->video_type,
                    'video_url' => $l->video_url,
                    'video_path' => $l->video_path,
                    'video_full_url' => $l->video_path ? asset('storage/' . $l->video_path) : $l->video_url,
                    'duration' => $l->duration,
                    'is_preview' => (bool) $l->is_preview,
                    'is_live' => (bool) $l->is_live,
                    'order' => $l->order,
                ]),
                'quizzes' => $t->quizzes->map(fn($q) => [
                    'id' => $q->id,
                    'title' => $q->title,
                    'description' => $q->description,
                    'passing_score' => $q->passing_score,
                    'time_limit' => $q->time_limit,
                    'order' => $q->order,
                    'questions' => $q->questions->map(fn($qu) => [
                        'id' => $qu->id,
                        'question' => $qu->question,
                        'type' => $qu->type,
                        'options' => $qu->options,
                        'correct_answer' => $qu->correct_answer,
                        'order' => $qu->order,
                    ]),
                ]),
                'assignments' => $t->assignments->map(fn($a) => [
                    'id' => $a->id,
                    'title' => $a->title,
                    'description' => $a->description,
                    'instructions' => $a->instructions,
                    'order' => $a->order,
                ]),
            ]),
        ];
    }

    /**
     * Parse duration into an integer (minutes).
     */
    private function parseDuration($duration): ?int
    {
        if (empty($duration)) {
            return null;
        }
        if (is_numeric($duration)) {
            return (int) $duration;
        }
        if (is_string($duration)) {
            if (str_contains($duration, ':')) {
                $parts = array_map('intval', explode(':', trim($duration)));
                if (count($parts) === 2) {
                    return $parts[0];
                } elseif (count($parts) === 3) {
                    return ($parts[0] * 60) + $parts[1];
                }
            }
            if (preg_match('/\d+/', $duration, $matches)) {
                return (int) $matches[0];
            }
        }
        return null;
    }
}
