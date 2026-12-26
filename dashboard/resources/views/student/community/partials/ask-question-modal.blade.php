<div class="modal fade" id="askQuestionModal" tabindex="-1" aria-labelledby="askQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow" style="overflow: hidden;">
            <div class="modal-header px-4 py-3" style="background: linear-gradient(135deg, #ffffff 0%, #fcfbfe 100%); border-bottom: 1px solid #eef2f6;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                        <i class="hgi-stroke hgi-help-circle"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="askQuestionModalLabel" style="font-size: 17px;">{{ __('student.ask_question') }}</h5>
                        <span class="text-muted small">Post a question to the community and get help</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('student.community.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="title" class="form-label small fw-bold text-secondary">{{ __('student.question') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control eduex-form-input" id="title" name="title"
                            placeholder="e.g. How do I properly configure JWT auth in Laravel?" required style="border-radius: 10px;">
                        <small class="text-muted" style="font-size: 11.5px;">Be specific and concise so others understand your question quickly.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-bold text-secondary">{{ __('student.description') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control eduex-form-input" id="description" name="description" rows="5"
                            placeholder="Include relevant background, errors received, and what you've tried so far..."
                            required
                            style="height: auto; border-radius: 10px;"></textarea>
                    </div>

                    <div class="mb-0">
                        <label for="tags" class="form-label small fw-bold text-secondary">{{ __('student.topic') }}</label>
                        <input type="text" class="form-control eduex-form-input" id="tags" name="tags" placeholder="laravel, php, auth, api"
                            style="border-radius: 10px;">
                        <small class="text-muted" style="font-size: 11.5px;">Comma-separated tags (e.g. php, javascript, vue).</small>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid #eef2f6; background: #fafbfc;">
                    <button type="button" class="eduex-reset-btn" data-bs-dismiss="modal" style="border-radius: 10px;">{{ __('student.cancel') }}</button>
                    <button type="submit" class="eduex-filter-btn" style="border-radius: 10px;">
                        <i class="hgi-stroke hgi-sent"></i> <span>{{ __('student.ask_question') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>