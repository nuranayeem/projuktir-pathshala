<?php

namespace App\Site;

use App\Models\BlogPost;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/* The messages in the database of the website: server/src/controllers/admin/messagesController.js */
class MessageInbox
{
    public const KINDS = [
        'contact' => ['যোগাযোগ', 'Contact'],
        'seminar' => ['সেমিনার', 'Seminar'],
        'newsletter' => ['নিউজলেটার', 'Newsletter'],
        'comment' => ['ব্লগ কমেন্ট', 'Blog comment'],
    ];

    private const UNREAD = 'site.messages.unread';

    /* null when the website does not answer */
    public static function ask(string $method, string $path, array $data = []): ?Response
    {
        try {
            return self::website()->$method($path, $data);
        } catch (ConnectionException) {
            return null;
        }
    }

    /* For the menu of every admin page, so it must never be slow or break one */
    public static function countUnread(): int
    {
        try {
            return (int) Cache::remember(self::UNREAD, 60, function () {
                try {
                    return (int) self::website(2)->get('/inbox/unread')->json('all');
                } catch (Throwable) {
                    return 0;
                }
            });
        } catch (Throwable) {
            return 0;
        }
    }

    public static function forgetUnread(): void
    {
        Cache::forget(self::UNREAD);
    }

    /* What the pages show of each: { kind, id, isRead, name, email, phone, subject, message, link, time }
       $items: the ones of the API */
    public static function describe(array $items): array
    {
        $posts = BlogPost::whereIn('slug', array_column($items, 'post'))->pluck('title', 'slug');

        return array_map(function (array $item) use ($posts) {
            $text = [
                'seminar' => ['subject' => self::pick($item['seminar'] ?? []), 'message' => self::describeSeminar($item)],
                'comment' => ['subject' => $posts[$item['post'] ?? ''] ?? $item['post'] ?? ''],
                'newsletter' => ['subject' => AdminLanguage::pick('নতুন পোস্টের খবর ইমেইলে চান', 'Wants new blog posts by email')],
            ][$item['kind']] ?? [];

            return $text + $item + [
                'name' => $item['email'] ?? '', 'email' => null, 'phone' => null, 'subject' => '', 'message' => '',
                'link' => isset($item['post']) ? config('website.url').'/blog/'.rawurlencode($item['post']) : null,
            ];
        }, $items);
    }

    public static function time(string|Carbon $time, string $format = 'M j, Y g:i A'): string
    {
        return Carbon::parse($time)->timezone(config('website.timezone'))->format($format);
    }

    private static function describeSeminar(array $item): string
    {
        $date = isset($item['seminarDate']) ? self::time($item['seminarDate']) : '';

        return AdminLanguage::pick("সেমিনারে আসতে চান: $date", "Wants to come to the seminar on $date");
    }

    private static function pick(array $text): string
    {
        return AdminLanguage::pick($text['bn'] ?? '', $text['en'] ?? '');
    }

    private static function website(int $seconds = 20): PendingRequest
    {
        return Http::baseUrl(config('website.url').'/api/admin')
            ->withHeaders(['X-Dashboard-Key' => config('website.key')])
            ->acceptJson()
            ->connectTimeout(min($seconds, 5))
            ->timeout($seconds);
    }
}
