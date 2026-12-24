<div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4" style="border: 1px solid #eef2f6 !important;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        @foreach ($steps as $index => $step)
            @php
                $isActive = $step['active'] ?? false;
                $isCompleted = $step['completed'] ?? false;
                $isLocked = $step['locked'] ?? false;
                
                $stepBg = $isActive ? 'var(--eduex-primary, #635bff)' : ($isCompleted ? 'rgba(16, 185, 129, 0.15)' : '#f8fafc');
                $stepColor = $isActive ? '#ffffff' : ($isCompleted ? '#10b981' : '#64748b');
                $stepBorder = $isActive ? 'var(--eduex-primary, #635bff)' : ($isCompleted ? '#10b981' : '#e2e8f0');
            @endphp
            <div class="d-flex align-items-center flex-grow-1" style="min-width: 140px;">
                @if ($step['url'] && !$isLocked)
                    <a href="{{ $step['url'] }}" class="text-decoration-none d-flex align-items-center gap-2 w-100 p-2 rounded-3" style="transition: all 0.2s ease;">
                @else
                    <div class="d-flex align-items-center gap-2 w-100 p-2 rounded-3 {{ $isLocked ? 'opacity-50 cursor-not-allowed' : '' }}">
                @endif
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 32px; height: 32px; background: {{ $stepBg }}; color: {{ $stepColor }}; border: 1.5px solid {{ $stepBorder }}; font-weight: 700; font-size: 13px;">
                        @if ($isCompleted && !$isActive)
                            <i class="hgi-stroke hgi-checkmark-circle-01" style="font-size: 16px;"></i>
                        @else
                            {{ sprintf('%02d', $loop->iteration) }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <span class="d-block text-truncate fw-bold {{ $isActive ? 'text-primary' : ($isCompleted ? 'text-dark' : 'text-muted') }}" style="font-size: 13px;">
                            {{ $step['label'] }}
                        </span>
                        <span class="d-block text-muted small" style="font-size: 10.5px;">
                            {{ $isActive ? 'Current Step' : ($isCompleted ? 'Completed' : ($isLocked ? 'Locked' : 'Pending')) }}
                        </span>
                    </div>
                @if ($step['url'] && !$isLocked)
                    </a>
                @else
                    </div>
                @endif
            </div>

            @if(!$loop->last)
                <div class="d-none d-lg-block text-muted px-1" style="color: #cbd5e1 !important;">
                    <i class="hgi-stroke hgi-arrow-right-01" style="font-size: 16px;"></i>
                </div>
            @endif
        @endforeach
    </div>
</div>
