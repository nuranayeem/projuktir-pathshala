
let currentStep = 1;
let topics = [];
window.quillEditor = null;
let topicSortableInstance = null;
const contentSortableInstances = {};

$(document).ready(function () {
    // Initialize Quill Rich Text Editor first
    if ($('.rich-editor').length) {
        window.quillEditor = new Quill('.rich-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    ['link'],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['image']
                ]
            },
            placeholder: 'Describe your course...'
        });

        if (typeof courseData !== 'undefined' && courseData && courseData.description) {
            quillEditor.root.innerHTML = courseData.description;
        }

        $('.ql-toolbar').hide();

        $('.toolbar-btn').on('click', function (e) {
            e.preventDefault();
            const command = $(this).data('command');
            const value = $(this).data('value');

            if (command) {
                quillEditor.focus();
                if (value) {
                    quillEditor.format(command, value);
                } else {
                    quillEditor.format(command, !quillEditor.getFormat()[command]);
                }
            }
        });

        $('.format-select').on('change', function () {
            const format = $(this).val();
            quillEditor.format('header', format === 'Paragraph' ? false : parseInt(format.replace('Heading ', '')));
        });
    }

    const categorySelectEl = document.getElementById('course_category_id');
    const categoryLabelEl = document.getElementById('category_label');
    const languageSelectEl = document.getElementById('course_language_id');
    const languageLabelEl = document.getElementById('language_label');

    const syncTaxonomyLabels = () => {
        if (categorySelectEl && categoryLabelEl) {
            const selected = categorySelectEl.selectedOptions[0];
            if (selected && selected.value) {
                categoryLabelEl.value = selected.text.trim();
            } else if (selected && !selected.value) {
                categoryLabelEl.value = '';
            }
        }

        if (languageSelectEl && languageLabelEl) {
            const selected = languageSelectEl.selectedOptions[0];
            if (selected && selected.value) {
                languageLabelEl.value = selected.text.trim();
            } else if (selected && !selected.value) {
                languageLabelEl.value = '';
            }
        }
    };

    $(categorySelectEl).on('change', syncTaxonomyLabels);
    $(languageSelectEl).on('change', syncTaxonomyLabels);

    // Helper for jQuery Nice Select initialization
    window.initNiceSelects = function (context) {
        if ($.fn.niceSelect) {
            const $targets = context ? $(context).find('.nice-select-init') : $('.nice-select-init');
            $targets.each(function () {
                const $this = $(this);
                if (!$this.next('.nice-select').length) {
                    $this.niceSelect();
                } else {
                    $this.niceSelect('update');
                }
            });
        }
    };

    // Initialize niceSelect on page load
    initNiceSelects();

    $(document).on('click', '.nice-select', function () {
        $('.builder-card, .form-group, .input-group, .difficulty-picker').removeClass('dropdown-elevated');
        if ($(this).hasClass('open')) {
            $(this).closest('.builder-card, .form-group, .input-group, .difficulty-picker').addClass('dropdown-elevated');
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.nice-select').length) {
            $('.builder-card, .form-group, .input-group, .difficulty-picker').removeClass('dropdown-elevated');
        }
    });

    syncTaxonomyLabels();

    // Initialize course data if editing
    if (typeof courseData !== 'undefined' && courseData) {

        if (categorySelectEl && courseData.course_category_id) {
            categorySelectEl.value = courseData.course_category_id;
        }

        if (languageSelectEl && courseData.course_language_id) {
            languageSelectEl.value = courseData.course_language_id;
        }

        initNiceSelects();

        topics = courseData.topics.map(function (topic) {
            return {
                id: topic.id || Date.now() + Math.random(),
                title: topic.title || '',
                description: topic.description || '',
                lessons: (topic.lessons || []).map(function (lesson) {
                    return {
                        id: lesson.id || Date.now() + Math.random(),
                        title: lesson.title || '',
                        type: 'lesson',
                        description: lesson.description || '',
                        videoType: lesson.videoType || 'url',
                        videoUrl: lesson.videoUrl || '',
                        videoFile: null,
                        videoPath: lesson.videoPath || null,
                        duration: lesson.duration || '',
                        isPreview: lesson.isPreview || false
                    };
                }),
                quizzes: (topic.quizzes || []).map(function (quiz) {
                    return {
                        id: quiz.id || Date.now() + Math.random(),
                        title: quiz.title || '',
                        type: 'quiz',
                        description: quiz.description || '',
                        questions: (quiz.questions || []).map(function (q) {
                            return {
                                id: q.id || Date.now() + Math.random(),
                                question: q.question || '',
                                type: q.type || 'multiple-choice',
                                options: q.options || [],
                                correctAnswer: q.correctAnswer || 0
                            };
                        }),
                        passingScore: quiz.passingScore || 60,
                        timeLimit: quiz.timeLimit || ''
                    };
                }),
                assignments: (topic.assignments || []).map(function (assignment) {
                    return {
                        id: assignment.id || Date.now() + Math.random(),
                        title: assignment.title || '',
                        type: 'assignment',
                        description: assignment.description || '',
                        instructions: assignment.instructions || '',
                        attachments: assignment.attachments || []
                    };
                })
            };
        });

        if (courseData.featured_image) {
            $('#featuredImagePreviewContent').html(`
                <div class="position-relative w-100 h-100 d-flex align-items-center justify-content-center">
                    <img src="${courseData.featured_image}" alt="Featured Image" style="max-height: 180px; border-radius: 10px; object-fit: cover; width: 100%;">
                    <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-2 rounded-pill px-3 py-1 opacity-75">
                        <i class="hgi-stroke hgi-camera-01 me-1"></i> Change
                    </button>
                </div>
            `);
        }

        if (courseData.intro_video) {
            $('#introVideoPreviewContent').html(`
                <div class="p-3 text-center w-100">
                    <div class="dropzone-icon-circle video-circle mb-2"><i class="hgi-stroke hgi-play"></i></div>
                    <span class="fw-bold text-dark d-block">Promotional Video Attached</span>
                    <span class="text-muted small">Click to change video</span>
                </div>
            `);
        }

        if (topics.length > 0) {
            topics.forEach(initialiseTopicItemsFromChildren);
            renderTopics();
        }
    }

    function toggleMaxStudentField() {
        const isChecked = $('#public_course').prop('checked');
        const maxStudentsField = $('#max_students');

        if (isChecked) {
            maxStudentsField.prop('disabled', true);
            maxStudentsField.css('opacity', '0.6');
            maxStudentsField.css('cursor', 'not-allowed');
        } else {
            maxStudentsField.prop('disabled', false);
            maxStudentsField.css('opacity', '1');
            maxStudentsField.css('cursor', 'text');
        }
    }

    toggleMaxStudentField();

    $('#public_course').on('change', toggleMaxStudentField);

    $('#schedule_enabled').on('change', function () {
        const isChecked = $(this).prop('checked');
        const datePicker = $('#schedule-date-picker');

        if (isChecked) {
            datePicker.slideDown(250);
        } else {
            datePicker.slideUp(250);
            $('#schedule_date').val('');
        }
    });

    $('.progress-step, .stepper-step, .mobile-step').on('click', function () {
        const step = $(this).data('step');
        if (step) changeStep(step);
    });

    $('input[name="pricing_model"]').on('change', function () {
        if ($(this).val() === 'paid') {
            $('#pricingFields').slideDown(200);
        } else {
            $('#pricingFields').slideUp(200);
        }
    });

    $('#featuredImage').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#featuredImagePreviewContent').html(`
                    <div class="position-relative w-100 h-100 d-flex align-items-center justify-content-center">
                        <img src="${e.target.result}" alt="Featured Image" style="max-height: 180px; border-radius: 10px; object-fit: cover; width: 100%;">
                        <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-2 rounded-pill px-3 py-1 opacity-75">
                            <i class="hgi-stroke hgi-camera-01 me-1"></i> Change
                        </button>
                    </div>
                `);
                const checkThumb = document.getElementById('check-thumb-status');
                if (checkThumb) checkThumb.innerHTML = '<i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i>';
            };
            reader.readAsDataURL(file);
        }
    });

    $('#introVideo').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
            $('#introVideoPreviewContent').html(`
                <div class="p-3 text-center w-100">
                    <div class="dropzone-icon-circle video-circle mb-2"><i class="hgi-stroke hgi-checkmark-circle-02 text-success"></i></div>
                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 250px; margin: 0 auto;">${file.name}</span>
                    <span class="badge bg-purple-soft text-purple mt-1">${sizeMb} MB · Selected</span>
                </div>
            `);
        }
    });

    $('#courseBuilderForm').on('submit', function (e) {
        e.preventDefault();
        submitForm();
    });

});

function changeStep(step) {
    currentStep = step;
    $('.builder-step').removeClass('active');
    $(`.builder-step[data-step="${step}"]`).addClass('active');
    $('.progress-step, .stepper-step, .mobile-step').removeClass('active');
    $(`.progress-step[data-step="${step}"], .stepper-step[data-step="${step}"], .mobile-step[data-step="${step}"]`).addClass('active');

    if (step === 1) {
        $('.btn-prev').hide();
    } else {
        $('.btn-prev').show();
    }

    if (step === 3) {
        $('.btn-next').html('<i class="hgi-stroke hgi-bookmark-02 me-1"></i> Save as Draft');
        $('.btn-next').attr('onclick', 'submitForm(false)');
        $('#publishBtnTop').show();
    } else {
        $('.btn-next').html('Next Step <i class="hgi-stroke hgi-arrow-right-01 ms-1"></i>');
        $('.btn-next').attr('onclick', 'nextStep()');
    }

    if (typeof initNiceSelects === 'function') {
        initNiceSelects($(`.builder-step[data-step="${step}"]`));
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextStep() {
    if (currentStep < 3) {
        changeStep(currentStep + 1);
    }
}

function previousStep() {
    if (currentStep > 1) {
        changeStep(currentStep - 1);
    }
}

$(document).on('click', '#publishBtn, #publishBtnTop', function () {
    submitForm(true);
});

function submitForm(publish = false) {
    const form = $('#courseBuilderForm')[0];
    const formData = new FormData();

    const csrfToken = $('input[name="_token"]').val();
    formData.append('_token', csrfToken);

    const methodInput = $('input[name="_method"]');
    if (methodInput.length > 0) {
        formData.append('_method', methodInput.val());
    }

    $(form).find('input[type="text"], input[type="number"], input[type="email"], input[type="url"], input[type="datetime-local"], select, textarea, input[type="radio"]:checked').each(function () {
        const name = $(this).attr('name');
        const value = $(this).val();
        if (name && value !== null && value !== undefined) {
            formData.append(name, value);
        }
    });

    const publicCourseCheckbox = $('#public_course');
    formData.append('public_course', publicCourseCheckbox.is(':checked') ? '1' : '0');

    const scheduleEnabledCheckbox = $('#schedule_enabled');
    formData.append('schedule_enabled', scheduleEnabledCheckbox.is(':checked') ? '1' : '0');

    const isLiveCourseCheckbox = $('#is_live_course');
    if (isLiveCourseCheckbox.length > 0) {
        formData.append('is_live_course', isLiveCourseCheckbox.is(':checked') ? '1' : '0');
    }

    const featuredImageInput = document.getElementById('featuredImage');
    if (featuredImageInput && featuredImageInput.files && featuredImageInput.files.length > 0) {
        formData.append('featured_image', featuredImageInput.files[0]);
    }

    const introVideoInput = document.getElementById('introVideo');
    if (introVideoInput && introVideoInput.files && introVideoInput.files.length > 0) {
        formData.append('intro_video', introVideoInput.files[0]);
    }

    if (publish) {
        formData.append('status', 'published');
        formData.append('publish', '1');
    } else {
        formData.append('status', 'draft');
    }

    if (quillEditor) {
        const content = quillEditor.root.innerHTML;
        $('.rich-editor-textarea').val(content);
        formData.append('description', content);
    }

    const topicsData = JSON.stringify(topics);
    formData.append('topics_json', topicsData);

    topics.forEach((topic, topicIndex) => {
        formData.append(`topics[${topicIndex}][title]`, topic.title || '');
        formData.append(`topics[${topicIndex}][description]`, topic.description || '');
        formData.append(`topics[${topicIndex}][order]`, topicIndex);

        if (topic.id) {
            formData.append(`topics[${topicIndex}][id]`, topic.id);
        }

        if (topic.lessons && topic.lessons.length > 0) {
            topic.lessons.forEach((lesson, lessonIndex) => {
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][title]`, lesson.title || '');
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][description]`, lesson.description || '');
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][video_type]`, lesson.videoType || 'url');
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][video_url]`, lesson.videoUrl || '');
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][duration]`, lesson.duration || '');
                const isPreview = lesson.isPreview === true || lesson.isPreview === 'true' || lesson.isPreview === 1 || lesson.isPreview === '1';
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][is_preview]`, isPreview ? '1' : '0');
                formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][order]`, lessonIndex);

                if (lesson.id) {
                    formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][id]`, lesson.id);
                }
                if (lesson.videoPath) {
                    formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][video_path]`, lesson.videoPath);
                }

                if (lesson.videoType === 'upload' && lesson.videoFile && lesson.videoFile.file) {
                    const videoFile = lesson.videoFile.file;
                    if (videoFile instanceof File) {
                        formData.append(`lesson_video_${topicIndex}_${lessonIndex}`, videoFile);
                        formData.append(`topics[${topicIndex}][lessons][${lessonIndex}][video_file]`, videoFile);
                    }
                }
            });
        }

        // Process quizzes
        if (topic.quizzes && topic.quizzes.length > 0) {
            topic.quizzes.forEach((quiz, quizIndex) => {
                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][title]`, quiz.title || '');
                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][description]`, quiz.description || '');
                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][passing_score]`, quiz.passingScore || 60);
                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][time_limit]`, quiz.timeLimit || '');
                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][order]`, quizIndex);

                if (quiz.id) {
                    formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][id]`, quiz.id);
                }

                if (quiz.questions && quiz.questions.length > 0) {
                    quiz.questions.forEach((question, qIndex) => {
                        formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][question]`, question.question || '');
                        formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][type]`, question.type || 'multiple-choice');
                        formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][correct_answer]`, question.correctAnswer || 0);
                        formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][order]`, qIndex);

                        if (question.id) {
                            formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][id]`, question.id);
                        }

                        if (question.options && Array.isArray(question.options)) {
                            question.options.forEach((option, optIndex) => {
                                formData.append(`topics[${topicIndex}][quizzes][${quizIndex}][questions][${qIndex}][options][${optIndex}]`, option || '');
                            });
                        }
                    });
                }
            });
        }

        // Process assignments
        if (topic.assignments && topic.assignments.length > 0) {
            topic.assignments.forEach((assignment, assignmentIndex) => {
                formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][title]`, assignment.title || '');
                formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][description]`, assignment.description || '');
                formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][instructions]`, assignment.instructions || '');
                formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][order]`, assignmentIndex);

                if (assignment.id) {
                    formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][id]`, assignment.id);
                }

                if (assignment.attachments && assignment.attachments.length > 0) {
                    assignment.attachments.forEach((fileObj, fileIndex) => {
                        if (fileObj.id) {
                            formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][existing_files][${fileIndex}][id]`, fileObj.id);
                        }
                        if (fileObj.url) {
                            formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][existing_files][${fileIndex}][url]`, fileObj.url);
                        }
                        if (fileObj.name) {
                            formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][existing_files][${fileIndex}][name]`, fileObj.name);
                        }

                        if (fileObj.file && fileObj.file instanceof File) {
                            const file = fileObj.file;
                            formData.append(`assignment_file_${topicIndex}_${assignmentIndex}_${fileIndex}`, file);
                            formData.append(`topics[${topicIndex}][assignments][${assignmentIndex}][files][]`, file);
                        }
                    });
                }
            });
        }
    });

    const submitBtn = $('.btn-next');
    const publishBtn = $('#publishBtn, #publishBtnTop');
    const originalNextText = submitBtn.html();
    const originalPublishText = publishBtn.first().html();
    const isPublishing = publish;

    // Disable buttons
    submitBtn.prop('disabled', true);
    publishBtn.prop('disabled', true);

    if (isPublishing) {
        publishBtn.html('<span class="spinner-border spinner-border-sm me-1"></span> Submitting...');
    } else {
        submitBtn.html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
    }

    $.ajax({
        url: form.action,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        success: function (response) {
            const successText = isPublishing ? '<i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Submitted for Review!' : '<i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Draft Saved!';
            submitBtn.prop('disabled', false).html(successText);
            publishBtn.prop('disabled', false).html(successText);
            submitBtn.css('background', isPublishing ? '#3b82f6' : '#10b981');

            $('.course-builder-form .alert-danger, .course-builder-form .alert-success').remove();

            const successMessage = isPublishing
                ? 'Course submitted successfully! It is now pending review and will be published once approved.'
                : (response.message || 'Course draft saved successfully!');

            const successHtml = `
                <div class="alert alert-success d-flex align-items-center gap-3 border-0 shadow-sm rounded-4 mb-4 p-3" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0 !important;">
                    <i class="hgi-stroke hgi-${isPublishing ? 'sent' : 'checkmark-circle-02'} fs-4 text-success"></i>
                    <div>
                        <strong class="d-block">Success!</strong>
                        <span class="small">${successMessage}</span>
                    </div>
                </div>
            `;
            $('.course-builder-form').prepend(successHtml);

            $('html, body').animate({ scrollTop: 0 }, 400);

            setTimeout(function () {
                if (response.course && response.course.url) {
                    window.location.href = response.course.url;
                } else {
                    window.location.href = '/instructor/courses';
                }
            }, 2000);
        },
        error: function (xhr) {
            submitBtn.prop('disabled', false).html(originalNextText);
            publishBtn.prop('disabled', false).html(originalPublishText);

            $('.course-builder-form .alert-success, .course-builder-form .alert-danger').remove();

            let errorList = '';
            if (xhr.status === 422 && xhr.responseJSON) {
                const res = xhr.responseJSON;
                if (res.errors) {
                    Object.keys(res.errors).forEach(key => {
                        res.errors[key].forEach(err => {
                            errorList += `<li>${err}</li>`;
                        });
                    });
                } else if (res.message) {
                    errorList += `<li>${res.message}</li>`;
                }
            } else {
                const msg = xhr.responseJSON?.message || 'An unexpected error occurred. Please verify required fields and try again.';
                errorList += `<li>${msg}</li>`;
            }

            const errorHtml = `
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 p-3" style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca !important;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="hgi-stroke hgi-alert-circle fs-5 text-danger"></i>
                        <strong class="small fw-bold">Please resolve the following issues:</strong>
                    </div>
                    <ul class="mb-0 small ps-4">${errorList}</ul>
                </div>
            `;
            $('.course-builder-form').prepend(errorHtml);
            $('html, body').animate({ scrollTop: 0 }, 400);
        }
    });
}

function addTopic() {
    const topicId = Date.now();
    const topic = {
        id: topicId,
        title: 'New Topic',
        description: '',
        lessons: [],
        quizzes: [],
        assignments: [],
        items: []
    };
    topics.push(topic);
    renderTopics();
}

function renderTopics() {
    const container = $('#curriculumContainer');

    const expandedStates = {};
    topics.forEach(topic => {
        const topicCard = $(`.topic-card[data-topic-id="${topic.id}"]`);
        if (topicCard.length) {
            const topicBody = topicCard.find(`.topic-body[data-topic-body="${topic.id}"]`);
            expandedStates[topic.id] = topicBody.is(':visible');
        }
    });

    container.empty();

    Object.keys(contentSortableInstances).forEach(key => {
        const stillExists = topics.some(topic => String(topic.id) === key);
        if (!stillExists) {
            const instance = contentSortableInstances[key];
            if (instance && typeof instance.destroy === 'function') {
                instance.destroy();
            }
            delete contentSortableInstances[key];
        }
    });

    let totalLessonsCount = 0;
    let totalQuizzesCount = 0;
    let totalAssignmentsCount = 0;

    topics.forEach((topic, index) => {
        if (!Array.isArray(topic.items)) {
            topic.items = [];
        }

        const lessonsNum = (topic.lessons || []).length;
        const quizzesNum = (topic.quizzes || []).length;
        const assignmentsNum = (topic.assignments || []).length;

        totalLessonsCount += lessonsNum;
        totalQuizzesCount += quizzesNum;
        totalAssignmentsCount += assignmentsNum;

        const isVisible = expandedStates[topic.id] !== false;

        const topicHtml = `
            <div class="topic-card" data-topic-id="${topic.id}">
                <div class="topic-header">
                    <div class="topic-drag-handle" title="Drag to reorder section">
                        <i class="hgi-stroke hgi-menu-01"></i>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <span class="badge bg-light text-muted border px-2 py-1 small rounded-pill">Section ${index + 1}</span>
                        <input type="text" class="topic-title-input" value="${topic.title}" placeholder="Section / Topic Title" onchange="updateTopic(${topic.id}, 'title', this.value)">
                    </div>
                    <div class="topic-actions">
                        <button type="button" class="topic-action-btn" onclick="copyTopic(${topic.id})" title="Duplicate Topic">
                            <i class="hgi-stroke hgi-copy-01"></i>
                        </button>
                        <button type="button" class="topic-action-btn btn-delete" onclick="deleteTopic(${topic.id})" title="Delete Section">
                            <i class="hgi-stroke hgi-delete-02"></i>
                        </button>
                        <button type="button" class="topic-action-btn" onclick="toggleTopic(${topic.id})" title="Toggle Collapse">
                            <i class="hgi-stroke hgi-${isVisible ? 'arrow-up-01' : 'arrow-down-01'}"></i>
                        </button>
                    </div>
                </div>
                <div class="topic-body" data-topic-body="${topic.id}" style="display: ${isVisible ? 'block' : 'none'};">
                    <div class="topic-description mb-3">
                        <textarea class="form-control form-control-styled" rows="2" placeholder="Optional: Add a brief summary of what is covered in this section..." onchange="updateTopic(${topic.id}, 'description', this.value)">${topic.description || ''}</textarea>
                    </div>
                    <div class="topic-actions-row">
                        <button type="button" class="btn-add-content btn-add-lesson-type" onclick="addLesson(${topic.id})">
                            <i class="hgi-stroke hgi-play"></i> + Lesson
                        </button>
                        <button type="button" class="btn-add-content btn-add-live-type" onclick="addLiveLesson(${topic.id})">
                            <span class="badge-live-pulse me-1">LIVE</span> Live Lesson
                        </button>
                        <button type="button" class="btn-add-content btn-add-quiz-type" onclick="addQuiz(${topic.id})">
                            <i class="hgi-stroke hgi-help-circle"></i> + Quiz
                        </button>
                        <button type="button" class="btn-add-content btn-add-assignment-type" onclick="addAssignment(${topic.id})">
                            <i class="hgi-stroke hgi-task-01"></i> + Assignment
                        </button>
                    </div>
                    <div class="topic-content-list" data-content-list="${topic.id}">
                        <!-- Content items will be rendered here -->
                    </div>
                    <div class="d-flex justify-content-end pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="saveTopic(${topic.id})">
                            <i class="hgi-stroke hgi-tick-02 me-1"></i> Done Section
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.append(topicHtml);

        renderTopicContent(topic.id);
    });

    // Update Badges
    const badgeText = `${topics.length} Section${topics.length === 1 ? '' : 's'} · ${totalLessonsCount} Lesson${totalLessonsCount === 1 ? '' : 's'}` + (totalQuizzesCount > 0 ? ` · ${totalQuizzesCount} Quiz` : '');
    $('#curriculumSummaryBadge').text(badgeText);
    $('#check-curriculum-status').text(`${topics.length} Topics, ${totalLessonsCount} Lessons`);

    initialiseTopicSortable();
}

