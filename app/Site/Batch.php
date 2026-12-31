<?php

namespace App\Site;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/* A batch of an online or offline course: WEB-05. Every course counts its own batches, online and offline together, and
   a number never changes.

   The admin chooses draft, upcoming or open. The dates do the rest: from the first day the classes are running, after
   the last day the batch is finished. When it is full or running, the draft of the next batch is made. */
class Batch extends Model
{
    public const STATES = [
        'draft' => ['খসড়া', 'Draft'],
        'upcoming' => ['আসছে', 'Upcoming'],
        'open' => ['ভর্তি চলছে', 'Admission open'],
        'running' => ['ক্লাস চলছে', 'Classes running'],
        'finished' => ['শেষ', 'Finished'],
    ];

    public const MODES = ['online' => ['অনলাইন', 'Online'], 'offline' => ['অফলাইন', 'Offline']];

    /* In the order of our week */
    public const DAYS = [
        6 => ['শনি', 'Sat'], 0 => ['রবি', 'Sun'], 1 => ['সোম', 'Mon'], 2 => ['মঙ্গল', 'Tue'],
        3 => ['বুধ', 'Wed'], 4 => ['বৃহস্পতি', 'Thu'], 5 => ['শুক্র', 'Fri'],
    ];

    private const MONTHS = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];

    protected $table = 'site_batches';

    protected $guarded = ['id'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'days' => 'array', 'has_next' => 'boolean', 'seats' => 'integer'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /* "taken": the seats. A cancelled student has none */
    protected static function booted(): void
    {
        static::addGlobalScope('taken', fn (Builder $query) => $query->select('site_batches.*')->selectSub(
            DB::table('site_batch_students as s')->selectRaw('count(*)')
                ->whereColumn('s.batch_id', 'site_batches.id')
                ->whereNotExists(fn ($query) => $query->from('enrollments as e')
                    ->whereColumn('e.user_id', 's.user_id')->whereColumn('e.course_id', 's.course_id')
                    ->where('e.status', Enrollment::STATUS_CANCELLED)),
            'taken'
        ));
    }

    public static function today(): string
    {
        return now(config('website.timezone'))->toDateString();
    }

    public function state(): string
    {
        $today = self::today();

        return match (true) {
            $this->status === 'draft' => 'draft',
            $this->ends_on !== null && $this->ends_on->toDateString() < $today => 'finished',
            $this->starts_on !== null && $this->starts_on->toDateString() <= $today => 'running',
            default => $this->status,
        };
    }

    /* null: no limit */
    public function seatsLeft(): ?int
    {
        return $this->seats === null ? null : max(0, $this->seats - (int) $this->taken);
    }

    public function isFull(): bool
    {
        return $this->seatsLeft() === 0;
    }

    /* Can be ordered on the website */
    public function isOpen(): bool
    {
        return $this->state() === 'open' && ! $this->isFull();
    }

    /* Any batch that has not started yet and has no students can be deleted in one click */
    public function canDelete(): bool
    {
        return in_array($this->state(), ['draft', 'upcoming', 'open'], true) && (int) $this->taken === 0;
    }

    /* "Sat, Mon, Wed · 8:30 PM–10:00 PM" in both languages, or null when nothing is filled in */
    public function time(): ?array
    {
        $days = array_filter(self::DAYS, fn ($day) => in_array($day, $this->days, true), ARRAY_FILTER_USE_KEY);
        $clock = $this->time_from && $this->time_to;
        if (! $days && ! $clock) {
            return null;
        }
        [$bn, $en] = [implode(', ', array_column($days, 0)), implode(', ', array_column($days, 1))];

        return [
            'bn' => implode(' · ', array_filter([$bn, $clock ? self::clockBn($this->time_from).' – '.self::clockBn($this->time_to) : ''])),
            'en' => implode(' · ', array_filter([$en, $clock ? self::clock($this->time_from).' – '.self::clock($this->time_to) : ''])),
        ];
    }

    public static function dateText(?Carbon $date): ?array
    {
        return $date ? [
            'bn' => self::digits($date->format('j')).' '.self::MONTHS[$date->month - 1].' '.self::digits($date->format('Y')),
            'en' => $date->format('j F Y'),
        ] : null;
    }

    private static function clock(string $time): string
    {
        return Carbon::parse($time)->format('g:i A');
    }

    private static function clockBn(string $time): string
    {
        $hour = (int) $time;
        $part = match (true) {
            $hour < 4, $hour >= 20 => 'রাত',
            $hour < 6 => 'ভোর',
            $hour < 12 => 'সকাল',
            $hour < 15 => 'দুপুর',
            $hour < 18 => 'বিকেল',
            default => 'সন্ধ্যা',
        };

        return $part.' '.self::digits(Carbon::parse($time)->format('g:i'));
    }

    private static function digits(string $text): string
    {
        return strtr($text, ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']);
    }

    /* The last day: a course of 7 days that starts on the 1st ends on the 7th */
    public static function lastDay(int $course, Carbon $start): Carbon
    {
        $more = SiteDetail::of('course', $course);
        $days = (int) ($more['days'] ?? 0);

        return $days > 0
            ? $start->copy()->addDays($days - 1)
            : $start->copy()->addMonthsNoOverflow(max(1, (int) ($more['months'] ?? 1)))->subDay();
    }

    /* The online and offline courses: [id => title] */
    public static function courses(): Collection
    {
        $details = SiteDetail::allOf('course');

        return Course::where('status', '!=', 'archived')->orderBy('title')->get(['id', 'title', 'pricing_model', 'is_live_course'])
            ->filter(fn ($course) => CourseGroups::of($course, $details[$course->id] ?? []) === 'batch')
            ->pluck('title', 'id');
    }

    /* The first code of a course makes its first batch. Who is in the course already is in it, as "Batch 01".
       A mistake in the code can be changed as long as nobody saw it: all batches are drafts */
    public static function setCode(int $course, string $code): bool
    {
        return DB::transaction(function () use ($course, $code) {
            $old = DB::table('site_course_codes')->where('course_id', $course)->lockForUpdate()->first();
            if ($old) {
                $batches = self::where('course_id', $course)->get();
                if ($batches->contains(fn ($batch) => $batch->status !== 'draft' || $batch->taken > 0)) {
                    return false;
                }
                DB::table('site_course_codes')->where('course_id', $course)->update(['code' => $code, 'updated_at' => now()]);
                $batches->each(fn ($batch) => $batch->update(['name' => self::makeName($code, $batch->number)]));

                return true;
            }
            DB::table('site_course_codes')->insert(['course_id' => $course, 'code' => $code, 'created_at' => now(), 'updated_at' => now()]);

            $students = Enrollment::where('course_id', $course)->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->whereHas('user', fn ($query) => $query->where('role', 'student'))->get();
            $model = Course::find($course);
            $mode = CourseGroups::type($model, SiteDetail::of('course', $course)) === 'offline' ? 'offline' : 'online';
            $start = $students->min(fn ($one) => $one->enrolled_at ?? $one->created_at);
            $start = $start ? Carbon::parse($start)->startOfDay() : null;
            $batch = self::add($course, [
                'mode' => $mode,
                'status' => $start ? 'open' : 'draft',
                'starts_on' => $start,
                'ends_on' => $start ? self::lastDay($course, $start) : null,
                'days' => [],
            ]);
            $students->each(fn ($one) => $batch->put($one->user_id));
            self::prepareNext($course);

            return true;
        });
    }

    /* Ensures a course has a batch code before adding a batch, without creating an extra empty draft */
    public static function ensureCode(int $course, string $suggested): void
    {
        if (self::code($course) !== null) {
            return;
        }
        $hasStudents = Enrollment::where('course_id', $course)
            ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
            ->whereHas('user', fn ($query) => $query->where('role', 'student'))
            ->exists();
        if ($hasStudents) {
            self::setCode($course, $suggested);

            return;
        }
        DB::table('site_course_codes')->insertOrIgnore([
            'course_id' => $course,
            'code' => $suggested,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function code(int $course): ?string
    {
        return DB::table('site_course_codes')->where('course_id', $course)->value('code');
    }

    /* The row of the code is locked, so two new batches never get the same number */
    public static function add(int $course, array $values): self
    {
        return DB::transaction(function () use ($course, $values) {
            $code = DB::table('site_course_codes')->where('course_id', $course)->lockForUpdate()->first();
            $number = $code->last_number + 1;
            DB::table('site_course_codes')->where('course_id', $course)->update(['last_number' => $number]);

            return self::create(['course_id' => $course, 'number' => $number, 'name' => self::makeName($code->code, $number)] + $values);
        });
    }

    private static function makeName(string $code, int $number): string
    {
        return sprintf('%s-%02d', $code, $number);
    }

    /* Any batch that has not started yet and has no students can be removed. When it was the last one, its number is free again */
    public function remove(): bool
    {
        return DB::transaction(function () {
            $code = DB::table('site_course_codes')->where('course_id', $this->course_id)->lockForUpdate()->first();
            if (! in_array($this->state(), ['draft', 'upcoming', 'open'], true)
                || DB::table('site_batch_students')->where('batch_id', $this->id)->exists()) {
                return false;
            }
            $this->delete();
            if ($code && $code->last_number === $this->number) {
                DB::table('site_course_codes')->where('course_id', $this->course_id)->update(['last_number' => max(0, $this->number - 1)]);
            }

            return true;
        });
    }

    /* Puts a student in this batch, also out of another one of the course */
    public function put(int $user): void
    {
        DB::table('site_batch_students')->upsert(
            [['batch_id' => $this->id, 'user_id' => $user, 'course_id' => $this->course_id, 'created_at' => now(), 'updated_at' => now()]],
            ['user_id', 'course_id'],
            ['batch_id', 'updated_at']
        );
    }

    /* A student has paid: into the ordered batch, or into the next one that is open. When there is none, or when nobody
       knows if it is online or offline, the student waits in "Without batch" for the admin.
       $name  the batch of the order */
    public static function place(int $user, int $course, ?string $mode = null, ?string $name = null): void
    {
        DB::transaction(function () use ($user, $course, $mode, $name) {
            if (! DB::table('site_course_codes')->where('course_id', $course)->lockForUpdate()->exists()) {
                return;
            }
            $batches = self::where('course_id', $course)->orderBy('number')->lockForUpdate()->get();
            $now = DB::table('site_batch_students')->where(['user_id' => $user, 'course_id' => $course])->lockForUpdate()->value('batch_id');
            $isAgain = $name !== null && $batches->firstWhere('id', $now)?->state() === 'finished'; // bought a second time
            if ($now && ! $isAgain) {
                return;
            }
            $ordered = $batches->first(fn ($batch) => $batch->name === $name && ! $batch->isFull() && ! in_array($batch->state(), ['draft', 'finished'], true));
            $modes = $batches->filter(fn ($batch) => $batch->state() !== 'finished')->pluck('mode')->unique();
            $mode ??= $modes->count() === 1 ? $modes->first() : null;
            $batch = $ordered ?? $batches->first(fn ($batch) => $batch->isOpen() && $batch->mode === $mode);
            $batch?->put($user);
        });
        self::prepareNext($course);
    }

    /* A batch that is full or running closes the admission: the admin finds the draft of the next one, with the same
       times and seats, and only gives the dates */
    public static function prepareNext(?int $course = null): void
    {
        $ready = fn (Builder $query) => $query->where('has_next', false)->where('status', '!=', 'draft')
            ->when($course, fn ($query) => $query->where('course_id', $course));

        foreach ($ready(self::query())->get() as $batch) {
            if (! $batch->isFull() && ! in_array($batch->state(), ['running', 'finished'], true)) {
                continue;
            }
            DB::transaction(function () use ($batch) {
                DB::table('site_course_codes')->where('course_id', $batch->course_id)->lockForUpdate()->first();
                if (! self::whereKey($batch->id)->where('has_next', false)->lockForUpdate()->exists()) {
                    return; // another request was faster
                }
                $batch->update(['has_next' => true]);
                $hasOther = self::where(['course_id' => $batch->course_id, 'mode' => $batch->mode])->where('number', '>', $batch->number)->exists();
                if (! $hasOther) {
                    self::add($batch->course_id, ['status' => 'draft'] + $batch->only(['mode', 'days', 'time_from', 'time_to', 'seats']));
                }
            });
        }
    }

    /* What the website shows: [course id => the batches that are open or come next]. Empty: no admission right now.
       A course without a code is not here, and has the dates that are the same for all courses */
    public static function forWebsite(): Collection
    {
        self::prepareNext();
        $batches = self::orderBy('number')->get()->groupBy('course_id');

        return DB::table('site_course_codes')->pluck('course_id')->mapWithKeys(fn ($course) => [$course => ($batches[$course] ?? collect())
            ->filter(fn ($batch) => in_array($batch->state(), ['open', 'upcoming'], true))
            ->map(fn ($batch) => array_filter([
                'name' => $batch->name,
                'mode' => $batch->mode,
                'status' => $batch->isFull() ? 'full' : $batch->state(),
                'startDate' => self::dateText($batch->starts_on),
                'time' => $batch->time(),
                'seats' => $batch->seats,
                'seatsLeft' => $batch->seatsLeft(),
            ], fn ($value) => $value !== null))->values()->all()]);
    }

    /* After every change of an enrolment, also the ones the dashboard makes itself */
    public static function enrolled(Enrollment $enrollment): void
    {
        if (! in_array($enrollment->status, [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED], true)
            || (! $enrollment->wasRecentlyCreated && ! $enrollment->wasChanged('status'))) {
            return;
        }
        Roll::giveMissing($enrollment->user_id);
        if ($enrollment->user?->role === 'student') {
            self::place($enrollment->user_id, $enrollment->course_id);
        }
    }

    /* The batches of a student: [course id => batch] */
    public static function ofStudent(int $user): Collection
    {
        $ids = DB::table('site_batch_students')->where('user_id', $user)->pluck('batch_id');

        return self::with('course:id,title')->whereIn('id', $ids)->get()->keyBy('course_id');
    }
}
