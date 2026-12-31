{{-- The wishlist of the student: app/Site/WishlistController.php. It looks like "My Courses" --}}
@extends('layouts.student')

@section('content')
<div class="eduex-mycourses-container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">Wishlist</h2>
                @if($courses)
                    <span class="eduex-badge-count-pill">{{ count($courses) }}</span>
                @endif
            </div>
            <p class="eduex-greeting-subtitle mb-0">The courses you saved on the website.</p>
        </div>
        <a href="{{ $website }}/courses" class="eduex-browse-btn">
            <i class="hgi-stroke hgi-search-01 me-1"></i> {{ __('student.browse_courses') }}
        </a>
    </div>

    @if(! $courses)
        <div class="eduex-empty-card text-center">
            <div class="empty-icon-circle mb-3"><i class="hgi-stroke hgi-favourite"></i></div>
            @if($courses === null)
                <h4 class="empty-title mb-2">Your wishlist can not be shown right now</h4>
                <p class="empty-desc mb-4">Please try again in a moment.</p>
            @else
                <h4 class="empty-title mb-2">Your wishlist is empty</h4>
                <p class="empty-desc mb-4">Click the heart of a course to find it here again.</p>
                <a href="{{ $website }}/courses" class="eduex-primary-pill-btn">
                    <i class="hgi-stroke hgi-search-01 me-1"></i> {{ __('student.browse_courses') }}
                </a>
            @endif
        </div>
    @else
        <div class="row g-4">
            @foreach($courses as $course)
                @php $link = $website.'/courses/'.$course['id']; @endphp
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="eduex-course-card h-100">
                        <div class="eduex-card-thumb">
                            <a href="{{ $link }}" class="d-block w-100 h-100">
                                <img src="{{ $course['image'] }}" alt="{{ $course['title'] }}" class="thumb-img">
                            </a>
                        </div>
                        <div class="eduex-card-body">
                            <span class="inst-name mb-2">{{ $course['mentor']['en'] ?? '' }}</span>
                            <h3 class="eduex-card-title"><a href="{{ $link }}">{{ $course['title'] }}</a></h3>
                            <div class="mt-auto pt-2">
                                <strong class="fs-5">{{ $course['price'] > 0 ? '৳'.number_format($course['price']) : 'Free' }}</strong>
                                @if($course['oldPrice'] > $course['price'])
                                    <del class="text-secondary ms-1">৳{{ number_format($course['oldPrice']) }}</del>
                                @endif
                            </div>
                            <div class="eduex-card-footer mt-3 pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ $link }}" class="eduex-btn-continue flex-grow-1">View Course</a>
                                <form method="POST" action="{{ route('student.wishlist.remove', $course['id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="eduex-card-circle-btn" title="Remove" aria-label="Remove {{ $course['title'] }}">
                                        <i class="hgi-stroke hgi-delete-02"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
