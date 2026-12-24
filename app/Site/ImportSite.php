<?php

namespace App\Site;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/* Copies the first content of the website into this dashboard, once.
   The courses keep their numbers: the reviews, stories and seminars of the website point to them. */
class ImportSite extends Command
{
    protected $signature = 'site:import
        {website : The address of the website, https://…}
        {--only : Hide the other blog posts and categories, for example the demo content}';

    protected $description = 'Copy the courses, mentors and posts of the website into this dashboard';

    private const PICTURES = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif', 'image/gif' => 'gif',
    ];

    private array $skipped = [];

    public function handle(): int
    {
        $website = rtrim($this->argument('website'), '/');
        $content = Http::timeout(30)->get("$website/api/content")->throw()->json();
        $details = collect($content['sections']['categoryDetails'])->keyBy('id');

        DB::transaction(function () use ($content, $details, $website) {
            $this->importCategories(CourseCategory::class, 'course-category', $content['sections']['courseCategories']);
            $this->importCategories(BlogCategory::class, 'blog-category', $content['sections']['blogCategories']);
            foreach ($content['mentors'] as $index => $mentor) {
                $this->importMentor($mentor, $index + 1, $website);
            }
            foreach ($content['courses'] as $index => $course) {
                $about = ($course['details'] ?? []) + ($details[$course['category']] ?? []);
                $this->importCourse($course, $about, $index + 1, $website);
            }
            foreach ($content['posts'] as $index => $post) {
                $this->importPost($post, $index + 1, $website);
            }
            if ($this->option('only')) {
                $this->hideOthers($content);
            }
        });

        foreach ($this->skipped as $name) {
            $this->warn("Already here, not changed: $name");
        }
        $this->info('Done.');

        return self::SUCCESS;
    }

    private function importCategories(string $model, string $type, array $categories): void
    {
        foreach ($categories as $index => $category) {
            // The names are unique: a demo category with this address gets the name of the website
            $item = $model::firstOrNew(['slug' => $category['id']]);
            $item->fill(['name' => $category['name']['bn'], 'is_active' => true, 'display_order' => $index + 1]);
            if ($type === 'course-category') {
                $item->icon = $category['icon'];
            }
            $item->save();
            SiteDetail::store($type, $item->id, ['name_en' => $category['name']['en'], 'icon' => $category['icon']]);
        }
    }

    private function importMentor(array $mentor, int $order, string $website): void
    {
        if ($this->findInstructor($mentor['name']['bn'])) {
            $this->skipped[] = $mentor['name']['en'];
            return;
        }

        $user = $this->addInstructor($mentor['name']['bn'], $mentor['id'], [
            'specialization' => $mentor['role']['bn'],
            'bio' => $mentor['about']['bn'],
            'profile_photo' => $this->copyPicture($mentor['image'], $website),
        ]);
        SiteDetail::store('mentor', $user->id, [
            'show' => 'yes',
            'name_en' => $mentor['name']['en'],
            'role_en' => $mentor['role']['en'],
            'subject' => $mentor['subject']['bn'],
            'subject_en' => $mentor['subject']['en'],
            'about_en' => $mentor['about']['en'],
            'topics' => $this->lines($mentor['topics'], 'bn'),
            'topics_en' => $this->lines($mentor['topics'], 'en'),
            'skills' => implode("\n", $mentor['skills']),
            'color' => $mentor['color'] ?? 'blue',
            'slug' => $mentor['id'],
            'order' => $order,
        ]);
    }

    private function importCourse(array $course, array $about, int $order, string $website): void
    {
        if (Course::whereKey($course['id'])->exists()) {
            $this->skipped[] = "course {$course['id']}, {$course['title']}";
            return;
        }

        $item = new Course([
            'instructor_id' => $this->courseTeacher($course['mentor'])->id,
            'title' => $course['title'],
            'description' => $about['description']['bn'] ?? null,
            'featured_image' => $this->copyPicture($course['image'], $website),
            'visibility' => 'public',
            'public_course' => true,
            'pricing_model' => $course['price'] === 0 ? 'free' : 'paid',
            'regular_price' => $course['price'] === 0 ? null : $course['oldPrice'],
            'sale_price' => $course['price'] === 0 ? null : $course['price'],
            'course_category_id' => CourseCategory::where('slug', $course['category'])->value('id'),
            'tags' => $course['searchWords'] ?? null,
            'objectives' => $this->lines($about['learn'] ?? [], 'bn'),
            'status' => 'published',
            'is_live_course' => $course['type'] === 'live',
        ]);
        $item->id = $course['id'];
        // The website shows the newest course first: a bigger number is a later day
        $item->created_at = now()->startOfDay()->subYear()->addDays($course['addedOrder'] % 300);
        $item->save();

        foreach ($about['modules'] ?? [] as $index => $module) {
            $topic = $item->topics()->create(['title' => $module['title'], 'order' => $index]);
            foreach ($module['lessons'] as $place => $lesson) {
                $topic->lessons()->create(['title' => $lesson, 'video_type' => 'url', 'order' => $place]);
            }
        }

        SiteDetail::store('course', $item->id, [
            'type' => $course['type'],
            'label' => $course['label'] ?? null,
            'short_title' => $course['shortTitle'] ?? null,
            'months' => $course['months'],
            'classes' => $course['classes'],
            'description_en' => $about['description']['en'] ?? null,
            'learn_en' => $this->lines($about['learn'] ?? [], 'en'),
            'tools' => implode("\n", $about['tools'] ?? []),
            'jobs' => $this->lines($about['jobs'] ?? [], 'bn'),
            'jobs_en' => $this->lines($about['jobs'] ?? [], 'en'),
            'video' => $course['video'] ?? null,
            'free_videos' => implode("\n", $course['freeVideos'] ?? []),
            'start_students' => $course['students'],
            'start_rating' => $course['rating'],
            'start_reviews' => $course['reviews'],
            'order' => $order,
        ]);
    }

