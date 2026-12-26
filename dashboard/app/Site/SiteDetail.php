<?php

namespace App\Site;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/* The extra fields of one course, post, mentor or category. The fields: config/site.php */
class SiteDetail extends Model
{
    protected $fillable = ['type', 'item_id', 'data'];

    protected $casts = ['data' => 'array'];

    /* The fields of one item: ['months' => '6', …] */
    public static function of(string $type, ?int $id): array
    {
        return $id ? (self::where(['type' => $type, 'item_id' => $id])->first()?->data ?? []) : [];
    }

    /* The fields of all items of a type, by id */
    public static function allOf(string $type): Collection
    {
        return self::where('type', $type)->pluck('data', 'item_id');
    }

    /* Keeps only the known fields that are filled in */
    public static function store(string $type, int $id, array $values): void
    {
        $data = [];
        foreach (config("site.$type.fields") as $name => $field) {
            $kind = $field['kind'];
            $choices = $field['choices'] ?? null;
            $value = $values[$name] ?? null;
            if (! is_scalar($value) || trim((string) $value) === '') {
                continue;
            }
            if ($kind === 'number' && ! is_numeric($value)) {
                continue;
            }
            if ($kind === 'select' && is_array($choices) && ! isset($choices[$value])) {
                continue;
            }
            $data[$name] = trim((string) $value);
        }

        self::updateOrCreate(['type' => $type, 'item_id' => $id], ['data' => $data]);
    }
}
