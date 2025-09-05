<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\Locale;
use App\Models\Translation;
use App\Models\TranslationKey;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    /** @test */
    public function it_can_create_a_translation()
    {
        $locale = Locale::factory()->create();

        $response = $this->postJson('/api/translations', [
            'key' => 'auth.login.adnan1',
            'content' => 'Hello World',
            'locale' => $locale->code,
            'tag' => 'web'
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('translation_keys', [
            'key' => 'auth.login.adnan1'
        ]);

        $this->assertDatabaseHas('translations', [
            'locale_id' => $locale->id,
            'content' => 'Hello World',
            'tag' => 'web'
        ]);
    }

     /** @test */
    public function it_can_update_a_translation()
    {
        $locale = Locale::factory()->create();
        $key = TranslationKey::factory()->create();
        $translation = Translation::factory()->create([
            'locale_id' => $locale->id,
            'translation_key_id' => $key->id,
            'content' => 'Old Value'
        ]);


        $response = $this->putJson("/api/translations/{$translation->id}", [
            'content' => 'New updated value',
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_search_translations_by_key()
    {
        $locale = Locale::factory()->create();
        $key = TranslationKey::factory()->create(['key' => 'auth.login']);

        Translation::factory()->create([
            'locale_id' => $locale->id,
            'translation_key_id' => $key->id,
            'content' => 'Login'
        ]);

        $response = $this->getJson('/api/translations/search?key=auth.login');

        $response->assertStatus(200)->assertJsonFragment(['content' => 'Login']);
    }

    /** @test */
    public function it_can_export_translations_as_json_within_500ms()
    {
        $locales = Locale::factory()->count(3)->create();
        $keys = TranslationKey::factory()->count(1000)->create();

        foreach ($keys as $key) {
            foreach ($locales as $locale) {
                Translation::factory()->create([
                    'locale_id' => $locale->id,
                    'translation_key_id' => $key->id,
                ]);
            }
        }

        $start = microtime(true);
        $response = $this->getJson('/api/translations/export');
        $duration = (microtime(true) - $start) * 1000;

        $response->assertStatus(200);
        $this->assertLessThan(500, $duration, "Export took too long: {$duration}ms");
    }
}
