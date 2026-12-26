@extends('layouts.admin')

@section('title', 'Add New Instructor')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.instructors.index') }}">Instructors</a></div>
        <div class="breadcrumb-item active">Add Instructor</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Add New Instructor</h4>
                    <div class="card-header-action">
                        <a href="{{ route('admin.instructors.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Instructors
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.instructors.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Personal Information -->
                        <h5 class="text-primary mb-3"><i class="fas fa-user mr-1"></i> Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" placeholder="e.g. Dr. Jane Smith" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="instructor@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" id="phone" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}" placeholder="+1234567890">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="profile_photo">Profile Photo</label>
                                    <input type="file" id="profile_photo" name="profile_photo"
                                        class="form-control-file @error('profile_photo') is-invalid @enderror"
                                        accept="image/jpeg,image/png,image/jpg,image/webp">
                                    <small class="form-text text-muted">Allowed formats: JPG, PNG, WEBP (Max: 2MB)</small>
                                    @error('profile_photo')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Password <span class="text-danger">*</span></label>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimum 8 characters" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control" placeholder="Repeat password" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Professional Information -->
                        <h5 class="text-primary mb-3"><i class="fas fa-graduation-cap mr-1"></i> Professional Profile</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="specialization">Headline / Specialization</label>
                                    <input type="text" id="specialization" name="specialization"
                                        class="form-control @error('specialization') is-invalid @enderror"
                                        value="{{ old('specialization') }}" placeholder="e.g. Senior Web Developer & AI Specialist">
                                    @error('specialization')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="years_experience">Years of Experience</label>
                                    <input type="number" min="0" id="years_experience" name="years_experience"
                                        class="form-control @error('years_experience') is-invalid @enderror"
                                        value="{{ old('years_experience') }}" placeholder="e.g. 5">
                                    @error('years_experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="highest_degree">Highest Degree</label>
                                    <input type="text" id="highest_degree" name="highest_degree"
                                        class="form-control @error('highest_degree') is-invalid @enderror"
                                        value="{{ old('highest_degree') }}" placeholder="e.g. Master of Computer Science">
                                    @error('highest_degree')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_of_study">Field of Study</label>
                                    <input type="text" id="field_of_study" name="field_of_study"
                                        class="form-control @error('field_of_study') is-invalid @enderror"
                                        value="{{ old('field_of_study') }}" placeholder="e.g. Computer Science / Software Engineering">
                                    @error('field_of_study')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="resume">Resume / CV Document</label>
                                    <input type="file" id="resume" name="resume"
                                        class="form-control-file @error('resume') is-invalid @enderror"
                                        accept=".pdf,.doc,.docx">
                                    <small class="form-text text-muted">Allowed formats: PDF, DOC, DOCX (Max: 5MB)</small>
                                    @error('resume')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="bio">Biography / About</label>
                            <textarea id="bio" name="bio" rows="4"
                                class="form-control @error('bio') is-invalid @enderror"
                                placeholder="Short introduction, background, and teaching experience...">{{ old('bio') }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Social Media Links -->
                        <h5 class="text-primary mb-3"><i class="fas fa-share-alt mr-1"></i> Social & Web Links</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="linkedin">LinkedIn URL</label>
                                    <input type="url" id="linkedin" name="linkedin"
                                        class="form-control @error('linkedin') is-invalid @enderror"
                                        value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/username">
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="twitter">Twitter / X URL</label>
                                    <input type="url" id="twitter" name="twitter"
                                        class="form-control @error('twitter') is-invalid @enderror"
                                        value="{{ old('twitter') }}" placeholder="https://twitter.com/username">
                                    @error('twitter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facebook">Facebook URL</label>
                                    <input type="url" id="facebook" name="facebook"
                                        class="form-control @error('facebook') is-invalid @enderror"
                                        value="{{ old('facebook') }}" placeholder="https://facebook.com/username">
                                    @error('facebook')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="youtube">YouTube URL</label>
                                    <input type="url" id="youtube" name="youtube"
                                        class="form-control @error('youtube') is-invalid @enderror"
                                        value="{{ old('youtube') }}" placeholder="https://youtube.com/@channel">
                                    @error('youtube')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Approval Settings -->
                        <h5 class="text-primary mb-3"><i class="fas fa-check-circle mr-1"></i> Account Status</h5>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_approved" name="is_approved"
                                    value="1" {{ old('is_approved', '1') == '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_approved">
                                    <strong>Approve Immediately</strong> (Instructor can create courses and log in right away)
                                </label>
                            </div>
                        </div>

                        <div class="form-group d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.instructors.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i> Create Instructor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
