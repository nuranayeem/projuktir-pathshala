<?php

namespace App\Site;

use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/* The extra fields of the courses, mentors, posts and categories (config/site.php). They have their own
   pages, so the forms of the dashboard stay as they are. */
class DetailController
{
    public function index(Request $request, string $type): View
    {
        $details = SiteDetail::allOf($type);

        $items = $this->items($type);

        // The courses are in two parts, as on the website
        $groups = [];
        $group = null;
        if ($type === 'course') {
            $parts = $items->groupBy(fn ($course) => CourseGroups::of($course, $details[$course->id] ?? []));
            $groups = array_map(fn ($id) => count($parts[$id] ?? []), array_combine(array_keys(CourseGroups::NAMES), array_keys(CourseGroups::NAMES)));
            $group = $request->query('group') === 'recorded' ? 'recorded' : 'batch';
            $items = $parts[$group] ?? collect();
        }

        return view('site.website.details', [
            'type' => $type,
            'settings' => config("site.$type"),
            'groups' => $groups,
            'group' => $group,
            'items' => $items->map(fn ($item) => [
                'id' => $item->getKey(),
                'name' => $item->{config("site.$type.title")},
                'isFilled' => isset($details[$item->getKey()]),
            ]),
        ]);
    }

    public function edit(string $type, int $id): View
    {
        $item = $this->items($type)->findOrFail($id);
        $settings = config("site.$type");

        return view('site.website.detail', [
            'type' => $type,
            'settings' => $settings,
            'id' => $id,
            'name' => $item->{$settings['title']},
            'saved' => SiteDetail::of($type, $id),
            'choices' => $this->choices($settings['fields']),
        ]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $this->items($type)->findOrFail($id);
        $request->validate(['site' => 'required|array']);
        SiteDetail::store($type, $id, $request->input('site'));
        ToastMagic::success(AdminLanguage::pick('সেভ হয়েছে', 'Saved'));

        return redirect()->route('admin.website.details.edit', [$type, $id]);
    }

    private function items(string $type)
    {
        $items = config("site.$type.model")::query()->orderByDesc('id');
        if ($type === 'mentor') {
            $items->where('role', 'instructor');
        }

        return $items->get();
    }

    /* The options of every select: [field => [value => text]] */
    private function choices(array $fields): array
    {
        $choices = [];
        foreach ($fields as $name => $field) {
            $options = $field['choices'] ?? null;
            $choices[$name] = match (true) {
                $options === 'mentors' => SiteContent::publicMentors()
                    ->mapWithKeys(fn ($mentor) => [SiteContent::mentorId(...$mentor) => $mentor[0]->name])->all(),
                $options === 'courses' => SiteContent::publicCourses()->orderBy('title')->pluck('title', 'id')->all(),
                is_array($options) => array_map(fn ($text) => AdminLanguage::pick(...$text), $options),
                default => [],
            };
        }

        return $choices;
    }
}