function updateTopic(topicId, field, value) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        topic[field] = value;
    }
}

function deleteTopic(topicId) {
    topics = topics.filter(t => t.id !== topicId);
    renderTopics();
}

function copyTopic(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        const idMap = {
            lesson: {},
            quiz: {},
            assignment: {}
        };

        const cloneCollection = (collection, typeKey) => {
            return (collection || []).map(item => {
                const newId = Date.now() + Math.random();
                idMap[typeKey][item.id] = newId;
                return {
                    ...item,
                    id: newId,
                    type: typeKey
                };
            });
        };

        const newTopic = {
            id: Date.now(),
            title: `${topic.title} (Copy)`,
            description: topic.description || '',
            lessons: cloneCollection(topic.lessons, 'lesson'),
            quizzes: cloneCollection(topic.quizzes, 'quiz'),
            assignments: cloneCollection(topic.assignments, 'assignment'),
            items: []
        };

        newTopic.items = (topic.items || []).map(ref => {
            const mappedId = idMap[ref.type] ? idMap[ref.type][ref.id] : null;
            if (!mappedId) {
                return null;
            }
            return {
                id: mappedId,
                type: ref.type
            };
        }).filter(Boolean);

        initialiseTopicItemsFromChildren(newTopic);
        topics.push(newTopic);
        renderTopics();
    }
}

