<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CertificateTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'background_image',
        'layout_data',
        'is_default',
        'page_orientation',
        'page_width',
        'page_height',
    ];

    protected $casts = [
        'layout_data' => 'array',
        'is_default' => 'boolean',
        'page_width' => 'float',
        'page_height' => 'float',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title) . '-' . Str::random(5);
            }
        });
    }

    /**
     * Get the active default certificate template
     *
     * @return CertificateTemplate|null
     */
    public static function getDefault(): ?self
    {
        return self::where('is_default', true)->first() ?? self::first();
    }

    /**
     * Set this template as the default
     */
    public function makeDefault(): bool
    {
        self::query()->update(['is_default' => false]);
        $this->is_default = true;
        return $this->save();
    }

    /**
     * Get default layout data schema for new templates
     *
     * @return array
     */
    public static function getDefaultLayoutData(): array
    {
        return [
            'elements' => [
                [
                    'id' => 'el_heading_title',
                    'type' => 'text',
                    'text' => 'CERTIFICATE OF COMPLETION',
                    'variable' => null,
                    'top' => 19.5, // percentage from top
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 28,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#1e293b',
                    'letter_spacing' => 2,
                    'text_transform' => 'uppercase',
                ],
                [
                    'id' => 'el_heading_subtitle',
                    'type' => 'text',
                    'text' => 'THIS CERTIFICATE PROUDLY ACKNOWLEDGES',
                    'variable' => null,
                    'top' => 26.5,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 14,
                    'font_weight' => '600',
                    'font_style' => 'italic',
                    'text_align' => 'center',
                    'color' => '#475569',
                    'letter_spacing' => 3,
                    'text_transform' => 'uppercase',
                ],
                [
                    'id' => 'el_student_name',
                    'type' => 'text',
                    'text' => '{student_name}',
                    'variable' => '{student_name}',
                    'top' => 32.5,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 32,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#0f172a',
                    'letter_spacing' => 0,
                    'text_transform' => 'none',
                ],
                [
                    'id' => 'el_pre_title',
                    'type' => 'text',
                    'text' => 'has successfully completed the',
                    'variable' => null,
                    'top' => 41.5,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 13.5,
                    'font_weight' => '600',
                    'font_style' => 'italic',
                    'text_align' => 'center',
                    'color' => '#475569',
                    'letter_spacing' => 2,
                    'text_transform' => 'uppercase',
                ],
                [
                    'id' => 'el_course_title',
                    'type' => 'text',
                    'text' => '{course_title}',
                    'variable' => '{course_title}',
                    'top' => 46.5,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 26,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#1e293b',
                    'letter_spacing' => 0,
                    'text_transform' => 'none',
                ],
                [
                    'id' => 'el_course_sublabel',
                    'type' => 'text',
                    'text' => '(Course)',
                    'variable' => null,
                    'top' => 54.0,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 13,
                    'font_weight' => '600',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#64748b',
                    'letter_spacing' => 1.5,
                    'text_transform' => 'none',
                ],
                [
                    'id' => 'el_description',
                    'type' => 'text',
                    'text' => 'Completion of this program signifies dedication, perseverance, and the successful mastery of the required learning objectives. We applaud your commitment to excellence and continued growth.',
                    'variable' => null,
                    'top' => 58.5,
                    'left' => 15,
                    'width' => 70,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 12,
                    'font_weight' => '500',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#334155',
                    'letter_spacing' => 0,
                    'text_transform' => 'none',
                ],
                [
                    'id' => 'el_completion_date',
                    'type' => 'text',
                    'text' => 'Completed on: {completion_date}',
                    'variable' => '{completion_date}',
                    'top' => 67.5,
                    'left' => 10,
                    'width' => 80,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 12.5,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'center',
                    'color' => '#334155',
                    'letter_spacing' => 0,
                    'text_transform' => 'none',
                ],
                [
                    'id' => 'el_instructor_section',
                    'type' => 'signature',
                    'text' => '{instructor_name}',
                    'subtext' => 'Course Instructor',
                    'variable' => '{instructor_name}',
                    'top' => 73.5,
                    'left' => 10,
                    'width' => 30,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 15,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'left',
                    'color' => '#0f172a',
                    'show_line' => true,
                ],
                [
                    'id' => 'el_cert_badge',
                    'type' => 'badge',
                    'label' => 'CERTIFICATE NO:',
                    'text' => '{certificate_number}',
                    'verify_text' => 'Verify at: {verify_url}',
                    'variable' => '{certificate_number}',
                    'top' => 71.5,
                    'left' => 60,
                    'width' => 30,
                    'font_family' => 'hindsiliguri',
                    'font_size' => 14,
                    'font_weight' => 'bold',
                    'font_style' => 'normal',
                    'text_align' => 'right',
                    'color' => '#0f172a',
                    'border' => true,
                ],
            ]
        ];
    }
}
