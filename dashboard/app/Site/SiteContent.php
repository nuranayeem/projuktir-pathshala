<?php

namespace App\Site;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/* The content of the dashboard in the shape of the website. What an item has in it:
   server/src/models in the project of the website. */
class SiteContent
{
    public function get(): array
    {
        $courseCategories = $this->courseCategories();
        $courses = $courseCategories->isEmpty() ? collect() : $this->courses($courseCategories);
        $mentors = $this->mentors();
        $blogCategories = $this->blogCategories();
        $canShowPosts = $courses->isNotEmpty() && $mentors->isNotEmpty() && $blogCategories->isNotEmpty();

        return [
            'courseCategories' => $courseCategories,
            'blogCategories' => $blogCategories,
            'courses' => $courses,
            'mentors' => $mentors,
            // A post shows its author and a course
            'posts' => $canShowPosts ? $this->posts($blogCategories, $courses, $mentors) : [],
        ];
    }

    /* The published courses that everybody may see. The dashboard keeps the time of "Schedule" as it was typed,
       so it is compared with the clock in Bangladesh and not with the one of the server */
    public static function publicCourses(): Builder
    {
        $clock = now(config('website.timezone'))->format('Y-m-d H:i:s');

        return Course::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where(fn ($query) => $query
                ->where('schedule_enabled', false)
                ->orWhereNull('schedule_date')
                ->orWhere('schedule_date', '<=', $clock));
    }

    /* The same clock for the posts */
    private static function publicPosts(): Builder
    {
        return BlogPost::query()
            ->where('is_published', true)
            ->where('published_at', '<=', now(config('website.timezone'))->format('Y-m-d H:i:s'));
    }

    /* The instructors of the mentors page, with their extra fields */
    public static function publicMentors(): Collection
    {
        $details = SiteDetail::allOf('mentor');

        return User::where('role', 'instructor')
            ->where('is_approved', true)
            ->whereNotNull('profile_photo')
            ->orderBy('id')
            ->get()
            ->map(fn ($user) => [$user, $details[$user->id] ?? []])
            ->filter(fn ($item) => ($item[1]['show'] ?? 'yes') === 'yes')
            ->values();
    }

    /* The end of the address: /mentors/hasan */
    public static function mentorId(User $user, array $more): string
    {
        return Str::slug($more['slug'] ?? '') ?: "mentor-{$user->id}";
    }

