<?php

use App\Models\CertificateTemplate;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        CertificateTemplate::query()->delete();

        $defaultLayout = CertificateTemplate::getDefaultLayoutData();

        CertificateTemplate::create([
            'title' => 'Classic Heritage Certificate',
            'slug' => 'classic-heritage-certificate',
            'background_image' => 'assets/certificates/backgrounds/classic-gold-green.png',
            'layout_data' => $defaultLayout,
            'is_default' => true,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        CertificateTemplate::create([
            'title' => 'Luxury Royal Gold Award',
            'slug' => 'luxury-royal-gold-award',
            'background_image' => 'assets/certificates/backgrounds/luxury-gold-award.jpg',
            'layout_data' => $defaultLayout,
            'is_default' => false,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        CertificateTemplate::create([
            'title' => 'Modern Teal Geometric Certificate',
            'slug' => 'modern-teal-geometric-certificate',
            'background_image' => 'assets/certificates/backgrounds/modern-teal-geometric.jpg',
            'layout_data' => $defaultLayout,
            'is_default' => false,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        CertificateTemplate::create([
            'title' => 'Crimson Academic Diploma',
            'slug' => 'crimson-academic-diploma',
            'background_image' => 'assets/certificates/backgrounds/crimson-academic-border.jpg',
            'layout_data' => $defaultLayout,
            'is_default' => false,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        CertificateTemplate::create([
            'title' => 'Modern Royal Blue Certificate',
            'slug' => 'modern-royal-blue-certificate',
            'background_image' => 'assets/certificates/backgrounds/modern-blue.png',
            'layout_data' => $defaultLayout,
            'is_default' => false,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        CertificateTemplate::create([
            'title' => 'Elegant Gold Edition Certificate',
            'slug' => 'elegant-gold-edition-certificate',
            'background_image' => 'assets/certificates/backgrounds/elegant-gold.png',
            'layout_data' => $defaultLayout,
            'is_default' => false,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        CertificateTemplate::query()->delete();
    }
};
