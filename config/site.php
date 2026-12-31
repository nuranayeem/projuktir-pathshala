<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;

/* The extra fields for the website (Next.js), by type. Every text is [Bangla, English].

   name        of the list in "Edit website"
   note        what stands above the fields
   model       the model of the dashboard that has the fields, and "title": its field with the name
   new, edit   the forms with the main fields
   fields      kind: text, number, lines (one item on each line), textarea, html, select (with choices) */

$order = [
    'label' => ['তালিকায় অবস্থান', 'Place in the list'],
    'kind' => 'number',
    'hint' => ['১ সবার আগে। ফাঁকা রাখলে বাকিগুলোর পরে।', '1 comes first. Empty: after the others.'],
];
$nameEn = [
    'label' => ['নাম (ইংরেজি)', 'Name (English)'],
    'kind' => 'text',
    'hint' => ['ফাঁকা রাখলে দুই ভাষায় একই নাম দেখাবে।', 'Empty: the same name is shown in both languages.'],
];
$sameOrder = ['বাংলার মতো একই ক্রমে।', 'The same order as in Bangla.'];
$note = [
    'এই তথ্যগুলো শুধু ওয়েবসাইটের জন্য। কোনো ঘর ফাঁকা রাখা যায়।',
    'Only the website uses these fields. Every field can stay empty.',
];

