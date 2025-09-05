<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class TranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = DB::table('locales')->pluck('id', 'code')->toArray();
        $keys = DB::table('translation_keys')->pluck('id')->toArray();
        $tags = ['mobile' , 'desktop' , 'web', 'tablet'];

        $translations = [];
        $count = 0;

        foreach ($keys as $keyId) {
            $tag = $tags[array_rand($tags)];
            foreach ($locales as $localeCode => $localeId) {
                $translations[] = [
                    'translation_key_id' => $keyId,
                    'locale_id' => $localeId,
                    'tag' => $tag,
                    'content' => "Dummy translation for key {$keyId} in {$localeCode}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $count++;

                if ($count % 500 === 0) {
                    DB::table('translations')->insert($translations);
                    $translations = [];
                }
            }
        }

        if (!empty($translations)) {
            DB::table('translations')->insert($translations);
        }
    }
}