    private function courseCategories(): Collection
    {
        $details = SiteDetail::allOf('course-category');

        return CourseCategory::where('is_active', true)
            ->orWhereIn('id', self::publicCourses()->select('course_category_id'))
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($category) => [
                'id' => $category->slug,
                'icon' => $category->icon ?: 'fa-solid fa-book-open',
                'name' => $this->both($category->name, $details[$category->id]['name_en'] ?? null),
            ]);
    }

    private function blogCategories(): Collection
    {
        $details = SiteDetail::allOf('blog-category');

        return BlogCategory::where('is_active', true)
            ->orWhereIn('id', self::publicPosts()->select('blog_category_id'))
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($category) => [
                'id' => $category->slug,
                'icon' => $details[$category->id]['icon'] ?? 'fa-solid fa-newspaper',
                'name' => $this->both($category->name, $details[$category->id]['name_en'] ?? null),
            ]);
    }

    private function courses(Collection $categories): Collection
    {
        $details = SiteDetail::allOf('course');
        $mentorDetails = SiteDetail::allOf('mentor');

        $courses = self::publicCourses()
            ->with(['category', 'instructor', 'topics.lessons'])
            ->withCount([
                'reviews',
                'enrollments' => fn ($query) => $query->whereIn('status', ['approved', 'completed']),
            ])
            ->withAvg('reviews', 'rating')
            ->orderBy('id')
            ->get();

        return $this->inOrder($courses, $details)->map(fn ($course) => $this->course(
            $course,
            $details[$course->id] ?? [],
            $mentorDetails[$course->instructor_id] ?? [],
            $categories
        ));
    }

    private function course(Course $course, array $more, array $mentor, Collection $categories): array
    {
        $isFree = $course->pricing_model === 'free';
        $type = $more['type'] ?? ($course->is_live_course ? 'live' : 'video');
        if ($isFree) {
            $type = 'free';
        } elseif ($type === 'free') {
            $type = 'video';
        }

        $oldPrice = $isFree ? 0 : (float) $course->regular_price;
        $lessons = $course->topics->sum(fn ($topic) => $topic->lessons->count());
        $startReviews = (int) ($more['start_reviews'] ?? 0);
        $modules = $course->topics->map(fn ($topic) => [
            'title' => $topic->title,
            'lessons' => $topic->lessons->pluck('title'),
        ]);

        return $this->filled([
            'id' => $course->id,
            'title' => $course->title,
            'shortTitle' => $more['short_title'] ?? $course->title,
            // With "category" EduEx has a text field and a relation of the same name
            'category' => $course->getRelation('category')?->slug ?? $categories->first()['id'],
            'type' => $type,
            'label' => $more['label'] ?? null,
            'image' => $this->file($course->featured_image)
                ?? asset('assets/front/img/home-1/courses/courses-01.jpg'),
            'mentor' => $this->both($course->instructor->name, $mentor['name_en'] ?? null),
            'rating' => $this->rating($course, (float) ($more['start_rating'] ?? 5), $startReviews),
            'reviews' => $startReviews + $course->reviews_count,
            'students' => (int) ($more['start_students'] ?? 0) + $course->enrollments_count,
            'classes' => (int) ($more['classes'] ?? $lessons),
            'months' => (int) ($more['months'] ?? 1),
            'price' => $isFree ? 0 : (float) ($course->sale_price ?? $oldPrice),
            'oldPrice' => $oldPrice,
            'addedOrder' => $course->created_at->timestamp,
            'searchWords' => $course->tags,
            'video' => $this->links($more['video'] ?? null)[0] ?? $this->introVideo($course),
            'freeVideos' => $this->links($more['free_videos'] ?? null),
            'details' => $this->filled([
                'description' => $this->both($this->plain($course->description), $more['description_en'] ?? null),
                'learn' => $this->pairs($course->objectives, $more['learn_en'] ?? null),
                'tools' => $this->lines($more['tools'] ?? null),
                'modules' => $modules->all(),
                'jobs' => $this->pairs($more['jobs'] ?? null, $more['jobs_en'] ?? null),
            ]),
        ]);
    }

    private function mentors(): Collection
    {
        $mentors = self::publicMentors();
        $details = $mentors->mapWithKeys(fn ($item) => [$item[0]->id => $item[1]]);

        return $this->inOrder($mentors->map(fn ($item) => $item[0]), $details)->map(function ($user) use ($details) {
            $more = $details[$user->id];
            $role = $this->both($user->specialization, $more['role_en'] ?? null);

            return [
                'id' => self::mentorId($user, $more),
                'name' => $this->both($user->name, $more['name_en'] ?? null),
                'role' => $role ?? $this->both('মেন্টর', 'Mentor'),
                'subject' => $this->both($more['subject'] ?? null, $more['subject_en'] ?? null)
                    ?? $role
                    ?? $this->both('মেন্টর', 'Mentor'),
                'image' => $this->file($user->profile_photo),
                'color' => $more['color'] ?? 'blue',
                'about' => $this->both($user->bio, $more['about_en'] ?? null) ?? ['bn' => '', 'en' => ''],
                'topics' => $this->pairs($more['topics'] ?? null, $more['topics_en'] ?? null),
                'skills' => $this->lines($more['skills'] ?? null),
            ];
        });
    }

    private function posts(Collection $categories, Collection $courses, Collection $mentors): Collection
    {
        $details = SiteDetail::allOf('post');
        $posts = self::publicPosts()->with('categoryRelation')->orderByDesc('published_at')->get();

        return $this->inOrder($posts, $details)->map(function ($post) use ($details, $categories, $courses, $mentors) {
            $more = $details[$post->id] ?? [];
            $text = new PostText($post->content);
            $english = new PostText($more['content_en'] ?? null);
            $category = $post->categoryRelation?->slug ?? $categories->first()['id'];
            $author = $mentors->firstWhere('id', $more['author'] ?? null)
                ?? $mentors->first(fn ($mentor) => in_array($post->author_name, $mentor['name'], true))
                ?? $mentors->first();
            $course = $courses->firstWhere('id', (int) ($more['course'] ?? 0))
                ?? $courses->firstWhere('category', $category)
                ?? $courses->first();
            $words = preg_split('/\s+/u', $this->plain($post->content));

            return $this->filled([
                'id' => $post->slug,
                'category' => $category,
                'author' => $author['id'],
                'courseId' => $course['id'],
                'date' => $post->published_at->format('Y-m-d'),
                'minutes' => $post->reading_time_minutes ?: max(1, (int) ceil(count($words) / 180)),
                'isFeatured' => isset($more['featured']) ?: null,
                'image' => $this->file($post->featured_image)
                    ?? asset('assets/front/img/inner/news/news-05.jpg'),
                'title' => $this->both($post->title, $more['title_en'] ?? null),
                'excerpt' => $this->both($post->excerpt ?: $post->title, $more['excerpt_en'] ?? null),
                'intro' => $this->both($text->intro ?: ($post->excerpt ?: $post->title), $english->intro),
                'quote' => $this->both($text->quote, $english->quote),
                'ending' => $this->both($text->ending, $english->ending),
            ]) + [
                'parts' => array_map(fn ($part, $index) => [
                    'title' => $this->both($part['title'], $english->parts[$index]['title'] ?? null),
                    'text' => $this->both($part['text'], $english->parts[$index]['text'] ?? null)
                        ?? ['bn' => '', 'en' => ''],
                ], $text->parts, array_keys($text->parts)),
                'tips' => $this->pairList($text->tips, $english->tips),
                'tags' => $this->pairList($post->tags ?? [], $this->split(',', $more['tags_en'] ?? null)),
            ];
        });
    }

    /* The number in "Place in the list" first, the others stay as they are */
    private function inOrder(Collection $items, Collection $details): Collection
    {
        return $items->sortBy(fn ($item) => (float) ($details[$item->id]['order'] ?? PHP_INT_MAX))->values();
    }

    private function rating(Course $course, float $startRating, int $startReviews): float
    {
        $count = $startReviews + $course->reviews_count;
        $rating = $count === 0
            ? $startRating
            : ($startRating * $startReviews + $course->reviews_avg_rating * $course->reviews_count) / $count;

        return round(min(5, max(1, $rating)), 1);
    }

    /* A text in two languages. Without English the first one is in both, without a text: null */
    private function both(?string $text, ?string $english): ?array
    {
        if (blank($text) && blank($english)) {
            return null;
        }
        return ['bn' => blank($text) ? $english : $text, 'en' => blank($english) ? $text : $english];
    }

    private function pairs(?string $text, ?string $english): array
    {
        return $this->pairList($this->lines($text), $this->lines($english));
    }

    private function pairList(array $texts, array $english): array
    {
        return array_map(
            fn ($text, $index) => $this->both($text, $english[$index] ?? null),
            $texts,
            array_keys($texts)
        );
    }

    private function lines(?string $text): array
    {
        return $this->split('\R', $text);
    }

    private function split(string $between, ?string $text): array
    {
        $items = array_map('trim', preg_split("/$between/u", (string) $text));
        return array_values(array_filter($items, 'strlen'));
    }

    private function links(?string $text): array
    {
        $isLink = fn ($line) => (bool) preg_match('#^https?://#i', $line);
        return array_values(array_filter($this->lines($text), $isLink));
    }

    /* The website shows text, not HTML */
    private function plain(?string $html): string
    {
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5);
        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    }

    private function introVideo(Course $course): ?string
    {
        return $course->intro_video ? $this->file($course->intro_video) : null;
    }

    /* The full address of a picture or a video */
    private function file(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        $path = ltrim($path, '/');
        if (Str::startsWith($path, ['assets/', 'storage/'])) {
            return asset($path);
        }
        return url(Storage::disk('public')->url($path));
    }

    /* Without the empty fields. 0 is not empty */
    private function filled(array $fields): array
    {
        return array_filter($fields, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }
}