function toggleTopic(topicId) {
    $(`.topic-body[data-topic-body="${topicId}"]`).slideToggle(200);
}

function addLesson(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        const lessonId = Date.now();
        topic.lessons.push({
            id: lessonId,
            title: 'New Lesson',
            type: 'lesson',
            description: '',
            videoType: 'url',
            videoUrl: '',
            videoFile: null,
            duration: '',
            isPreview: false,
            isLive: false,
        });
        topic.items.push({ id: lessonId, type: 'lesson' });
        renderTopicContent(topicId);
        setTimeout(() => toggleContentEdit(topicId, lessonId, 'lesson'), 100);
    }
}

function addLiveLesson(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        const lessonId = Date.now();
        topic.lessons.push({
            id: lessonId,
            title: 'New Live Session Lesson',
            type: 'lesson',
            description: '',
            videoType: 'live',
            videoUrl: '',
            videoFile: null,
            duration: '',
            isPreview: false,
            isLive: true,
        });
        topic.items.push({ id: lessonId, type: 'lesson' });
        renderTopicContent(topicId);
        setTimeout(() => toggleContentEdit(topicId, lessonId, 'lesson'), 100);
    }
}

function addQuiz(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        const quizId = Date.now();
        topic.quizzes.push({
            id: quizId,
            title: 'New Assessment Quiz',
            type: 'quiz',
            description: '',
            questions: [],
            passingScore: 60,
            timeLimit: ''
        });
        topic.items.push({ id: quizId, type: 'quiz' });
        renderTopicContent(topicId);
        setTimeout(() => toggleContentEdit(topicId, quizId, 'quiz'), 100);
    }
}

