<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            'home_hero_title' => 'Fresh fruit exports you can trust',
            'home_hero_text' => 'We connect growers and buyers with reliable fruit export solutions.',
            'about_title' => 'About Our Company',
            'about_text' => 'We focus on quality, trust, and long-term partnerships.',
            'products_title' => 'Our Products',
            'products_text' => 'Explore our fruit selection and export services.',
            'contact_email' => 'info@example.com',
            'contact_phone' => '+31 000 000 000',
            'contact_title' => 'Get in touch',
            'contact_text' => 'Reach out to discuss supply opportunities, partnerships, or product availability.',
            'about_approach_title' => 'Built around consistency and professionalism.',
            'about_approach_text' => 'We focus on reliability, coordination, and long-term business relationships.',
            'about_values_title' => 'A business built on practical trade values.',
            'about_market_title' => 'Serving international markets with a European focus.',
            'about_market_text' => 'We operate across international markets with a strong focus on Europe.',
            'about_role_title' => 'Connecting supply with demand.',
            'about_role_text' => 'We link suppliers and buyers to ensure efficient trade and sourcing.',
        ];

        foreach ($contents as $key => $value) {
            SiteContent::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
