{{-- The reviews of the student: app/Site/StudentReviewController.php --}}
@extends('layouts.student')

@section('content')
<style>
    .site-review { background: #fff; border: 1px solid #e8e8ed; border-radius: 16px; padding: 24px; }
    .site-review-stars { display: inline-flex; flex-direction: row-reverse; border: 0; padding: 0; margin: 0 0 12px; }
    .site-review-stars input { position: absolute; opacity: 0; }
    .site-review-stars label { font-size: 30px; line-height: 1; padding-right: 6px; color: #d2d2d7; cursor: pointer; margin: 0; }
    .site-review-stars input:checked ~ label, .site-review-stars label:hover, .site-review-stars label:hover ~ label { color: #f5a623; }
    .site-review-stars input:focus-visible + label { outline: 2px solid #1d1d1f; border-radius: 6px; }
</style>
<div class="eduex-mycourses-container">
    <div class="mb-4">
        <h2 class="eduex-greeting-title mb-1">Reviews</h2>
        <p class="eduex-greeting-subtitle mb-0">Your review is shown on the website with your name, after our team has read it.</p>
    </div>

    @if($courses->isEmpty())
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3"><i class="hgi-stroke hgi-star"></i></div>
            <h4 class="empty-title mb-2">You have no course yet</h4>
            <p class="empty-desc mb-0">When you are in a course, you can write your review here.</p>
        </div>
    @endif

    <div class="row g-4">
        @foreach($courses as $course)
            @php $review = $reviews[$course->id] ?? null; @endphp
            <div class="col-lg-6">
                <form method="POST" class="site-review h-100"
                    action="{{ $review ? route('courses.reviews.update', [$course->id, $review->id]) : route('courses.reviews.store', $course->id) }}">
                    @csrf
                    @if($review) @method('PUT') @endif
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h3 class="eduex-card-title mb-0">{{ $course->title }}</h3>
                        @if($review)
                            <span class="badge {{ $review->is_approved ? 'bg-success' : 'bg-secondary' }}">{{ $review->is_approved ? 'On the website' : 'Waiting for approval' }}</span>
                        @endif
                    </div>
                    <fieldset class="site-review-stars">
                        <legend class="visually-hidden">Stars</legend>
                        @foreach([5, 4, 3, 2, 1] as $stars)
                            <input type="radio" name="rating" value="{{ $stars }}" id="stars-{{ $course->id }}-{{ $stars }}" required @checked($review?->rating === $stars)>
                            <label for="stars-{{ $course->id }}-{{ $stars }}" title="{{ $stars }} stars">★</label>
                        @endforeach
                    </fieldset>
                    <label for="comment-{{ $course->id }}" class="visually-hidden">Your review</label>
                    <textarea name="comment" id="comment-{{ $course->id }}" class="form-control mb-3" rows="4" maxlength="1000" required
                        placeholder="What did you like? What did you learn?">{{ $review?->comment }}</textarea>
                    <button type="submit" class="eduex-btn-continue border-0">{{ $review ? 'Save Changes' : 'Send Review' }}</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