function addAssignment(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        const assignmentId = Date.now();
        topic.assignments.push({
            id: assignmentId,
            title: 'New Practical Assignment',
            type: 'assignment',
            description: '',
            instructions: '',
            attachments: []
        });
        topic.items.push({ id: assignmentId, type: 'assignment' });
        renderTopicContent(topicId);
        setTimeout(() => toggleContentEdit(topicId, assignmentId, 'assignment'), 100);
    }
}

function renderTopicContent(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const container = $(`.topic-content-list[data-content-list="${topicId}"]`);
    container.empty();

    ensureTopicItems(topic);

    topic.items.forEach(itemReference => {
        const item = findTopicItemByReference(topic, itemReference);
        if (!item) {
            return;
        }

        const isLive = item.type === 'lesson' && (item.videoType === 'live' || item.isLive);
        let iconHtml = '<i class="hgi-stroke hgi-play text-primary content-type-icon"></i>';
        if (isLive) {
            iconHtml = '<span class="badge-live-pulse me-1">LIVE</span>';
        } else if (item.type === 'quiz') {
            iconHtml = '<i class="hgi-stroke hgi-help-circle text-warning content-type-icon"></i>';
        } else if (item.type === 'assignment') {
            iconHtml = '<i class="hgi-stroke hgi-task-01 text-purple content-type-icon"></i>';
        }

        const isExpanded = item.expanded || false;

        let optionsHtml = '';
        if (item.type === 'lesson') {
            const videoType = item.videoType || 'url';
            optionsHtml = `
                <div class="content-item-options" style="display: ${isExpanded ? 'block' : 'none'};">
                    <div class="form-group mb-3">
                        <label class="form-label-styled small">Lesson Description</label>
                        <textarea class="form-control form-control-styled" rows="2" placeholder="Explain what students will learn in this video lesson..." onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'description', this.value)">${item.description || ''}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label-styled small">Video Delivery Method</label>
                        <div class="d-flex gap-3 mb-2 flex-wrap">
                            <label class="d-flex align-items-center gap-2 cursor-pointer small fw-semibold text-dark">
                                <input type="radio" name="videoType-${item.id}" value="url" ${videoType === 'url' ? 'checked' : ''} onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'videoType', 'url'); renderTopicContent(${topicId});">
                                <span>External Video URL</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 cursor-pointer small fw-semibold text-dark">
                                <input type="radio" name="videoType-${item.id}" value="upload" ${videoType === 'upload' ? 'checked' : ''} onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'videoType', 'upload'); renderTopicContent(${topicId});">
                                <span>Upload Video File</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 cursor-pointer small fw-semibold text-danger">
                                <input type="radio" name="videoType-${item.id}" value="live" ${videoType === 'live' ? 'checked' : ''} onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'videoType', 'live'); updateContentItem(${topicId}, ${item.id}, 'lesson', 'isLive', true); renderTopicContent(${topicId});">
                                <span>Interactive Live Session</span>
                            </label>
                        </div>
                        ${isLive ? `
                            <div class="p-3 bg-light border border-danger border-opacity-25 rounded-3">
                                <p class="mb-1 text-danger small fw-bold">Live Class Lesson</p>
                                <p class="mb-0 text-muted small">No file upload required. Schedule and host live classes from your <a href="/instructor/live-classes" target="_blank" class="fw-bold text-danger">Live Classes</a> manager.</p>
                            </div>
                        ` : videoType === 'url' ? `
                            <input type="url" class="form-control form-control-styled" placeholder="https://..." value="${item.videoUrl || ''}" onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'videoUrl', this.value)">
                        ` : `
                            <label for="lesson-video-${item.id}" class="media-upload-dropzone p-3 w-100 d-block cursor-pointer mb-0">
                                <input type="file" class="file-upload-input d-none" id="lesson-video-${item.id}" accept="video/*" onchange="handleVideoUpload(${topicId}, ${item.id}, this.files)">
                                <div class="dropzone-empty-state">
                                    <div class="dropzone-icon-circle video-circle mb-1"><i class="hgi-stroke hgi-video-01"></i></div>
                                    <span class="fw-semibold text-dark d-block small">Click to upload lesson video</span>
                                    <span class="text-muted" style="font-size: 11px;">MP4, MOV, WEBM (Max 500MB)</span>
                                    ${item.videoFile ? `<div class="mt-2 text-primary fw-bold small">${item.videoFile.name}</div>` : (item.videoPath ? `<div class="mt-2 text-success fw-bold small"><i class="hgi-stroke hgi-checkmark-circle-02 me-1"></i> Video file uploaded</div>` : '')}
                                </div>
                            </label>
                        `}
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label-styled small">Duration (Minutes)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="hgi-stroke hgi-time-02"></i></span>
                                <input type="number" class="form-control form-control-styled border-start-0" placeholder="e.g. 15" min="0" value="${item.duration || ''}" onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'duration', this.value)">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex align-items-end">
                            <label class="d-flex align-items-center gap-2 cursor-pointer mb-2 small fw-semibold text-dark">
                                <input type="checkbox" class="form-check-input mt-0" ${item.isPreview ? 'checked' : ''} onchange="updateContentItem(${topicId}, ${item.id}, 'lesson', 'isPreview', this.checked)">
                                <span>Free Preview Lesson</span>
                            </label>
                        </div>
                    </div>
                </div>
            `;
        } else if (item.type === 'quiz') {
            if (!item.questions) item.questions = [];
            optionsHtml = `
                <div class="content-item-options" style="display: ${isExpanded ? 'block' : 'none'};">
                    <div class="form-group mb-3">
                        <label class="form-label-styled small">Quiz Description & Instructions</label>
                        <textarea class="form-control form-control-styled" rows="2" placeholder="Explain the quiz objectives and passing rules..." onchange="updateContentItem(${topicId}, ${item.id}, 'quiz', 'description', this.value)">${item.description || ''}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label-styled small">Passing Score (%)</label>
                            <input type="number" class="form-control form-control-styled" placeholder="60" min="0" max="100" value="${item.passingScore || 60}" onchange="updateContentItem(${topicId}, ${item.id}, 'quiz', 'passingScore', this.value)">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-styled small">Time Limit (Minutes)</label>
                            <input type="number" class="form-control form-control-styled" placeholder="Leave empty for unlimited" min="0" value="${item.timeLimit || ''}" onchange="updateContentItem(${topicId}, ${item.id}, 'quiz', 'timeLimit', this.value)">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label-styled small mb-0">Questions (${item.questions.length})</label>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-1" onclick="addQuestion(${topicId}, ${item.id})">
                                <i class="hgi-stroke hgi-plus-sign me-1"></i> Add Question
                            </button>
                        </div>
                        <div class="questions-list">
                            ${item.questions.length === 0 ? '<p class="text-center text-muted small p-3 bg-light rounded-3 mb-0">No questions added yet. Click "+ Add Question" to begin constructing your quiz.</p>' : item.questions.map((q, index) => renderQuestion(q, index + 1, topicId, item.id)).join('')}
                        </div>
                    </div>
                </div>
            `;
        } else if (item.type === 'assignment') {
            if (!item.attachments) item.attachments = [];
            optionsHtml = `
                <div class="content-item-options" style="display: ${isExpanded ? 'block' : 'none'};">
                    <div class="form-group mb-3">
                        <label class="form-label-styled small">Assignment Overview</label>
                        <textarea class="form-control form-control-styled" rows="2" placeholder="Brief overview of what students need to complete..." onchange="updateContentItem(${topicId}, ${item.id}, 'assignment', 'description', this.value)">${item.description || ''}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label-styled small">Detailed Instructions</label>
                        <textarea class="form-control form-control-styled" rows="4" placeholder="Provide step-by-step submission guidelines, rubric, and deadlines..." onchange="updateContentItem(${topicId}, ${item.id}, 'assignment', 'instructions', this.value)">${item.instructions || ''}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label-styled small">Starter / Resource Files</label>
                        <label for="assignment-file-${item.id}" class="media-upload-dropzone p-3 text-center w-100 d-block cursor-pointer mb-0">
                            <input type="file" class="file-upload-input d-none" id="assignment-file-${item.id}" multiple onchange="handleAssignmentFiles(${topicId}, ${item.id}, this.files)">
                            <div class="dropzone-empty-state">
                                <div class="dropzone-icon-circle mb-1"><i class="hgi-stroke hgi-upload-04"></i></div>
                                <span class="fw-semibold text-dark d-block small">Click to attach resource files</span>
                                <span class="text-muted" style="font-size: 11px;">PDF, DOC, ZIP, PPT (Max 10MB per file)</span>
                            </div>
                        </label>
                        ${item.attachments.length > 0 ? `
                            <div class="uploaded-files-list mt-2">
                                ${item.attachments.map((file, idx) => `
                                    <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded-3 border mb-1">
                                        <div class="d-flex align-items-center gap-2 text-truncate">
                                            <i class="hgi-stroke hgi-file-02 text-primary"></i>
                                            <span class="small fw-semibold text-dark text-truncate">${file.name || 'Resource File ' + (idx + 1)}</span>
                                        </div>
                                        <button type="button" class="btn btn-sm text-danger p-0 px-2" onclick="removeAssignmentFile(${topicId}, ${item.id}, ${idx})">
                                            <i class="hgi-stroke hgi-cancel-01"></i>
                                        </button>
                                    </div>
                                `).join('')}
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }

        const itemHtml = `
            <div class="content-item" data-item-id="${item.id}" data-item-type="${item.type}">
                <div class="content-item-header">
                    <div class="topic-drag-handle text-muted" style="cursor: grab;">
                        <i class="hgi-stroke hgi-menu-01"></i>
                    </div>
                    ${iconHtml}
                    <input type="text" class="content-item-title" value="${item.title}" placeholder="${item.type} title" onchange="updateContentItem(${topicId}, ${item.id}, '${item.type}', 'title', this.value)">
                    <div class="content-item-actions d-flex align-items-center gap-1">
                        <button type="button" class="topic-action-btn" onclick="toggleContentEdit(${topicId}, ${item.id}, '${item.type}')" title="${isExpanded ? 'Collapse' : 'Configure'}">
                            <i class="hgi-stroke hgi-${isExpanded ? 'arrow-up-01' : 'arrow-down-01'}"></i>
                        </button>
                        <button type="button" class="topic-action-btn btn-delete" onclick="deleteContentItem(${topicId}, ${item.id}, '${item.type}')" title="Delete">
                            <i class="hgi-stroke hgi-delete-02"></i>
                        </button>
                    </div>
                </div>
                ${optionsHtml}
            </div>
        `;
        container.append(itemHtml);
    });

    initialiseContentSortable(topicId);
}

