@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Top Greeting / Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">{{ __('instructor.student_reviews') }}</h2>
                <span class="eduex-badge-count-pill">{{ $pagination->total }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">{{ __('instructor.manage_reviews_desc') }}</p>
        </div>
    </div>

    <!-- Review Stats KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Average Rating -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-peach p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.average_rating') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="hgi-stroke hgi-star"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1 d-flex align-items-baseline gap-2">
                    <span>{{ number_format($stats['average_rating'], 1) }}</span>
                    <div class="d-flex align-items-center text-warning" style="font-size: 13px;">
                        @for ($s = 1; $s <= 5; $s++)
                            <i class="hgi-stroke hgi-star" style="{{ $s <= round($stats['average_rating']) ? 'fill: #f59e0b; color: #f59e0b;' : 'color: #cbd5e1;' }}"></i>
                        @endfor
                    </div>
                </div>
                <div class="text-muted small" style="font-size: 11.5px;">{{ __('instructor.reviews_count', ['total' => $stats['total_reviews']]) }}</div>
            </div>
        </div>

        <!-- 5 Star Reviews -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-mint p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.five_star_reviews') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="hgi-stroke hgi-award-02"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ $stats['five_star'] }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">
                    {{ $stats['total_reviews'] > 0 ? round(($stats['five_star'] / $stats['total_reviews']) * 100) : 0 }}% of total feedback
                </div>
            </div>
        </div>

        <!-- Total Reviews -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-blue p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_reviews_stat') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="hgi-stroke hgi-bubble-chat"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ $stats['total_reviews'] }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">{{ __('instructor.all_courses') }}</div>
            </div>
        </div>

        <!-- Total Replies -->
        <div class="col-6 col-md-6 col-xl-3">
            <div class="eduex-kpi-card kpi-card-purple p-3 rounded-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="eduex-kpi-label mb-0">{{ __('instructor.total_replies_stat') }}</span>
                    <div class="eduex-kpi-icon-box" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
                        <i class="hgi-stroke hgi-sent"></i>
                    </div>
                </div>
                <div class="eduex-kpi-value mb-1">{{ $stats['total_replies'] }}</div>
                <div class="text-muted small" style="font-size: 11.5px;">{{ __('instructor.your_responses') }}</div>
            </div>
        </div>
    </div>

    <!-- Rating Filter Tab Bar -->
    <div class="eduex-assignment-filter-card mb-4 p-3">
        <div class="d-flex align-items-center gap-2 flex-wrap reviews-filters">
            <button type="button" class="community-tab-item active filter-btn" data-filter="all">
                <span>{{ __('instructor.filter_all') }}</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['total_reviews'] }}</span>
            </button>
            <button type="button" class="community-tab-item filter-btn" data-filter="5">
                <i class="hgi-stroke hgi-star text-warning" style="fill: #f59e0b; font-size: 13px;"></i>
                <span>5 Stars</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['five_star'] }}</span>
            </button>
            <button type="button" class="community-tab-item filter-btn" data-filter="4">
                <i class="hgi-stroke hgi-star text-warning" style="fill: #f59e0b; font-size: 13px;"></i>
                <span>4 Stars</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['four_star'] }}</span>
            </button>
            <button type="button" class="community-tab-item filter-btn" data-filter="3">
                <i class="hgi-stroke hgi-star text-warning" style="fill: #f59e0b; font-size: 13px;"></i>
                <span>3 Stars</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['three_star'] }}</span>
            </button>
            <button type="button" class="community-tab-item filter-btn" data-filter="2">
                <i class="hgi-stroke hgi-star text-warning" style="fill: #f59e0b; font-size: 13px;"></i>
                <span>2 Stars</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['two_star'] }}</span>
            </button>
            <button type="button" class="community-tab-item filter-btn" data-filter="1">
                <i class="hgi-stroke hgi-star text-warning" style="fill: #f59e0b; font-size: 13px;"></i>
                <span>1 Star</span>
                <span class="badge bg-light text-dark rounded-pill ms-1" style="font-size: 11px;">{{ $stats['one_star'] }}</span>
            </button>
        </div>
    </div>

    <!-- Reviews List Container -->
    <div class="reviews-list d-flex flex-column gap-3">
        @forelse($paginatedReviews as $index => $review)
            <div class="review-card-wrapper eduex-card p-4 border" data-rating="{{ $review->rating }}" data-review-id="{{ $review->id }}" style="border-radius: 18px; border-color: rgba(226, 232, 240, 0.9) !important; background: #ffffff;">
                <!-- Review Card Top -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3 pb-3" style="border-bottom: 1px solid #f1f5f9;">
                    <!-- Student Info & Course -->
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="chat-avatar-box" style="width: 46px; height: 46px; font-size: 16px;">
                            @if($review->user && $review->user->profile_photo)
                                <img src="{{ asset('storage/' . $review->user->profile_photo) }}" alt="{{ $review->user->name }}">
                            @else
                                {{ strtoupper(substr($review->user->name ?? 'S', 0, 1)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 15px;">{{ $review->user->name ?? 'Student' }}</h6>
                                <span class="badge bg-light text-secondary rounded-pill font-inter" style="font-size: 10.5px; padding: 2px 8px; border: 1px solid #e2e8f0;">Student</span>
                            </div>
                            <div class="text-truncate" style="max-width: 480px;">
                                <a href="{{ route('courses.show', $review->course->slug ?? $review->course->id) }}" class="text-decoration-none d-inline-flex align-items-center gap-1 text-muted small hover-primary" style="font-size: 12px; font-weight: 500;">
                                    <i class="hgi-stroke hgi-book-open-01 text-primary" style="font-size: 13px;"></i>
                                    <span class="text-truncate">{{ $review->course->title }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Stars & Date -->
                    <div class="text-sm-end flex-shrink-0">
                        <div class="d-inline-flex align-items-center gap-2 bg-light px-2 py-1 rounded-pill mb-1" style="border: 1px solid #f1f5f9;">
                            <div class="d-flex align-items-center gap-1 text-warning" style="font-size: 13px;">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="hgi-stroke hgi-star" style="{{ $i <= $review->rating ? 'fill: #f59e0b; color: #f59e0b;' : 'color: #cbd5e1;' }}"></i>
                                @endfor
                            </div>
                            <span class="fw-bold text-dark" style="font-size: 12px;">{{ number_format($review->rating, 1) }}</span>
                        </div>
                        <div class="text-muted small" style="font-size: 11.5px; font-weight: 500;">
                            <i class="hgi-stroke hgi-time-02 me-1"></i> {{ $review->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <!-- Review Content -->
                <div class="review-content mb-3 text-secondary p-3 rounded-3" style="background: #fafbfc; border: 1px solid #f8fafc; font-size: 14px; line-height: 1.6;">
                    <p class="mb-0 text-dark">{{ $review->comment }}</p>
                </div>

                <!-- Replies Thread Section -->
                @if ($review->replies && $review->replies->count() > 0)
                    <div class="replies-section rounded-3 p-3 mb-3" style="background: #f8fafc; border: 1px dashed #e2e8f0;">
                        <div class="d-flex align-items-center gap-2 mb-2 small fw-bold text-secondary" style="font-size: 12px;">
                            <i class="hgi-stroke hgi-bubble-chat text-primary"></i>
                            <span>{{ $review->replies->count() }} {{ $review->replies->count() == 1 ? __('instructor.reply_label') : __('instructor.replies_label') }}</span>
                        </div>
                        @foreach ($review->replies as $reply)
                            <div class="reply-item py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($reply->is_instructor)
                                            <span class="badge rounded-pill bg-primary text-white" style="font-size: 10px; padding: 2px 8px;">
                                                <i class="hgi-stroke hgi-teacher me-1"></i> {{ __('instructor.instructor_badge') }}
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary text-white" style="font-size: 10px; padding: 2px 8px;">
                                                <i class="hgi-stroke hgi-user me-1"></i> {{ __('instructor.student_badge') }}
                                            </span>
                                        @endif
                                        <span class="fw-semibold text-dark" style="font-size: 12.5px;">{{ $reply->user->name ?? 'User' }}</span>
                                    </div>
                                    <span class="text-muted small" style="font-size: 11px;">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mb-0 text-secondary small ps-1" style="line-height: 1.5; font-size: 13px;">{{ $reply->reply }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Review Actions Footer -->
                <div class="d-flex align-items-center justify-content-between pt-2">
                    <div>
                        @if ($review->hasReplied)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="border-radius: 8px; font-size: 12px;">
                                <i class="hgi-stroke hgi-checkmark-circle-02"></i> {{ __('instructor.you_have_replied') }}
                            </span>
                        @else
                            <button type="button" class="eduex-filter-btn px-3 reply-btn d-inline-flex align-items-center gap-1"
                                data-review-id="{{ $review->id }}" style="height: 36px; border-radius: 10px; font-size: 12.5px;">
                                <i class="hgi-stroke hgi-sent"></i>
                                <span>{{ __('instructor.reply_label') }}</span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Inline Reply Form -->
                @if (!$review->hasReplied)
                    <div class="reply-form-container mt-3 p-3 bg-light rounded-3 border" id="reply-form-{{ $review->id }}" style="display: none; border-radius: 14px;">
                        <form class="reply-form" action="{{ route('instructor.reviews.reply', $review->id) }}" method="POST" data-review-id="{{ $review->id }}" id="reply-form-submit-{{ $review->id }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary mb-1">Reply to {{ $review->user->name ?? 'Student' }}</label>
                                <textarea name="reply" class="form-control eduex-form-input" rows="3" placeholder="{{ __('instructor.write_reply_placeholder', ['name' => $review->user->name ?? 'Student']) }}" style="height: auto; font-size: 13.5px;" required></textarea>
                                @error('reply')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="eduex-reset-btn px-3 cancel-reply-btn" data-review-id="{{ $review->id }}" style="height: 38px; border-radius: 10px;">
                                    {{ __('instructor.cancel_reply') }}
                                </button>
                                <button type="submit" class="eduex-filter-btn px-4 submit-reply-btn" style="height: 38px; border-radius: 10px;">
                                    <i class="hgi-stroke hgi-sent"></i>
                                    <span>{{ __('instructor.send_reply') }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5 px-4 my-3" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px;">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center" 
                     style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #eff6ff); color: var(--eduex-primary, #2563eb);">
                    <i class="hgi-stroke hgi-star" style="font-size: 28px;"></i>
                </div>
                <h5 style="font-weight: 700; color: #1e293b; font-size: 16px;" class="mb-1">{{ __('instructor.no_reviews_title') }}</h5>
                <p class="text-muted mb-0 mx-auto" style="max-width: 380px; font-size: 13.5px; line-height: 1.5;">
                    {{ __('instructor.no_reviews_desc') }}
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($pagination->lastPage > 1)
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-4 mt-4">
            <div class="text-muted small">
                {{ __('instructor.showing_reviews', ['from' => $pagination->from, 'to' => $pagination->to, 'total' => $pagination->total]) }}
            </div>
            <div class="d-flex align-items-center gap-1">
                @if ($pagination->currentPage > 1)
                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination->currentPage - 1]) }}" class="eduex-reset-btn px-3" style="border-radius: 10px; height: 36px;">
                        <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> {{ __('instructor.previous') }}
                    </a>
                @else
                    <button class="eduex-reset-btn px-3 disabled" style="border-radius: 10px; height: 36px; opacity: 0.5;" disabled>
                        <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> {{ __('instructor.previous') }}
                    </button>
                @endif

                @for ($i = max(1, $pagination->currentPage - 2); $i <= min($pagination->lastPage, $pagination->currentPage + 2); $i++)
                    @if ($i == $pagination->currentPage)
                        <span class="eduex-filter-btn px-3" style="border-radius: 10px; height: 36px; min-width: 36px; display: inline-flex; align-items: center; justify-content: center;">{{ $i }}</span>
                    @else
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="eduex-reset-btn px-3" style="border-radius: 10px; height: 36px; min-width: 36px; display: inline-flex; align-items: center; justify-content: center;">{{ $i }}</a>
                    @endif
                @endfor

                @if ($pagination->currentPage < $pagination->lastPage)
                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination->currentPage + 1]) }}" class="eduex-reset-btn px-3" style="border-radius: 10px; height: 36px;">
                        {{ __('instructor.next') }} <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                    </a>
                @else
                    <button class="eduex-reset-btn px-3 disabled" style="border-radius: 10px; height: 36px; opacity: 0.5;" disabled>
                        {{ __('instructor.next') }} <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>
                    </button>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function() {
        'use strict';

        $(document).ready(function() {
            $(document).off('click', '.reply-btn');
            $(document).off('click', '.cancel-reply-btn');

            const togglingFlags = {};

            $(document).on('click', '.reply-btn', function(e) {
                e.preventDefault();
                const $button = $(this);
                const reviewId = $button.attr('data-review-id');

                if (togglingFlags[reviewId]) return false;
                togglingFlags[reviewId] = true;

                const formContainer = $('#reply-form-' + reviewId);
                if (formContainer.length === 0) {
                    togglingFlags[reviewId] = false;
                    return false;
                }

                $('.reply-form-container').each(function() {
                    const otherId = $(this).attr('id').replace('reply-form-', '');
                    if (otherId !== reviewId) $(this).hide();
                });

                if (formContainer.is(':visible')) {
                    formContainer.hide();
                } else {
                    formContainer.slideDown(200);
                    $('html, body').animate({
                        scrollTop: formContainer.offset().top - 120
                    }, 300);
                    setTimeout(function() {
                        formContainer.find('textarea').focus();
                    }, 350);
                }

                setTimeout(function() {
                    togglingFlags[reviewId] = false;
                }, 500);

                return false;
            });

            $(document).on('click', '.cancel-reply-btn', function(e) {
                e.preventDefault();
                const reviewId = $(this).attr('data-review-id');
                const formContainer = $('#reply-form-' + reviewId);
                formContainer.slideUp(200);
                formContainer.find('textarea').val('');
                return false;
            });

            $(document).on('submit', '.reply-form', function() {
                const $submitBtn = $(this).find('button[type="submit"]');
                $submitBtn.prop('disabled', true).html(
                    '<i class="hgi-stroke hgi-loading fa-spin me-1"></i> {{ __('instructor.sending_reply') }}');
            });

            // Filter tab click
            $('.reviews-filters .filter-btn').on('click', function(e) {
                e.preventDefault();
                const filter = $(this).data('filter');
                $('.reviews-filters .filter-btn').removeClass('active');
                $(this).addClass('active');

                if (filter === 'all') {
                    $('.review-card-wrapper').fadeIn(200);
                } else {
                    $('.review-card-wrapper').each(function() {
                        if ($(this).data('rating') == filter) {
                            $(this).fadeIn(200);
                        } else {
                            $(this).fadeOut(200);
                        }
                    });
                }
            });

            const urlParams = new URLSearchParams(window.location.search);
            const ratingFilter = urlParams.get('rating');
            if (ratingFilter) {
                $('.filter-btn').removeClass('active');
                $('.filter-btn[data-filter="' + ratingFilter + '"]').addClass('active').trigger('click');
            }
        });
    })();
</script>
@endpush
