@extends(theme_view_name('layouts.app'))

@section('content')
    <!-- Register Section Start -->
    <section class="mhq-hero-section fix mhq-hero-1 bg-cover pt-6"
        style="background-image: url('{{ asset('assets/front/img/home-1/hero/hero-bg.jpg') }}');">
        <div class="hero-shape-1 float-bob-x">
            <img src="{{ asset('assets/front/img/home-1/hero/shape-01.png') }}" alt="img">
        </div>
        <div class="hero-shape-2 float-bob-y">
            <img src="{{ asset('assets/front/img/home-1/hero/shape-02.png') }}" alt="img">
        </div>
        <div class="hero-shape-3 float-bob-y">
            <img src="{{ asset('assets/front/img/home-1/hero/shape-03.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-7 col-md-9">
                    <div class="mhq-register-wrapper bg-white wow fadeInUp" data-wow-delay=".3s">
                        <div class="mhq-register-header text-center mb-4">
                            <?php $siteName = site_name(); ?>
                            <a href="{{ route('home') }}" class="register-logo mb-3">
                                <img src="{{ branding_asset(['dark_logo_path', 'logos.secondary', 'primary_logo_path', 'logos.primary'], 'assets/front/img/logo/black-logo.svg') }}" alt="{{ $siteName }} logo">
                            </a>
                            <h2 class="wow fadeInUp" data-wow-delay=".2s">{{ __('auth.create_your_account') }}</h2>
                            <p class="wow fadeInUp mb-3" data-wow-delay=".3s">{{ __('auth.join_learners') }}</p>

                            <!-- Role Switcher -->
                            <div class="d-inline-flex align-items-center bg-light p-1 rounded-pill mb-2 wow fadeInUp" data-wow-delay=".35s" style="border: 1px solid #e2e8f0;">
                                <span class="px-3 py-1 rounded-pill fw-semibold text-white bg-primary small d-inline-flex align-items-center gap-1" style="cursor: default;">
                                    <i class="fa-solid fa-user-graduate"></i> {{ __('frontend.student') ?? 'Student' }}
                                </span>
                                <a href="{{ route('instructor.register') }}" class="px-3 py-1 rounded-pill fw-semibold text-muted small d-inline-flex align-items-center gap-1 text-decoration-none role-switch-link" style="transition: all 0.2s ease;">
                                    <i class="fa-solid fa-chalkboard-user"></i> {{ __('auth.become_instructor') }}
                                </a>
                            </div>
                        </div>

                        <form action="{{ route('register') }}" method="POST" class="mhq-register-form">
                            @csrf


                            <div class="row">
                                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                    <div class="form-clt">
                                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                                            placeholder="{{ __('auth.first_name') }}" class="@error('first_name') is-invalid @enderror"
                                            required autocomplete="given-name" autofocus>
                                    </div>
                                    @error('first_name')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                    <div class="form-clt">
                                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                                            placeholder="{{ __('auth.last_name') }}" class="@error('last_name') is-invalid @enderror"
                                            required autocomplete="family-name">
                                    </div>
                                    @error('last_name')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                                            placeholder="{{ __('auth.your_email') }}" class="@error('email') is-invalid @enderror" required
                                            autocomplete="email">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".6s">
                                    <div class="form-clt position-relative">
                                        <input type="password" name="password" id="password" placeholder="{{ __('auth.your_password') }}"
                                            class="@error('password') is-invalid @enderror" required
                                            autocomplete="new-password">
                                        <span class="toggle-password position-absolute">
                                            <i class="fa-regular fa-eye" id="togglePassword"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-2">{{ __('auth.password_chars_requirement') }}</small>
                                </div>

                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="form-clt position-relative">
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            placeholder="{{ __('auth.confirm_password') }}" required autocomplete="new-password">
                                        <span class="toggle-password-confirm position-absolute">
                                            <i class="fa-regular fa-eye" id="togglePasswordConfirm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-check mb-4 wow fadeInUp" data-wow-delay=".8s">
                                <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    {{ __('auth.i_agree_to') }} <a href="#" class="text-primary">{{ __('auth.terms_of_service') }}</a> {{ __('auth.and') }} <a href="#"
                                        class="text-primary">{{ __('auth.privacy_policy') }}</a>
                                </label>
                            </div>

                            <x-recaptcha-widget class="mb-4 wow fadeInUp" data-wow-delay=".85s" action="student_register" />

                            <button type="submit" class="theme-btn w-100 mb-3 wow fadeInUp" data-wow-delay=".9s"
                                id="registerSubmitBtn">
                                {{ __('auth.create_account') }}
                                <i class="fa-solid fa-arrow-up-right"></i>
                            </button>

                            <div class="position-relative text-center my-3 wow fadeInUp" data-wow-delay=".92s">
                                <hr class="m-0" style="border-top: 1px solid #e2e8f0; opacity: 0.8;">
                                <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.5px; font-size: 11px;">
                                    {{ __('frontend.or') ?? 'OR' }}
                                </span>
                            </div>

                            <a href="{{ route('instructor.register') }}" class="btn-become-instructor w-100 mb-3 wow fadeInUp" data-wow-delay=".95s">
                                <i class="fa-solid fa-chalkboard-user"></i>
                                <span>{{ __('auth.become_instructor') }}</span>
                            </a>

                            <div class="text-center wow fadeInUp" data-wow-delay="1s">
                                <p class="mb-0">
                                    {{ __('auth.already_have_account') }}
                                    <a href="{{ route('login') }}" class="text-primary fw-bold">{{ __('auth.sign_in') }}</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const togglePassword = document.getElementById('togglePassword');
                const password = document.getElementById('password');

                const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
                const passwordConfirm = document.getElementById('password_confirmation');

                if (togglePassword) {
                    togglePassword.addEventListener('click', function () {
                        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                        password.setAttribute('type', type);
                        this.classList.toggle('fa-eye');
                        this.classList.toggle('fa-eye-slash');
                    });
                }

                if (togglePasswordConfirm) {
                    togglePasswordConfirm.addEventListener('click', function () {
                        const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordConfirm.setAttribute('type', type);
                        this.classList.toggle('fa-eye');
                        this.classList.toggle('fa-eye-slash');
                    });
                }

                const registerForm = document.querySelector('.mhq-register-form');
                const submitBtn = document.getElementById('registerSubmitBtn');
                if (registerForm && submitBtn) {
                    registerForm.addEventListener('submit', function () {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '{{ __('auth.creating') }} <i class="fa fa-spinner fa-spin"></i>';
                    });
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .role-switch-link:hover {
                color: var(--theme, #00563B) !important;
                background: #ffffff;
            }
            .btn-become-instructor {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                width: 100%;
                padding: 13px 24px;
                background-color: transparent;
                color: var(--theme, #00563B) !important;
                border: 2px solid var(--theme, #00563B);
                border-radius: 30px;
                font-size: 15px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            .btn-become-instructor:hover {
                background-color: var(--theme, #00563B) !important;
                color: #ffffff !important;
                border-color: var(--theme, #00563B);
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(0, 86, 59, 0.18);
            }
            .btn-become-instructor i {
                font-size: 17px;
            }
        </style>
    @endpush
@endsection