function updateContentItem(topicId, itemId, type, field, value) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    let item;
    if (type === 'lesson') {
        item = topic.lessons.find(l => l.id === itemId);
    } else if (type === 'quiz') {
        item = topic.quizzes.find(q => q.id === itemId);
    } else if (type === 'assignment') {
        item = topic.assignments.find(a => a.id === itemId);
    }

    if (item) {
        item[field] = value;
    }
}

function toggleContentEdit(topicId, itemId, type) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    let item;
    if (type === 'lesson') {
        item = topic.lessons.find(l => l.id === itemId);
    } else if (type === 'quiz') {
        item = topic.quizzes.find(q => q.id === itemId);
    } else if (type === 'assignment') {
        item = topic.assignments.find(a => a.id === itemId);
    }

    if (item) {
        item.expanded = !item.expanded;
        renderTopicContent(topicId);
    }
}

function deleteContentItem(topicId, itemId, type) {
    const topic = topics.find(t => t.id === topicId);
    if (topic) {
        if (type === 'lesson') {
            topic.lessons = topic.lessons.filter(l => l.id !== itemId);
        } else if (type === 'quiz') {
            topic.quizzes = topic.quizzes.filter(q => q.id !== itemId);
        } else {
            topic.assignments = topic.assignments.filter(a => a.id !== itemId);
        }
        topic.items = (topic.items || []).filter(ref => !(ref.id === itemId && ref.type === type));
        renderTopicContent(topicId);
    }
}

