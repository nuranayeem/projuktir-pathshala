{{-- The application, on the page of the teacher in the admin area: app/Site/AddTeacherForm.php --}}
<div class="border rounded p-3 mb-4" id="teacher-application">
    <h5 class="mb-3">Application <span class="badge badge-{{ $state[1] }} ml-2">{{ $state[0] }}</span></h5>
    @if ($form)
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2"><strong>Full Name:</strong> {{ $form->full_name }}</p>
                <p class="mb-2"><strong>{{ $form->idName() }}:</strong> {{ $form->nid }}</p>
                @php($day = fn (string $key) => empty($form->details[$key]) ? '' : \Carbon\Carbon::parse($form->details[$key])->format('j M Y'))
                @if (! empty($form->details['phone']))
                    <p class="mb-2"><strong>Phone:</strong> {{ $form->details['phone'] }}</p>
                @endif
                @if ($day('bank_from'))
                    <p class="mb-2"><strong>Bank statement:</strong> {{ $day('bank_from') }} to {{ $day('bank_to') }}</p>
                @endif
                @if (! empty($form->details['tin']))
                    <p class="mb-2"><strong>TIN:</strong> {{ $form->details['tin'] }}</p>
                @endif
                @if ($form->fileOf('address'))
                    <p class="mb-2"><strong>Address verification:</strong> {{ ($form->details['address_type'] ?? '') === 'bank' ? 'Bank statement' : 'Utility bill' }}{{ $day('address_date') ? ', '.$day('address_date') : '' }}</p>
                @endif
                @foreach (['whatsapp' => 'WhatsApp', 'previous' => 'Previous mentorship video'] as $key => $title)
                    @if (! empty($form->details[$key]))
                        <p class="mb-2 text-break"><strong>{{ $title }}:</strong> <a href="{{ $form->details[$key] }}" target="_blank" rel="noopener noreferrer">{{ $form->details[$key] }}</a></p>
                    @endif
                @endforeach
                @if (! empty($form->details['note']))
                    <p class="mb-2 text-break"><strong>Note:</strong> <span style="white-space: pre-line;">{{ $form->details['note'] }}</span></p>
                @endif
                @if (! empty($form->details['agreed_at']))
                    <p class="mb-2"><strong>Privacy Policy and Terms:</strong> agreed</p>
                @endif
                <p class="mb-2"><strong>Sent:</strong> {{ $form->sent_at->timezone(config('website.timezone'))->format('j M Y, g:i A') }}</p>
            </div>
            <div class="col-md-6">
                @foreach ($form->files as $number => $file)
                    <p class="mb-2">
                        <strong>{{ $file['title'] }}:</strong>
                        <a href="{{ route('admin.instructor-form.file', [$form, $number]) }}" target="_blank" rel="noopener">{{ $file['name'] }}</a>
                        <small class="text-muted">{{ number_format(max(1, $file['size'] / 1024)) }} KB</small>
                        @if (($file['key'] ?? '') === 'selfie')
                            <img src="{{ route('admin.instructor-form.file', [$form, $number]) }}" alt="Selfie" loading="lazy" class="d-block rounded mt-2" style="max-width: 100%; max-height: 180px;">
                        @elseif (($file['key'] ?? '') === 'video')
                            <video src="{{ route('admin.instructor-form.file', [$form, $number]) }}" controls preload="metadata" class="d-block rounded mt-2" style="max-width: 100%; max-height: 240px;"></video>
                        @endif
                    </p>
                @endforeach
            </div>
        </div>
    @elseif (! $teacher->hasVerifiedEmail())
        <p class="mb-0 text-muted">The teacher has not opened the link in our email yet.</p>
    @else
        <p class="mb-0 text-muted">{{ \App\Site\TeacherForm::isOn() ? 'The teacher has not sent the form yet.' : 'The application form is turned off.' }}</p>
    @endif
</div>
