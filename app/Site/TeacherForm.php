<?php

namespace App\Site;

use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/* The name, NID or passport and documents of a new teacher, for the review. The admin can turn the form off and chooses
   what it asks for. The numbers are encrypted in the database, and the files are never open to the public */
class TeacherForm extends Model
{
    public const DISK = 'local';

    public const FOLDER = 'site-teacher-forms';

    private const SETTING = 'site_teacher_form';

    /* What the form can ask for besides the name and the NID or passport: [English, Bangla, how it is at first] */
    public const ITEMS = [
        'selfie' => ['Own selfie photo', 'নিজের সেলফি ছবি', 'required'],
        'video' => ['Own 30 second video', 'নিজের ৩০ সেকেন্ডের ভিডিও', 'required'],
        'bank' => ['Bank statement (last 90 days)', 'ব্যাংক স্টেটমেন্ট (শেষ ৯০ দিন)', 'required'],
        'tin' => ['TIN', 'টিআইএন (TIN)', 'optional'],
        'address' => ['Address verification (utility bill or bank statement)', 'ঠিকানা যাচাই (ইউটিলিটি বিল বা ব্যাংক স্টেটমেন্ট)', 'required'],
        'cv' => ['CV', 'সিভি (CV)', 'required'],
        'whatsapp' => ['WhatsApp number or link', 'হোয়াটসঅ্যাপ নম্বর বা লিংক', 'required'],
        'previous' => ['Previous mentorship video link', 'আগের মেন্টরশিপ ভিডিওর লিংক', 'optional'],
    ];

    /* What is written besides the name and the number. All of it is encrypted */
    public const DETAILS = ['phone', 'whatsapp', 'bank_from', 'bank_to', 'tin', 'address_type', 'address_date', 'previous', 'note'];

    public const CHOICES = ['required' => ['Required', 'লাগবেই'], 'optional' => ['Optional', 'না দিলেও চলবে'], 'off' => ['Do not ask', 'চাইব না']];

    protected $table = 'site_teacher_forms';

    protected $guarded = ['id'];

    protected $hidden = ['nid', 'details'];

    protected $casts = ['nid' => 'encrypted', 'details' => 'encrypted:array', 'files' => 'array', 'sent_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleted(fn (TeacherForm $form) => Storage::disk(self::DISK)->delete(array_column($form->files, 'path')));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return array{isOn: bool, documents: string[], items: array<string, string>} $documents are more files the admin asks for */
    public static function settings(): array
    {
        $saved = PlatformSetting::where('key', self::SETTING)->first()?->payload['value'] ?? [];

        return [
            'isOn' => $saved['isOn'] ?? true,
            'documents' => $saved['documents'] ?? [],
            'items' => array_intersect_key($saved['items'] ?? [], self::ITEMS) + array_map(fn ($item) => $item[2], self::ITEMS),
        ];
    }

    public static function saveSettings(bool $isOn, array $documents, array $items = []): void
    {
        PlatformSetting::updateOrCreate(
            ['key' => self::SETTING],
            ['group' => 'site', 'type' => 'array', 'payload' => ['value' => ['isOn' => $isOn, 'documents' => $documents, 'items' => array_intersect_key($items, self::ITEMS)]]]
        );
    }

    /* The files the form has: { key: { title, isRequired, for: 'nid', 'passport' or null for both } } */
    public static function files(array $settings): array
    {
        $titles = ['selfie' => self::ITEMS['selfie'][0], 'video' => self::ITEMS['video'][0], 'id' => '', 'bank' => self::ITEMS['bank'][0], 'tin' => 'TIN certificate', 'address' => 'Address proof', 'cv' => 'CV'];
        $id = [
            'id_front' => ['title' => 'NID (front side)', 'isRequired' => true, 'for' => 'nid'],
            'id_back' => ['title' => 'NID (back side)', 'isRequired' => true, 'for' => 'nid'],
            'passport' => ['title' => 'Passport (photo page)', 'isRequired' => true, 'for' => 'passport'],
        ];
        $files = [];
        foreach ($titles as $key => $title) {
            if ($key === 'id') {
                $files += $id;
            } elseif ($settings['items'][$key] !== 'off') {
                $files[$key] = ['title' => $title, 'isRequired' => $settings['items'][$key] === 'required', 'for' => null];
            }
        }
        foreach ($settings['documents'] as $title) {
            $files['more_'.substr(md5($title), 0, 12)] = ['title' => $title, 'isRequired' => true, 'for' => null];
        }

        return $files;
    }

    public function idName(): string
    {
        return $this->id_type === 'passport' ? 'Passport number' : 'NID number';
    }

    public function fileOf(string $key): ?array
    {
        return collect($this->files)->firstWhere('key', $key);
    }

    public static function isOn(): bool
    {
        return self::settings()['isOn'];
    }

    /* Where the application is: [text, colour of the badge] */
    public static function stateOf(User $teacher, ?self $form): array
    {
        return match (true) {
            ! $teacher->hasVerifiedEmail() => ['Email not confirmed', 'light'],
            $form !== null => ['Form sent', 'success'],
            self::isOn() => ['Form not sent yet', 'secondary'],
            default => ['Email confirmed', 'success'],
        };
    }
}