function saveTopic(topicId) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const topicCard = $(`.topic-card[data-topic-id="${topicId}"]`);
    const topicTitleInput = topicCard.find('.topic-title-input');
    const topicTitle = topicTitleInput.val() || topic.title;

    if (!topicTitle || topicTitle.trim() === '') {
        alert('Please enter a topic title');
        topicTitleInput.focus();
        return;
    }

    topic.title = topicTitle.trim();

    topicCard.find(`.topic-body[data-topic-body="${topicId}"]`).slideUp(200);
}

// Quiz Question Functions
function addQuestion(topicId, quizId) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const quiz = topic.quizzes.find(q => q.id === quizId);
    if (!quiz) return;

    if (!quiz.questions) quiz.questions = [];

    const questionId = Date.now();
    quiz.questions.push({
        id: questionId,
        question: '',
        type: 'multiple-choice',
        options: ['', '', '', ''],
        correctAnswer: 0
    });

    quiz.expanded = true;
    renderTopicContent(topicId);
}

function renderQuestion(question, index, topicId, quizId) {
    return `
        <div class="question-item" style="background: #f8fafc; padding: 14px; border-radius: 10px; margin-bottom: 10px; border: 1px solid #e2e8f0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <strong style="color: #1e293b; font-size: 13.5px;">Question ${index}</strong>
                <button type="button" onclick="deleteQuestion(${topicId}, ${quizId}, ${question.id})" style="background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; padding: 3px 8px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">
                    <i class="hgi-stroke hgi-delete-02 me-1"></i> Delete
                </button>
            </div>
            <div class="form-group mb-2">
                <label class="form-label-styled small">Question Text</label>
                <input type="text" class="form-control form-control-styled" placeholder="Enter question..." value="${question.question || ''}" onchange="updateQuestion(${topicId}, ${quizId}, ${question.id}, 'question', this.value)">
            </div>
            <div class="form-group mb-2">
                <label class="form-label-styled small">Question Type</label>
                <select class="form-select form-control-styled" onchange="updateQuestionType(${topicId}, ${quizId}, ${question.id}, this.value)">
                    <option value="multiple-choice" ${question.type === 'multiple-choice' ? 'selected' : ''}>Multiple Choice</option>
                    <option value="true-false" ${question.type === 'true-false' ? 'selected' : ''}>True / False</option>
                </select>
            </div>
            ${question.type === 'multiple-choice' || question.type === 'true-false' ? `
                <div class="form-group mb-0">
                    <label class="form-label-styled small">Answer Options (Select the correct answer)</label>
                    ${(question.type === 'true-false' ? ['True', 'False'] : (question.options || ['', '', '', ''])).map((opt, optIdx) => {
        if (question.type === 'multiple-choice' && optIdx >= 4) return '';
        return `
                            <div style="display: flex; gap: 10px; margin-bottom: 8px; align-items: center;">
                                <input type="radio" name="correct-${question.id}" value="${optIdx}" ${question.correctAnswer === optIdx ? 'checked' : ''} onchange="updateQuestion(${topicId}, ${quizId}, ${question.id}, 'correctAnswer', ${optIdx})" style="cursor: pointer; width: 16px; height: 16px;">
                                <input type="text" class="form-control form-control-styled" placeholder="${question.type === 'true-false' ? opt : 'Option ' + (optIdx + 1)}" value="${opt}" ${question.type === 'true-false' ? 'readonly' : ''} onchange="updateQuestionOption(${topicId}, ${quizId}, ${question.id}, ${optIdx}, this.value)" style="${question.type === 'true-false' ? 'background: #f1f5f9; cursor: not-allowed;' : ''}">
                            </div>
                        `;
    }).join('')}
                </div>
            ` : ''}
        </div>
    `;
}