return [
    'course' => [
        'name' => ['কোর্স', 'Courses'],
        'note' => $note,
        'model' => Course::class,
        'title' => 'title',
        'new' => 'admin.website.courses.create',
        'edit' => 'admin.website.courses.edit',
        'fields' => [
            'type' => ['label' => ['কোর্সের ধরন', 'Course type'], 'kind' => 'select', 'choices' => [
                'live' => ['অনলাইন লাইভ', 'Online live'],
                'offline' => ['অফলাইন', 'Offline'],
                'video' => ['রেকর্ডেড', 'Recorded'],
                'free' => ['ফ্রি', 'Free'],
            ]],
            'label' => ['label' => ['কার্ডের লেবেল', 'Label on the card'], 'kind' => 'select', 'choices' => [
                'best' => ['বেস্টসেলার', 'Bestseller'],
                'new' => ['নতুন', 'New'],
            ]],
            'short_title' => ['label' => ['ছোট শিরোনাম', 'Short title'], 'kind' => 'text', 'hint' => ['ছোট জায়গার জন্য। ফাঁকা রাখলে পুরো শিরোনাম।', 'For small places. Empty: the title.']],
            'months' => ['label' => ['কত মাসের কোর্স', 'Length in months'], 'kind' => 'number'],
            'days' => ['label' => ['কত দিনের কোর্স', 'Length in days'], 'kind' => 'number', 'hint' => ['শুধু এক মাসের ছোট কোর্সের জন্য, যেমন ৭। ফাঁকা রাখলে মাস দেখাবে।', 'Only for a course shorter than a month, for example 7. Empty: the months are shown.']],
            'classes' => ['label' => ['ক্লাসের সংখ্যা', 'Number of classes'], 'kind' => 'number', 'hint' => ['ফাঁকা রাখলে কারিকুলামের লেসন গোনা হবে।', 'Empty: the lessons of the curriculum are counted.']],
            'description_en' => ['label' => ['বিবরণ (ইংরেজি)', 'Description (English)'], 'kind' => 'textarea'],
            'learn_en' => ['label' => ['যা শিখবেন (ইংরেজি)', 'What students will learn (English)'], 'kind' => 'lines', 'hint' => $sameOrder],
            'tools' => ['label' => ['টুলস', 'Tools'], 'kind' => 'lines', 'hint' => ['যেমন: Figma', 'For example: Figma']],
            'jobs_en' => ['label' => ['কোর্স শেষে চাকরি (ইংরেজি)', 'Jobs after the course (English)'], 'kind' => 'lines', 'hint' => $sameOrder],
            'jobs' => ['label' => ['কোর্স শেষে চাকরি (বাংলা)', 'Jobs after the course (Bangla)'], 'kind' => 'lines'],
            'video' => ['label' => ['কোর্সের ভিডিও', 'Video of the course'], 'kind' => 'text', 'hint' => ['https:// দিয়ে শুরু হওয়া লিংক', 'A link that starts with https://']],
            'free_videos' => ['label' => ['ফ্রি লেসনের ভিডিও', 'Videos of the free lessons'], 'kind' => 'lines', 'hint' => ['https:// দিয়ে শুরু হওয়া লিংক', 'Links that start with https://']],
            'start_students' => ['label' => ['আগের শিক্ষার্থী', 'Students before'], 'kind' => 'number', 'hint' => ['নতুন ভর্তি এর সাথে যোগ হবে।', 'New enrolments are added to it.']],
            'start_rating' => ['label' => ['আগের রেটিং', 'Rating before'], 'kind' => 'number', 'hint' => ['১ থেকে ৫। নতুন রিভিউ এর সাথে হিসাব হবে।', '1 to 5. New reviews count with it.']],
            'start_reviews' => ['label' => ['আগের রিভিউ সংখ্যা', 'Reviews before'], 'kind' => 'number', 'hint' => ['কতজন ওই রেটিং দিয়েছেন।', 'How many gave that rating.']],
            'order' => $order,
        ],
    ],

    'mentor' => [
        'name' => ['মেন্টর', 'Mentors'],
        'note' => [
            'শুধু ছবি ও অনুমোদন আছে এমন মেন্টর ওয়েবসাইটে দেখা যায়।',
            'A mentor is on the website with a photo and an approved account.',
        ],
        'model' => User::class,
        'title' => 'name',
        'new' => 'admin.instructors.create',
        'edit' => 'admin.instructors.edit',
        'fields' => [
            'show' => ['label' => ['মেন্টর পেজে দেখাবে', 'On the mentors page'], 'kind' => 'select', 'choices' => ['yes' => ['হ্যাঁ', 'Yes'], 'no' => ['না', 'No']]],
            'name_en' => $nameEn,
            'role_en' => ['label' => ['পদবি (ইংরেজি)', 'Specialization (English)'], 'kind' => 'text'],
            'subject_en' => ['label' => ['বিষয় (ইংরেজি)', 'Subject (English)'], 'kind' => 'text'],
            'subject' => ['label' => ['বিষয় (বাংলা)', 'Subject (Bangla)'], 'kind' => 'text', 'hint' => ['ফাঁকা রাখলে পদবি দেখাবে।', 'Empty: the specialization.']],
            'about_en' => ['label' => ['পরিচিতি (ইংরেজি)', 'Bio (English)'], 'kind' => 'textarea'],
            'topics_en' => ['label' => ['যা শেখান (ইংরেজি)', 'Teaches (English)'], 'kind' => 'lines', 'hint' => $sameOrder],
            'topics' => ['label' => ['যা শেখান (বাংলা)', 'Teaches (Bangla)'], 'kind' => 'lines'],
            'skills' => ['label' => ['টুলস', 'Tools'], 'kind' => 'lines', 'hint' => ['যেমন: Figma', 'For example: Figma']],
            'color' => ['label' => ['ছবির পেছনের রং', 'Colour behind the photo'], 'kind' => 'select', 'choices' => [
                'blue' => ['নীল', 'Blue'],
                'red' => ['লাল', 'Red'],
                'dark' => ['গাঢ়', 'Dark'],
                'dark-red' => ['গাঢ় লাল', 'Dark red'],
            ]],
            'slug' => ['label' => ['পেজের ঠিকানা', 'Address of the page'], 'kind' => 'text', 'hint' => ['ছোট হাতের ইংরেজি: hasan দিলে /mentors/hasan', 'Small letters: hasan becomes /mentors/hasan']],
            'order' => $order,
        ],
    ],

    'post' => [
        'name' => ['ব্লগ পোস্ট', 'Blog posts'],
        'note' => [
            'ওয়েবসাইট পোস্টটি এভাবে পড়ে: প্রথম হেডিংয়ের আগের লেখা ভূমিকা, প্রতিটি হেডিং নতুন অংশ, প্রথম তালিকা “মূল কথা”, প্রথম উদ্ধৃতি আলাদা বক্সে, আর আড়াআড়ি দাগের পরের লেখা সমাপ্তি। লেখার ভেতরের ছবি ও মোটা অক্ষর ওয়েবসাইটে দেখা যায় না।',
            'The website reads a post like this: the text before the first heading is the intro, every heading starts a new part, the first list is the "Key points" box, the first quote is the quote, and the text after a horizontal line is the ending. Pictures and bold text inside the content are not shown there.',
        ],
        'model' => BlogPost::class,
        'title' => 'title',
        'new' => 'admin.blog-posts.create',
        'edit' => 'admin.blog-posts.edit',
        'fields' => [
            'title_en' => ['label' => ['শিরোনাম (ইংরেজি)', 'Title (English)'], 'kind' => 'text'],
            'excerpt_en' => ['label' => ['সারাংশ (ইংরেজি)', 'Excerpt (English)'], 'kind' => 'textarea'],
            'content_en' => ['label' => ['পুরো লেখা (ইংরেজি)', 'Content (English)'], 'kind' => 'html', 'hint' => ['বাংলা লেখার মতো একই হেডিং দিন।', 'The same headings as in the Bangla content.']],
            'tags_en' => ['label' => ['ট্যাগ (ইংরেজি)', 'Tags (English)'], 'kind' => 'text', 'hint' => ['কমা দিয়ে, বাংলা ট্যাগের মতো একই ক্রমে।', 'With commas, the same order as the tags in Bangla.']],
            'author' => ['label' => ['ওয়েবসাইটে লেখক', 'Author on the website'], 'kind' => 'select', 'choices' => 'mentors'],
            'course' => ['label' => ['একই বিষয়ের কোর্স', 'Course on the same topic'], 'kind' => 'select', 'choices' => 'courses'],
            'featured' => ['label' => ['ব্লগের উপরের বড় পোস্ট', 'Big post at the top of the blog'], 'kind' => 'select', 'choices' => ['yes' => ['হ্যাঁ', 'Yes']]],
            'order' => $order,
        ],
    ],

    'course-category' => [
        'name' => ['কোর্সের ক্যাটাগরি', 'Course categories'],
        'note' => $note,
        'model' => CourseCategory::class,
        'title' => 'name',
        'new' => 'admin.course-categories.create',
        'edit' => 'admin.course-categories.edit',
        'fields' => ['name_en' => $nameEn],
    ],

    'blog-category' => [
        'name' => ['ব্লগের ক্যাটাগরি', 'Blog categories'],
        'note' => $note,
        'model' => BlogCategory::class,
        'title' => 'name',
        'new' => 'admin.blog-categories.create',
        'edit' => 'admin.blog-categories.edit',
        'fields' => [
            'name_en' => $nameEn,
            'icon' => ['label' => ['আইকন', 'Icon'], 'kind' => 'text', 'hint' => ['Font Awesome, যেমন: fa-solid fa-code', 'Font Awesome, for example: fa-solid fa-code']],
        ],
    ],
];
