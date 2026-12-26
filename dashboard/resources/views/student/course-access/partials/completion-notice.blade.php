<!-- Course Completion Notice -->
<div class="completion-notice-wrapper mb-4">
    <div class="completion-card"
        style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border-radius: 18px; padding: 26px 30px; box-shadow: 0 8px 24px rgba(5, 150, 105, 0.2); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -30px; right: -30px; width: 140px; height: 140px; border-radius: 50%; background: rgba(255, 255, 255, 0.08);"></div>
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="completion-icon" style="width: 52px; height: 52px; border-radius: 14px; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; font-size: 26px; color: #ffffff; flex-shrink: 0;">
                        <i class="hgi-stroke hgi-award-01"></i>
                    </div>
                    <div>
                        <h4 style="color: #ffffff; margin: 0 0 4px 0; font-size: 18px; font-weight: 800;">
                            {{ __('student.congratulations_course_completed') }}
                        </h4>
                        <p style="color: rgba(255, 255, 255, 0.9); margin: 0; font-size: 13px;">
                            {{ __('student.course_completed_desc') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                <a href="{{ route('student.courses.completion', $course->id) }}" class="btn btn-light rounded-pill px-4 py-2"
                    style="font-size: 13px; font-weight: 700; color: #059669; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="hgi-stroke hgi-diploma"></i> {{ __('student.view_certificate') }}
                </a>
            </div>
        </div>
    </div>
</div>