function deleteQuestion(topicId, quizId, questionId) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const quiz = topic.quizzes.find(q => q.id === quizId);
    if (!quiz || !quiz.questions) return;

    quiz.questions = quiz.questions.filter(q => q.id !== questionId);
    quiz.expanded = true;
    renderTopicContent(topicId);
}

function updateQuestion(topicId, quizId, questionId, field, value) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const quiz = topic.quizzes.find(q => q.id === quizId);
    if (!quiz || !quiz.questions) return;

    const question = quiz.questions.find(q => q.id === questionId);
    if (question) {
        question[field] = value;
    }
}

function updateQuestionType(topicId, quizId, questionId, type) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const quiz = topic.quizzes.find(q => q.id === quizId);
    if (!quiz || !quiz.questions) return;

    const question = quiz.questions.find(q => q.id === questionId);
    if (question) {
        question.type = type;
        if (type === 'true-false') {
            question.options = ['True', 'False'];
            question.correctAnswer = 0;
        } else if (type === 'multiple-choice') {
            if (!question.options || question.options.length < 4) {
                question.options = ['', '', '', ''];
            }
            if (question.correctAnswer >= question.options.length) {
                question.correctAnswer = 0;
            }
        }
        quiz.expanded = true;
        renderTopicContent(topicId);
    }
}

function updateQuestionOption(topicId, quizId, questionId, optionIndex, value) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const quiz = topic.quizzes.find(q => q.id === quizId);
    if (!quiz || !quiz.questions) return;

    const question = quiz.questions.find(q => q.id === questionId);
    if (question && question.options) {
        question.options[optionIndex] = value;
    }
}

// Video Upload Function
function handleVideoUpload(topicId, itemId, files) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const lesson = topic.lessons.find(l => l.id === itemId);
    if (!lesson || !files || files.length === 0) return;

    const videoFile = files[0];

    const validVideoTypes = ['video/mp4', 'video/avi', 'video/quicktime', 'video/webm', 'video/x-msvideo'];
    if (!validVideoTypes.includes(videoFile.type) && !videoFile.name.match(/\.(mp4|avi|mov|webm)$/i)) {
        alert('Please upload a valid video file (MP4, AVI, MOV, WEBM)');
        return;
    }

    const maxSize = 500 * 1024 * 1024;
    if (videoFile.size > maxSize) {
        alert('Video file size must be less than 500MB');
        return;
    }

    lesson.videoFile = {
        name: videoFile.name,
        size: videoFile.size,
        file: videoFile
    };

    lesson.expanded = true;
    renderTopicContent(topicId);
}

