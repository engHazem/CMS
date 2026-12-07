<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\Language;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Seed languages and linked multilingual content items.
     */
    public function run(): void
    {
        $arabic = Language::firstOrCreate(
            ['name' => 'Arabic'],
            ['name_ar' => 'العربية']
        );

        $english = Language::firstOrCreate(
            ['name' => 'English'],
            ['name_ar' => 'الإنجليزية']
        );

        $french = Language::firstOrCreate(
            ['name' => 'French'],
            ['name_ar' => 'الفرنسية']
        );

        $arabicParents = Content::factory()
            ->count(5)
            ->create([
                'language_id' => $arabic->id,
                'translated_id' => null,
            ]);

        foreach ($arabicParents as $parent) {
            Content::factory()
                ->translationOf($parent, $english)
                ->create();

            Content::factory()
                ->translationOf($parent, $french)
                ->create();
        }
    }
}
