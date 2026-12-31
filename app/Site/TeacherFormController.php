<?php

namespace App\Site;

use App\Models\User;
use Carbon\CarbonImmutable;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/* The application of a new teacher: the teacher sends it, the admin reads it on the page of the teacher
   (AddTeacherForm.php) and chooses what the form asks for */
class TeacherFormController
{
    private const PICTURES = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];

    private const DOCUMENTS = self::PICTURES + [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    /* What PHP says about some files of Word */
    private const WORD_SIGNS = ['application/x-ole-storage', 'application/vnd.ms-office', 'application/CDFV2', 'application/zip'];

    private const VIDEOS = ['mp4' => 'video/mp4', 'mov' => 'video/quicktime']; // mov: the camera of an iPhone

    private const STATEMENT_DAYS = 90;

    /* A bank needs some days to make a statement */
    private const STATEMENT_AGE = 7;

    private const MOST_MB = 10;

    private const MOST_VIDEO_MB = 60;

    private const MOST_DOCUMENTS = 6;

    /* The video is sent before the form, because it is big. Until the form is sent it waits here */
    private const WAITING = TeacherForm::FOLDER.'/waiting';

    private const VIDEO = 'site_teacher_video';

    /* GET /instructor/application */
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->is_approved) {
            return redirect()->route('instructor.dashboard');
        }
        $form = TeacherForm::where('user_id', $user->id)->first();
        $settings = TeacherForm::settings();

        return view('site.teacher-application', [
            'user' => $user,
            'form' => $form,
            'items' => $settings['items'],
            'files' => TeacherForm::files($settings),
            'reason' => $user->rejection_reason,
            // After a "no" the teacher can repair it and send it again
            'canSend' => $this->canSend($user, $form, $settings['isOn']),
            'today' => self::today(),
            'statementDays' => self::STATEMENT_DAYS,
            'statementAge' => self::STATEMENT_AGE,
            'mostMb' => self::mostMb(self::MOST_MB),
            'mostVideoMb' => self::mostMb(self::MOST_VIDEO_MB),
        ]);
    }

    /* POST /instructor/application/video */
    public function video(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = TeacherForm::settings();
        abort_unless($this->canSend($user, TeacherForm::where('user_id', $user->id)->first(), $settings['isOn']) && $settings['items']['video'] !== 'off', 403);
        $request->validate(['video' => $this->rules(self::VIDEOS, self::MOST_VIDEO_MB, true)], $this->messages('video', self::VIDEOS, self::MOST_VIDEO_MB));

        $disk = Storage::disk(TeacherForm::DISK);
        $this->forgetVideo($request);
        foreach ($disk->files(self::WAITING) as $path) {
            if ($disk->lastModified($path) < now()->subDay()->timestamp) {
                $disk->delete($path); // the form was never sent
            }
        }
        $request->session()->put(self::VIDEO, ['user' => $user->id] + $this->describe($request->file('video'), self::WAITING));

        return response()->json(['ok' => true]);
    }

    /* POST /instructor/application */
    public function send(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $settings = TeacherForm::settings();
        $old = TeacherForm::where('user_id', $user->id)->first();
        if (! $this->canSend($user, $old, $settings['isOn'])) {
            return $this->finish($request); // sent already, in another tab
        }

        $kept = collect($old->files ?? [])->whereNotNull('key')->keyBy('key')->all();
        if (($old->details['address_type'] ?? null) !== $request->input('address_type')) {
            unset($kept['address']); // a bill is no statement
        }
        $video = $request->session()->get(self::VIDEO);
        $video = ($video['user'] ?? null) === $user->id && Storage::disk(TeacherForm::DISK)->exists($video['path']) ? $video : null;
        [$form, $wanted] = $this->read($request, $settings, $kept, $old->details ?? [], $video !== null);

        [$files, $new] = $this->store($form['files'] ?? [], $wanted, $kept, $video);
        try {
            DB::transaction(function () use ($user, $form, $files) {
                TeacherForm::updateOrCreate(['user_id' => $user->id], [
                    'full_name' => $form['full_name'],
                    'id_type' => $form['id_type'],
                    'nid' => $form['nid'],
                    'details' => array_filter(array_intersect_key($form, array_flip(TeacherForm::DETAILS))) + ['agreed_at' => now()->toIso8601String()],
                    'files' => $files,
                    'sent_at' => now(),
                ]);
                $user->update(['rejection_reason' => null]); // back in "Pending Instructors"
            });
        } catch (Throwable $error) {
            Storage::disk(TeacherForm::DISK)->delete($new);
            throw $error;
        }
        Storage::disk(TeacherForm::DISK)->delete(array_diff(array_column($old->files ?? [], 'path'), array_column($files, 'path')));
        $request->session()->forget(self::VIDEO);
        OfficeNotice::teacherForm($user);

        return $this->finish($request);
    }

    /* GET /admin/instructor-form/{form}/files/{number} */
    public function file(TeacherForm $form, int $number): Response
    {
        $file = $form->files[$number] ?? abort(404);
        $disk = Storage::disk(TeacherForm::DISK);
        abort_unless($disk->exists($file['path']), 404);

        // Sends a part of a video when the browser asks for one
        $response = new BinaryFileResponse($disk->path($file['path']), 200, [
            'Content-Type' => (self::DOCUMENTS + self::VIDEOS)[strtolower(pathinfo($file['path'], PATHINFO_EXTENSION))] ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setContentDisposition('inline', $file['name'], str_replace(['%', '/', '\\'], ' ', Str::ascii($file['name'])));
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    /* GET /admin/instructor-form */
    public function edit(): View
    {
        return view('site.website.teacher-form', ['settings' => TeacherForm::settings(), 'most' => self::MOST_DOCUMENTS]);
    }

    /* PUT /admin/instructor-form */
    public function update(Request $request): RedirectResponse
    {
        $request->validate(['documents' => 'nullable|string|max:1000', 'items' => 'array', 'items.*' => Rule::in(array_keys(TeacherForm::CHOICES))]);
        $lines = array_map(fn ($line) => trim(preg_replace('/\s+/u', ' ', $line)), preg_split('/\R/u', (string) $request->input('documents')));
        $documents = array_values(array_unique(array_filter($lines, fn ($line) => $line !== '')));
        if (count($documents) > self::MOST_DOCUMENTS || max([0, ...array_map('mb_strlen', $documents)]) > 60) {
            throw ValidationException::withMessages(['documents' => AdminLanguage::pick(
                'সর্বোচ্চ ৬টি নাম, প্রতিটি ৬০ অক্ষরের মধ্যে।', 'At most 6 names, each of at most 60 letters.',
            )]);
        }
        TeacherForm::saveSettings($request->boolean('isOn'), $documents, $request->input('items', []));
        ToastMagic::success(AdminLanguage::pick('সেভ হয়েছে', 'Saved'));

        return redirect()->route('admin.instructor-form.edit');
    }

    private function canSend(User $user, ?TeacherForm $form, bool $isOn): bool
    {
        return ! $user->is_approved && $isOn && (! $form || $user->rejection_reason !== null);
    }

    private function finish(Request $request): RedirectResponse|JsonResponse
    {
        return $request->expectsJson() ? response()->json(['ok' => true]) : redirect()->route('instructor.application');
    }

    /* [what was typed and chosen, the files this form should have] */
    private function read(Request $request, array $settings, array $kept, array $before, bool $hasVideo): array
    {
        $items = $settings['items'];
        $digits = fn (string $field) => strtr(trim((string) $request->string($field)), array_combine(['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'], range(0, 9)));
        $previous = trim((string) $request->string('previous'));
        $request->merge([
            'phone' => $digits('phone'),
            'nid' => strtoupper(str_replace([' ', '-'], '', $digits('nid'))),
            'tin' => str_replace([' ', '-'], '', $digits('tin')) ?: null,
            'whatsapp' => self::whatsApp($digits('whatsapp')),
            'previous' => $previous === '' || preg_match('~^[a-z]+:~i', $previous) ? ($previous ?: null) : "https://$previous",
        ]);

        $isPassport = $request->input('id_type') === 'passport';
        $rule = fn (string $item, string ...$rules) => $items[$item] === 'off' ? ['exclude'] : [$items[$item] === 'required' ? 'required' : 'nullable', ...$rules];
        $rules = [
            'full_name' => 'required|string|min:3|max:100',
            'id_type' => 'required|in:nid,passport',
            'nid' => ['required', $isPassport ? 'regex:/^[A-Z0-9]{6,12}$/D' : 'regex:/^(\d{10}|\d{13}|\d{17})$/D'],
            'tin' => $rule('tin', 'regex:/^\d{12}$/D'),
            'phone' => ['required', 'regex:/^\+?\d[\d\s-]{7,18}$/D'],
            'address_type' => $rule('address', 'in:utility,bank'),
            'whatsapp' => $rule('whatsapp', 'max:200', 'regex:~^https://(wa\.me|(api\.|www\.|chat\.)?whatsapp\.com)/[^\s"<>]+$~iD'),
            'previous' => $rule('previous', 'string', 'max:300', 'url:http,https'),
            'note' => 'nullable|string|max:1000',
            'agree' => 'accepted',
        ];
        $messages = [
            'nid.regex' => $isPassport ? 'Please check the passport number.' : 'An NID number has 10, 13 or 17 digits.',
            'phone.regex' => 'Please check the phone number.',
            'tin.regex' => 'A TIN has 12 digits.',
            'tin.required' => 'Please write the TIN too.',
            'agree.accepted' => 'Please read both pages and tick this box.',
            'whatsapp.regex' => 'A number like 01711223344, or a link like https://wa.me/8801711223344.',
            'previous.url' => 'Please check this link.',
        ];

        // Who has a TIN sends the number and the certificate
        $hasTin = $items['tin'] !== 'off' && ($request->filled('tin') || $request->hasFile('files.tin'));
        if ($hasTin) {
            $rules['tin'][0] = 'required';
        }
        $dates = [];
        foreach (['bank', 'address'] as $key) {
            if ($items[$key] === 'off' || ($items[$key] === 'optional' && ! $request->hasFile("files.$key") && ! isset($kept[$key]))) {
                continue;
            }
            if (isset($kept[$key]) && ! $request->hasFile("files.$key")) {
                // It was new enough when it was sent
                $dates += array_intersect_key($before, array_flip($key === 'bank' ? ['bank_from', 'bank_to'] : ['address_date']));
                continue;
            }
            [$newRules, $newMessages] = $this->dateRules($key, $request->input('address_type') === 'bank', (string) $request->string('bank_to'));
            $rules += $newRules;
            $messages += $newMessages;
        }
        $wanted = [];
        foreach (TeacherForm::files($settings) as $key => $file) {
            $isOther = $file['for'] !== null && $file['for'] !== ($isPassport ? 'passport' : 'nid');
            if ($isOther || ($key === 'tin' && ! $hasTin && ! $file['isRequired'])) {
                continue;
            }
            $wanted[$key] = $file['title'];
            $isRequired = ($file['isRequired'] || $key === 'tin') && ! isset($kept[$key]);
            if ($key === 'video') {
                if ($isRequired && ! $hasVideo) {
                    $rules['video'] = 'required';
                    $messages['video.required'] = 'Please choose this file.';
                }
                continue;
            }
            $types = $key === 'selfie' ? self::PICTURES : self::DOCUMENTS;
            $rules["files.$key"] = $this->rules($types, self::MOST_MB, $isRequired);
            $messages += $this->messages("files.$key", $types, self::MOST_MB);
        }
        $form = $request->validate($rules, $messages, [
            'full_name' => 'full name', 'nid' => $isPassport ? 'passport number' : 'NID number', 'tin' => 'TIN',
            'phone' => 'phone number', 'address_type' => 'kind of proof', 'bank_from' => 'first date', 'bank_to' => 'last date', 'address_date' => 'date', 'whatsapp' => 'WhatsApp', 'previous' => 'video link',
        ]);

        return [$form + $dates, $wanted];
    }

    private static function today(): CarbonImmutable
    {
        return CarbonImmutable::today(config('website.timezone'));
    }

    /* The statement has the last 90 days, a bill is of this month: [rules, messages] */
    private function dateRules(string $key, bool $isStatement, string $lastDate): array
    {
        $today = self::today();
        $day = fn (CarbonImmutable $date) => $date->format('j M Y');
        if ($key === 'address') {
            $first = $isStatement ? $today->subDays(self::STATEMENT_DAYS) : $today->startOfMonth();
            $text = $isStatement ? 'The statement must be from the last '.self::STATEMENT_DAYS.' days.' : "The bill must be of this month ({$today->format('F Y')}).";

            return [
                ['address_date' => "bail|required|date_format:Y-m-d|after_or_equal:{$first->toDateString()}|before_or_equal:{$today->toDateString()}"],
                ['address_date.after_or_equal' => $text, 'address_date.before_or_equal' => $text],
            ];
        }
        $oldest = $today->subDays(self::STATEMENT_AGE);
        $last = preg_match('/^\d{4}-\d\d-\d\d$/D', $lastDate) && strtotime($lastDate) ? CarbonImmutable::parse($lastDate) : $today;
        $first = $last->subDays(self::STATEMENT_DAYS - 2); // "3 months" can be 89 days, with both ends

        return [
            [
                'bank_from' => "bail|required|date_format:Y-m-d|before_or_equal:{$first->toDateString()}",
                'bank_to' => "bail|required|date_format:Y-m-d|after_or_equal:{$oldest->toDateString()}|before_or_equal:{$today->toDateString()}",
            ],
            [
                'bank_from.before_or_equal' => 'The statement must have '.self::STATEMENT_DAYS." days: from {$day($first)} or earlier.",
                'bank_to.after_or_equal' => "This statement is too old. It must go to {$day($oldest)} or later.",
                'bank_to.before_or_equal' => 'This date has not come yet.',
            ],
        ];
    }

    private function rules(array $types, int $mostMb, bool $isRequired): string
    {
        $names = implode(',', array_keys($types));

        return ($isRequired ? 'required' : 'nullable')."|file|extensions:$names|mimetypes:".implode(',', array_unique([...array_values($types), ...(isset($types['doc']) ? self::WORD_SIGNS : [])])).'|max:'.self::mostMb($mostMb) * 1024;
    }

    private function messages(string $field, array $types, int $mostMb): array
    {
        $kinds = 'Only '.strtoupper(implode(', ', array_diff(array_keys($types), ['jpeg']))).'.';
        $size = 'At most '.self::mostMb($mostMb).' MB.';

        return [
            "$field.required" => 'Please choose this file.', "$field.extensions" => $kinds, "$field.mimetypes" => $kinds,
            "$field.max" => $size, "$field.uploaded" => "The file did not arrive. $size",
        ];
    }

    /* The server may allow less than we do */
    private static function mostMb(int $most): int
    {
        return max(1, min($most, (int) floor(UploadedFile::getMaxFilesize() / 1024 / 1024)));
    }

    /* A number becomes the link that opens the chat */
    private static function whatsApp(string $text): ?string
    {
        $number = preg_replace('/[\s()+-]+/', '', $text);
        if (preg_match('/^\d{8,15}$/D', $number)) {
            $number = preg_replace('/^00/', '', $number);

            return 'https://wa.me/'.(preg_match('/^01[3-9]\d{8}$/D', $number) ? "88$number" : $number);
        }

        return $text === '' || preg_match('~^[a-z]+:~i', $text) ? ($text ?: null) : "https://$text";
    }

    /* [the files of the form, the paths of the new ones]. What was not chosen again stays as it was */
    private function store(array $files, array $wanted, array $kept, ?array $video): array
    {
        $all = $new = [];
        foreach ($wanted as $key => $title) {
            if ($key === 'video' && $video) {
                $path = TeacherForm::FOLDER.'/'.basename($video['path']);
                Storage::disk(TeacherForm::DISK)->move($video['path'], $path);
                $file = ['name' => $video['name'], 'size' => $video['size'], 'path' => $path];
                $new[] = $path;
            } elseif (isset($files[$key])) {
                $file = $this->describe($files[$key], TeacherForm::FOLDER);
                $new[] = $file['path'];
            } elseif (isset($kept[$key])) {
                $file = $kept[$key];
            } else {
                continue;
            }
            $all[] = ['key' => $key, 'title' => $title] + $file;
        }

        return [$all, $new];
    }

    private function describe(UploadedFile $file, string $folder): array
    {
        return [
            'name' => mb_substr(preg_replace('/[\x00-\x1f\/\\\\"%]+/u', ' ', $file->getClientOriginalName()) ?? 'file', -150),
            'size' => $file->getSize(),
            // The type was checked, so the name on the disk can keep the ending
            'path' => $file->storeAs($folder, Str::random(40).'.'.strtolower($file->getClientOriginalExtension()), TeacherForm::DISK)
                ?: throw new RuntimeException('The file was not saved'),
        ];
    }

    private function forgetVideo(Request $request): void
    {
        $video = $request->session()->pull(self::VIDEO);
        if ($video) {
            Storage::disk(TeacherForm::DISK)->delete($video['path']);
        }
    }
}