// Assignment File Functions
function handleAssignmentFiles(topicId, itemId, files) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const assignment = topic.assignments.find(a => a.id === itemId);
    if (!assignment || !files || files.length === 0) return;

    if (!assignment.attachments) assignment.attachments = [];

    Array.from(files).forEach(file => {
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            alert(`${file.name} exceeds the 10MB limit`);
            return;
        }

        assignment.attachments.push({
            id: Date.now() + Math.random(),
            name: file.name,
            size: file.size,
            file: file
        });
    });

    assignment.expanded = true;
    renderTopicContent(topicId);
}

function removeAssignmentFile(topicId, itemId, fileIndex) {
    const topic = topics.find(t => t.id === topicId);
    if (!topic) return;

    const assignment = topic.assignments.find(a => a.id === itemId);
    if (!assignment || !assignment.attachments) return;

    assignment.attachments.splice(fileIndex, 1);
    assignment.expanded = true;
    renderTopicContent(topicId);
}

function initialiseTopicItemsFromChildren(topic) {
    if (!topic) {
        return;
    }

    if (!Array.isArray(topic.items) || topic.items.length === 0) {
        topic.items = [];

        const lessonList = (topic.lessons || []).slice().sort(sortByOrderOrIndex);
        const quizList = (topic.quizzes || []).slice().sort(sortByOrderOrIndex);
        const assignmentList = (topic.assignments || []).slice().sort(sortByOrderOrIndex);

        lessonList.forEach((lesson) => {
            topic.items.push({ id: lesson.id, type: 'lesson' });
        });
        quizList.forEach((quiz) => {
            topic.items.push({ id: quiz.id, type: 'quiz' });
        });
        assignmentList.forEach((assignment) => {
            topic.items.push({ id: assignment.id, type: 'assignment' });
        });
    }

    syncTopicCollections(topic);
}

function ensureTopicItems(topic) {
    if (!topic) return;

    if (!Array.isArray(topic.items)) {
        topic.items = [];
    }

    const appendIfMissing = (id, type) => {
        if (!topic.items.find(ref => ref.id === id && ref.type === type)) {
            topic.items.push({ id, type });
        }
    };

    (topic.lessons || []).forEach(lesson => appendIfMissing(lesson.id, 'lesson'));
    (topic.quizzes || []).forEach(quiz => appendIfMissing(quiz.id, 'quiz'));
    (topic.assignments || []).forEach(assignment => appendIfMissing(assignment.id, 'assignment'));

    topic.items = topic.items.filter(ref => {
        return Boolean(findTopicItemByReference(topic, ref));
    });

    syncTopicCollections(topic);
}

function findTopicItemByReference(topic, reference) {
    if (!reference || !topic) return null;

    if (reference.type === 'lesson') {
        const found = topic.lessons.find(item => item.id === reference.id);
        if (found) {
            found.type = 'lesson';
        }
        return found || null;
    }

    if (reference.type === 'quiz') {
        const found = topic.quizzes.find(item => item.id === reference.id);
        if (found) {
            found.type = 'quiz';
        }
        return found || null;
    }

    if (reference.type === 'assignment') {
        const found = topic.assignments.find(item => item.id === reference.id);
        if (found) {
            found.type = 'assignment';
        }
        return found || null;
    }

    return null;
}

function sortByOrderOrIndex(a, b) {
    const orderA = typeof a.order !== 'undefined' ? a.order : 0;
    const orderB = typeof b.order !== 'undefined' ? b.order : 0;
    if (orderA === orderB) {
        return 0;
    }
    return orderA < orderB ? -1 : 1;
}

function initialiseTopicSortable() {
    const container = document.getElementById('curriculumContainer');
    if (!container || typeof Sortable === 'undefined') {
        return;
    }

    if (topicSortableInstance) {
        topicSortableInstance.destroy();
    }

    topicSortableInstance = Sortable.create(container, {
        handle: '.topic-drag-handle',
        animation: 200,
        onEnd: function (evt) {
            if (evt.oldIndex === evt.newIndex) {
                return;
            }
            const movedTopic = topics.splice(evt.oldIndex, 1)[0];
            topics.splice(evt.newIndex, 0, movedTopic);
            renderTopics();
        }
    });
}

function initialiseContentSortable(topicId) {
    if (typeof Sortable === 'undefined') {
        return;
    }

    const container = document.querySelector(`.topic-content-list[data-content-list="${topicId}"]`);
    if (!container) {
        return;
    }

    if (contentSortableInstances[topicId]) {
        const existing = contentSortableInstances[topicId];
        if (existing && typeof existing.destroy === 'function') {
            existing.destroy();
        }
    }

    contentSortableInstances[topicId] = Sortable.create(container, {
        handle: '.content-item-header .topic-drag-handle',
        animation: 200,
        onEnd: function (evt) {
            if (evt.oldIndex === evt.newIndex) {
                return;
            }

            const topic = topics.find(t => t.id === topicId);
            if (!topic || !Array.isArray(topic.items)) {
                return;
            }

            const movedItem = topic.items.splice(evt.oldIndex, 1)[0];
            topic.items.splice(evt.newIndex, 0, movedItem);
            syncTopicCollections(topic);
        }
    });
}

function syncTopicCollections(topic) {
    if (!topic) return;

    const lessonMap = new Map((topic.lessons || []).map(item => [item.id, item]));
    const quizMap = new Map((topic.quizzes || []).map(item => [item.id, item]));
    const assignmentMap = new Map((topic.assignments || []).map(item => [item.id, item]));

    const newLessons = [];
    const newQuizzes = [];
    const newAssignments = [];

    (topic.items || []).forEach(ref => {
        if (ref.type === 'lesson' && lessonMap.has(ref.id)) {
            const lesson = lessonMap.get(ref.id);
            lesson.order = newLessons.length;
            newLessons.push(lesson);
            lessonMap.delete(ref.id);
        } else if (ref.type === 'quiz' && quizMap.has(ref.id)) {
            const quiz = quizMap.get(ref.id);
            quiz.order = newQuizzes.length;
            newQuizzes.push(quiz);
            quizMap.delete(ref.id);
        } else if (ref.type === 'assignment' && assignmentMap.has(ref.id)) {
            const assignment = assignmentMap.get(ref.id);
            assignment.order = newAssignments.length;
            newAssignments.push(assignment);
            assignmentMap.delete(ref.id);
        }
    });

    lessonMap.forEach(value => {
        value.order = newLessons.length;
        newLessons.push(value);
    });
    quizMap.forEach(value => {
        value.order = newQuizzes.length;
        newQuizzes.push(value);
    });
    assignmentMap.forEach(value => {
        value.order = newAssignments.length;
        newAssignments.push(value);
    });

    topic.lessons = newLessons;
    topic.quizzes = newQuizzes;
    topic.assignments = newAssignments;
}