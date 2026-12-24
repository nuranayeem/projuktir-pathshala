@if (session('impersonating_admin_id'))
    @php
        $currentUser = auth()->user();
        $admin = \App\Models\User::find(session('impersonating_admin_id'));
        $isInstructor = session('impersonating_instructor_id');
        $isStudent = session('impersonating_student_id');
        $roleType = $isInstructor ? 'Instructor' : ($isStudent ? 'Student' : 'User');
    @endphp

    <!-- Floating Impersonation Widget Container -->
    <div id="eduexImpersonateWidget" class="eduex-impersonate-floating-widget">
        <!-- Expanded Card View -->
        <div id="eduexImpersonateExpanded" class="eduex-impersonate-card">
            <div class="d-flex align-items-center gap-3">
                <div class="eduex-impersonate-icon-box">
                    <i class="hgi-stroke hgi-user-switch"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-0.5">
                        <span class="eduex-impersonate-dot"></span>
                        <strong class="eduex-impersonate-title">Secret Login Active</strong>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size: 10px; padding: 2px 7px;">{{ $roleType }}</span>
                    </div>
                    <div class="eduex-impersonate-text">
                        Viewing as <strong class="text-dark">{{ $currentUser->name }}</strong>
                        @if ($admin)
                            <span class="opacity-60">• Admin: {{ $admin->name }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('admin.stop-impersonating') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="eduex-impersonate-return-btn">
                        <i class="hgi-stroke hgi-arrow-left-01"></i>
                        <span>Return to Admin</span>
                    </button>
                </form>
                <button type="button" id="btnImpersonateMinimize" class="eduex-impersonate-minimize-btn" title="Minimize Bar">
                    <i class="hgi-stroke hgi-arrow-down-01"></i>
                </button>
            </div>
        </div>

        <!-- Minimized Floating Pill View -->
        <div id="eduexImpersonateMinimized" class="eduex-impersonate-minimized-pill" title="Click to expand impersonation bar">
            <div class="eduex-impersonate-min-pulse"></div>
            <i class="hgi-stroke hgi-user-switch" style="font-size: 15px;"></i>
            <span>Viewing as <strong>{{ Str::limit($currentUser->name, 16) }}</strong></span>
            <i class="hgi-stroke hgi-arrow-up-01 ms-1" style="font-size: 13px;"></i>
        </div>
    </div>

    <style>
        .eduex-impersonate-floating-widget {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 999999;
            font-family: inherit;
        }

        .eduex-impersonate-card {
            background: rgba(220, 230, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.05);
            padding: 12px 18px;
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-width: 380px;
            max-width: 90vw;
            animation: eduexPopIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .eduex-impersonate-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.15);
            border: 1px solid rgba(245, 158, 11, 0.3);
            color: #734b06;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .eduex-impersonate-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #734b06;
            box-shadow: 0 0 8px #734b06;
            display: inline-block;
        }

        .eduex-impersonate-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #734b06;
        }

        .eduex-impersonate-text {
            font-size: 12px;
            color: rgba(54, 54, 54, 0.75);
            line-height: 1.3;
        }

        .eduex-impersonate-return-btn {
            background: #c0c0c0;
            color: #734b06;
            border: none;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .eduex-impersonate-return-btn:hover {
            background: #fbbf24;
            transform: translateY(-1px);
        }

        .eduex-impersonate-minimize-btn {
            background: rgba(73, 73, 73, 0.786);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .eduex-impersonate-minimize-btn:hover {
            background: #747171;
            color: #ffffff;
        }

        .eduex-impersonate-minimized-pill {
            display: none;
            background: #f59e0b;
            color: #0f172a;
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4), 0 0 0 2px rgba(255, 255, 255, 0.3);
            cursor: pointer;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            user-select: none;
        }

        .eduex-impersonate-minimized-pill:hover {
            background: #fbbf24;
            transform: translateY(-2px);
        }

        .eduex-impersonate-min-pulse {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0f172a;
        }

        @keyframes eduexPopIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 576px) {
            .eduex-impersonate-floating-widget {
                bottom: 14px;
                right: 12px;
                left: 12px;
            }
            .eduex-impersonate-card {
                min-width: 0;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .eduex-impersonate-card > div:last-child {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>

    <script>
        (function() {
            function initImpersonateWidget() {
                var expanded = document.getElementById('eduexImpersonateExpanded');
                var minimized = document.getElementById('eduexImpersonateMinimized');
                var btnMin = document.getElementById('btnImpersonateMinimize');

                if (!expanded || !minimized || !btnMin) return;

                var isMin = localStorage.getItem('eduex_impersonate_min') === '1';
                if (isMin) {
                    expanded.style.display = 'none';
                    minimized.style.display = 'inline-flex';
                } else {
                    expanded.style.display = 'flex';
                    minimized.style.display = 'none';
                }

                btnMin.addEventListener('click', function(e) {
                    e.preventDefault();
                    expanded.style.display = 'none';
                    minimized.style.display = 'inline-flex';
                    localStorage.setItem('eduex_impersonate_min', '1');
                });

                minimized.addEventListener('click', function(e) {
                    e.preventDefault();
                    minimized.style.display = 'none';
                    expanded.style.display = 'flex';
                    localStorage.setItem('eduex_impersonate_min', '0');
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initImpersonateWidget);
            } else {
                initImpersonateWidget();
            }
        })();
    </script>
@endif

