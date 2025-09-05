<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Locale;
use App\Models\Translation;
use App\Models\TranslationKey;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function translation_belongs_to_locale()
    {
        $locale = Locale::factory()->create();
        $key = TranslationKey::factory()->create();
        $translation = Translation::factory()->create([
            'locale_id' => $locale->id,
            'translation_key_id' => $key->id,
        ]);

        $this->assertInstanceOf(Locale::class, $translation->locale);
    }

    /** @test */
    public function translation_is_unique_per_key_locale_and_tag()
    {
        $locale = Locale::factory()->create();
        $key = TranslationKey::factory()->create();

        Translation::factory()->create([
            'locale_id' => $locale->id,
            'translation_key_id' => $key->id,
            'tag' => 'mobile',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        Translation::factory()->create([
            'locale_id' => $locale->id,
            'translation_key_id' => $key->id,
            'tag' => 'mobile',
        ]);
    }
}
