{{-- Whose course it is: app/Site/AdminCourseController.php --}}
<div class="builder-card mb-4">
    <div class="builder-card-body">
        <label class="form-label-styled" for="mentor_id">{{ \App\Site\AdminLanguage::pick('মেন্টর', 'Mentor') }} <span class="text-danger">*</span></label>
        <select id="mentor_id" name="mentor_id" class="form-select form-control-styled w-100">
            <option value="">{{ \App\Site\AdminLanguage::pick('বেছে নিন', 'Choose') }}</option>
            @foreach ($mentors as $mentor)
                <option value="{{ $mentor->id }}" @selected($mentor->id === $chosen)>{{ $mentor->name }}</option>
            @endforeach
        </select>
    </div>
</div>