    private function importPost(array $post, int $order, string $website): void
    {
        if (BlogPost::where('slug', $post['id'])->exists()) {
            $this->skipped[] = "post {$post['id']}";
            return;
        }

        $category = BlogCategory::where('slug', $post['category'])->first();
        $item = BlogPost::create([
            'title' => $post['title']['bn'],
            'slug' => $post['id'],
            'category' => $category->name,
            'blog_category_id' => $category->id,
            'excerpt' => $post['excerpt']['bn'],
            'content' => $this->postHtml($post, 'bn'),
            'featured_image' => $this->copyPicture($post['image'], $website),
            'tags' => array_column($post['tags'], 'bn'),
            'is_published' => true,
            'published_at' => $post['date'] . ' 00:00:00',
            'reading_time_minutes' => $post['minutes'],
        ]);
        SiteDetail::store('post', $item->id, [
            'title_en' => $post['title']['en'],
            'excerpt_en' => $post['excerpt']['en'],
            'content_en' => $this->postHtml($post, 'en'),
            'tags_en' => implode(', ', array_column($post['tags'], 'en')),
            'author' => $post['author'],
            'course' => $post['courseId'],
            'featured' => ($post['isFeatured'] ?? false) ? 'yes' : null,
            'order' => $order,
        ]);
    }

    /* The other way round of PostText.php */
    private function postHtml(array $post, string $language): string
    {
        $text = fn (?array $both) => e($both[$language] ?? '');
        $html = "<p>{$text($post['intro'])}</p>";
        foreach ($post['parts'] as $part) {
            $html .= "\n<h2>{$text($part['title'])}</h2>\n<p>{$text($part['text'])}</p>";
        }
        if ($post['tips'] !== []) {
            $html .= "\n<ul>" . implode('', array_map(fn ($tip) => "<li>{$text($tip)}</li>", $post['tips'])) . '</ul>';
        }
        if (isset($post['quote'])) {
            $html .= "\n<blockquote>{$text($post['quote'])}</blockquote>";
        }
        if (isset($post['ending'])) {
            $html .= "\n<hr>\n<p>{$text($post['ending'])}</p>";
        }
        return $html;
    }

    /* A teacher that is not on the mentors page yet gets an account too */
    private function courseTeacher(array $name): User
    {
        $user = $this->findInstructor($name['bn']);
        if (! $user) {
            $user = $this->addInstructor($name['bn'], Str::slug($name['en']), []);
            SiteDetail::store('mentor', $user->id, ['show' => 'no', 'name_en' => $name['en']]);
        }
        return $user;
    }

    private function findInstructor(string $name): ?User
    {
        return User::where('role', 'instructor')->where('name', $name)->first();
    }

    /* Nobody can sign in with this account until the admin gives it an email address and a password */
    private function addInstructor(string $name, string $id, array $fields): User
    {
        $user = new User($fields + [
            'name' => $name,
            'email' => "$id@mentors.invalid",
            'password' => Str::random(40),
            'role' => 'instructor',
            'is_approved' => true,
        ]);
        $user->email_verified_at = now();
        $user->save();
        $user->assignRole('instructor');

        return $user;
    }

    /* Every picture comes into our storage, because the pages of the dashboard only show pictures from there */
    private function copyPicture(string $address, string $website): string
    {
        $url = Str::startsWith($address, '/') ? $website . $address : $address;
        $name = 'site/' . substr(sha1($address), 0, 20);
        $saved = collect(self::PICTURES)->map(fn ($end) => "$name.$end")
            ->first(fn ($path) => Storage::disk('public')->exists($path));
        if ($saved) {
            return $saved;
        }

        $answer = Http::timeout(30)->retry(2, 1000)->get($url)->throw();
        $type = strtolower(trim(explode(';', $answer->header('Content-Type'))[0]));
        if (! isset(self::PICTURES[$type])) {
            throw new RuntimeException("Not a picture ($type): $url");
        }
        $path = "$name." . self::PICTURES[$type];
        Storage::disk('public')->put($path, $answer->body());

        return $path;
    }

    private function hideOthers(array $content): void
    {
        BlogPost::whereNotIn('slug', array_column($content['posts'], 'id'))->update(['is_published' => false]);
        CourseCategory::whereNotIn('slug', array_column($content['sections']['courseCategories'], 'id'))
            ->update(['is_active' => false]);
        BlogCategory::whereNotIn('slug', array_column($content['sections']['blogCategories'], 'id'))
            ->update(['is_active' => false]);
    }

    private function lines(array $texts, string $language): string
    {
        return implode("\n", array_column($texts, $language));
    }
}
