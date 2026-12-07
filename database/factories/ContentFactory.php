<?php

namespace Database\Factories;

use App\Models\Content;
use App\Models\Language;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Content>
 */
class ContentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $arabicFaker = \Faker\Factory::create('ar_SA');

        return [
            'name' => fake()->sentence(3),
            'name_ar' => $arabicFaker->realText(30),
            'description' => fake()->text(160),
            'description_ar' => $arabicFaker->realText(120),
            'language_id' => Language::factory(),
            'translated_id' => null,
        ];
    }

    /**
     * Link this content item as a translation of an Arabic parent content.
     */
    public function translationOf(Content $parent, Language $language): static
    {
        return $this->state(fn (array $attributes) => [
            'name_ar' => $parent->name_ar,
            'description_ar' => $parent->description_ar,
            'language_id' => $language->id,
            'translated_id' => $parent->id,
        ]);
    }
}
