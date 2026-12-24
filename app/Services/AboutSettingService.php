<?php

namespace App\Services;

use App\Models\FrontendSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * About Setting Service
 *
 * Handles processing, file uploads, storage management, and saving of About page frontend settings.
 *
 * @package App\Services
 */
class AboutSettingService
{
    /**
     * Map of sections and their associated image file inputs to storage keys.
     *
     * @var array<string, array<string>>
     */
    protected array $sectionImageFields = [
        'hero' => [
            'image_1',
            'image_2',
            'image_3',
            'author_image',
        ],
        'category' => [
            'bg_image',
        ],
        'cta' => [
            'bg_image',
            'shape_1',
            'shape_2',
            'shape_3',
        ],
    ];

    /**
     * Save all About page settings from the request.
     *
     * @param Request $request
     * @return void
     */
    public function saveSettings(Request $request): void
    {
        $allValidated = $request->all();

        $sections = [
            'hero',
            'features',
            'highlights',
            'category',
            'cta',
        ];

        foreach ($sections as $section) {
            $sectionData = $allValidated[$section] ?? [];
            $existingData = FrontendSetting::getValue('pages.about.' . $section, []);

            // Process image fields if this section has configurable images
            if (isset($this->sectionImageFields[$section])) {
                foreach ($this->sectionImageFields[$section] as $field) {
                    $fileKey = "{$section}.{$field}_file";
                    $textKey = "{$section}.{$field}";
                    $removeKey = "{$section}.{$field}_remove";

                    // Check if remove/reset was requested
                    if ($request->boolean($removeKey)) {
                        $this->deleteOldMedia($existingData[$field] ?? null);
                        $sectionData[$field] = null;
                        continue;
                    }

                    // Check if a new file is uploaded
                    if ($request->hasFile($fileKey) && $request->file($fileKey)->isValid()) {
                        $file = $request->file($fileKey);
                        $this->deleteOldMedia($existingData[$field] ?? null);

                        $storedPath = $file->store('about', 'public');
                        $sectionData[$field] = 'storage/' . $storedPath;
                    } else {
                        // Preserve existing image if no new file is uploaded
                        $sectionData[$field] = $request->input($textKey, $existingData[$field] ?? null);
                    }

                    // Unset the temporary file input key from array
                    unset($sectionData["{$field}_file"], $sectionData["{$field}_remove"]);
                }
            }

            // If features section, sanitize items array
            if ($section === 'features' && isset($sectionData['items']) && is_array($sectionData['items'])) {
                $sectionData['items'] = collect($sectionData['items'])
                    ->filter(fn($item) => filled($item['text'] ?? null))
                    ->values()
                    ->all();
            }

            // If highlights section, sanitize left & right items
            if ($section === 'highlights') {
                if (isset($sectionData['left']) && is_array($sectionData['left'])) {
                    $sectionData['left'] = collect($sectionData['left'])
                        ->filter(fn($item) => filled($item['label'] ?? null) || filled($item['count'] ?? null))
                        ->values()
                        ->all();
                }
                if (isset($sectionData['right']) && is_array($sectionData['right'])) {
                    $sectionData['right'] = collect($sectionData['right'])
                        ->filter(fn($item) => filled($item['label'] ?? null) || filled($item['count'] ?? null))
                        ->values()
                        ->all();
                }
            }

            FrontendSetting::setValue('pages.about.' . $section, $sectionData);
        }
    }

    /**
     * Delete an old stored media file from public disk if applicable.
     *
     * @param string|null $path
     * @return void
     */
    protected function deleteOldMedia(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, 'assets/')) {
            return;
        }

        $normalized = ltrim(str_replace(['storage/', 'public/'], '', $path), '/');

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
