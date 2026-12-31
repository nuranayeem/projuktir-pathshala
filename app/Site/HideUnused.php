<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* Parts of EduEx that do nothing on the website: they belong to its own public pages, which are not used. Whoever fills
   them in waits for something that never comes, so they are not in the menus. The pages are still there: with
   WEBSITE_SHOW_UNUSED=true in .env everything is back. Changed in the finished page, as in AddMenuItem.php */
class HideUnused
{
    /* The end of the addresses. The menus have the page to use instead:
       frontend/…, custom-pages, banners, blog-comments, newsletter, contact: "Edit website" and "Messages" */
    private const MENU = [
        'admin/bundles', 'admin/events', 'admin/frontend/[a-z/-]+', 'admin/custom-pages', 'admin/banners', 'admin/subscription-plans', 'admin/subscriptions',
        'admin/blog-comments', 'admin/settings/newsletter', 'instructor/bundles', 'instructor/events', 'instructor/subscription-sales',
        'student/subscription', 'student/events/bookings',
    ];

    private const SETTINGS = ['admin/settings/tax', 'admin/settings/contact'];

    /* What the checkout of the website has. The other gateways of EduEx are on the page too, with a note */
    private const GATEWAYS = ['eps', 'bkash', 'offline'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! $request->is('admin', 'admin/*', 'instructor/*', 'student/*') || ! AddMenuItem::isPage($response)
            || config('website.url') === '' || config('website.show_unused')) {
            return $response;
        }
        $html = $this->clean($response->getContent());
        $html = match ($request->route()?->getName()) {
            'admin.settings.index' => $this->hideCards($html, 'col-lg-4 col-md-6 mb-4', fn ($card) => preg_match('~href="[^"]*/('.implode('|', self::SETTINGS).')"~', $card)),
            'admin.settings.gateways.index' => $this->noteOthers($this->nameCash($html)),
            default => $html,
        };
        $view = $response->original ?? null;
        $response->setContent($html);
        $response->original = $view; // as in AddMenuItem

        return $response;
    }

    private function clean(string $html): string
    {
        $inside = '(?:(?!</?li\b).)*+'; // nothing of another item
        $address = implode('|', self::MENU);
        $html = preg_replace("~<li\b[^>]*>(?=$inside</li>)(?=(?:(?!</?li\b).)*?href=\"[^\"]*/(?:$address)\")$inside</li>~s", '', $html) ?? $html;

        // A menu that has nothing left
        return preg_replace("~<li\s+class=\"dropdown[^>]*>(?:(?!</?li\b|<ul\b).)*+<ul class=\"dropdown-menu\">\s*</ul>\s*</li>~s", '', $html) ?? $html;
    }

    /* The cards of a page stand one after another, each in a <div class="$class"> */
    private function hideCards(string $html, string $class, Closure $isHidden): string
    {
        $parts = explode($start = "<div class=\"$class\">", $html);
        $last = array_key_last($parts);

        foreach ($parts as $number => $part) {
            if ($number > 0 && $isHidden($part)) {
                // The end of the page is in the last part: that card is only not shown
                $parts[$number] = $number === $last ? "<div class=\"$class\" hidden>$part" : '';
            } elseif ($number > 0) {
                $parts[$number] = $start.$part;
            }
        }

        return implode('', $parts);
    }

    /* So nobody waits for a payment that the checkout does not offer */
    private function noteOthers(string $html): string
    {
        $note = AdminLanguage::pick('ওয়েবসাইটের চেকআউটে এটি এখনো যুক্ত নয়। চালু করলেও শিক্ষার্থীরা দেখবে না।', 'Not in the checkout of the website yet. Students do not see it, even when it is switched on.');

        return preg_replace('~(<form action="[^"]*/gateways/(?!(?:'.implode('|', self::GATEWAYS).')")[^"]+".*?</label>\s*</div>)~s', '$1<small class="text-warning d-block mb-3">'.e($note).'</small>', $html) ?? $html;
    }

    /* "Offline" is the cash payment of the website */
    private function nameCash(string $html): string
    {
        $note = AdminLanguage::pick('ওয়েবসাইটের "ক্যাশ পেমেন্ট"। বন্ধ করলে চেকআউটে আর দেখাবে না।', 'This is "Cash Payment" on the website. Switched off, it is not in the checkout.');

        return preg_replace('~(<form action="[^"]*/gateways/offline".*?</label>\s*</div>)~s', '$1<small class="text-muted d-block mt-2">'.e($note).'</small>', $html, 1) ?? $html;
    }
}
