<?php

namespace Database\Seeders;

use App\Models\CoatingType;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class CorporateContentUpdateSeeder extends Seeder
{
    /**
     * Apply approved corporate copy updates for PTFE, FEP, PFA, Mission, Vision, and brand typo cleanup.
     */
    public function run(): void
    {
        $defaults = SiteSetting::defaultAttributes();
        $settings = SiteSetting::current();

        $payload = [
            'mission_title' => $defaults['mission_title'],
            'mission_content' => $defaults['mission_content'],
            'mission_image_path' => $defaults['mission_image_path'],
            'mission_visible' => true,
            'vision_title' => $defaults['vision_title'],
            'vision_content' => $defaults['vision_content'],
            'vision_image_path' => $defaults['vision_image_path'],
            'vision_visible' => true,
        ];

        if ($settings->brand_name === 'DAS KAPALAM') {
            $payload['brand_name'] = 'DAS KAPLAMA';
        }
        if ($settings->site_title === 'DAS KAPALAM') {
            $payload['site_title'] = 'DAS KAPLAMA';
        }
        if ($settings->hero_eyebrow === 'DAS KAPALAM') {
            $payload['hero_eyebrow'] = 'DAS KAPLAMA';
        }

        $settings->update($payload);

        User::query()
            ->where('name', 'DAS KAPALAM Yönetici')
            ->update(['name' => 'DAS KAPLAMA Yönetici']);

        $coatingsConfig = collect(config('das_source.coatings', []))->keyBy('anchor');

        foreach (['ptfe', 'fep', 'pfa', 'rilsan'] as $anchor) {
            $cfg = $coatingsConfig->get($anchor);
            if (! is_array($cfg)) {
                continue;
            }

            CoatingType::query()
                ->where('anchor', $anchor)
                ->update([
                    'home_summary' => $cfg['home_summary'],
                    'paragraphs' => $cfg['paragraphs'],
                    'temperature_resistance' => $cfg['temperature_resistance'],
                    'chemical_resistance' => $cfg['chemical_resistance'],
                    'specs' => $cfg['specs'],
                ]);
        }
    }
}
