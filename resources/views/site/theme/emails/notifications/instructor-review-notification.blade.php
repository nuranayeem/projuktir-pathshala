{{-- "New review" to a teacher, in the look of our other emails. The one of EduEx has a mistake and was never sent --}}
@php($teacher = $review->course->instructor)
{!! (new App\Site\SiteMail('teacher-review', [
    'name' => $teacher->name, 'email' => $teacher->email, 'language' => 'en',
    'link' => config('website.url').'/instructor/reviews',
    'rows' => ['Course' => $review->course->title, 'Student' => $review->user?->name, 'Rating' => $review->rating.' of 5', 'Review' => $review->comment],
]))->render() !!}
