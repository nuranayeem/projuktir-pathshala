<?php

namespace App\Site;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/* The roll number of a student: PPI-12260026 is PPI, the month and year it was given, and a serial number that never
   starts again. A student has one, for all courses. It comes with the first paid course, and no number is used twice. */
class Roll
{
    private const OPEN = [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED];

    public static function of(int $user): ?string
    {
        return self::ofMany([$user])->get($user);
    }

    /* [user id => roll] */
    public static function ofMany(iterable $users): Collection
    {
        return DB::table('site_rolls')->whereIn('user_id', $users)->pluck('roll', 'user_id');
    }

    /* The row of site_numbers is locked, so two payments at the same time wait for each other */
    private static function give(int $user, Carbon $day): void
    {
        DB::transaction(function () use ($user, $day) {
            $serial = DB::table('site_numbers')->where('name', 'roll')->lockForUpdate()->value('last') + 1;
            if (DB::table('site_rolls')->where('user_id', $user)->lockForUpdate()->exists()) {
                return;
            }
            DB::table('site_rolls')->insert([
                'serial' => $serial,
                'roll' => sprintf('PPI-%s%04d', $day->format('my'), $serial),
                'user_id' => $user,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('site_numbers')->where('name', 'roll')->update(['last' => $serial]);
        });
    }

    /* Every student in a paid course who has no roll yet, or only this one. The dashboard can also open courses
       without telling us, for example the ones of a bundle */
    public static function giveMissing(?int $user = null): void
    {
        Enrollment::query()
            ->whereIn('status', self::OPEN)
            ->when($user, fn (Builder $query) => $query->where('user_id', $user))
            ->whereHas('user', fn (Builder $query) => $query->where('role', 'student'))
            ->whereHas('course', fn (Builder $query) => $query->where('pricing_model', '!=', 'free')->orWhereNull('pricing_model'))
            ->whereNotIn('user_id', DB::table('site_rolls')->select('user_id'))
            ->get(['id', 'user_id', 'enrolled_at', 'created_at'])
            ->map(fn ($enrollment) => [$enrollment->user_id, Carbon::parse($enrollment->enrolled_at ?? $enrollment->created_at ?? now())])
            ->sortBy(fn ($item) => $item[1]->getTimestamp())
            ->unique(fn ($item) => $item[0])
            ->each(fn ($item) => self::give($item[0], $item[1]->copy()->timezone(config('website.timezone'))));
    }
}
