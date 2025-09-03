<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

use App\Models\TranslationKey;
use App\Models\Translation;
use App\Models\Locale;


class TranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Step 1: create some keys
        $keys = [
            'auth.login.title',
            'auth.logout',
            'dashboard.welcome',
        ];

        foreach ($keys as $keyStr) {
            $key = TranslationKey::firstOrCreate(['key' => $keyStr]);

            // Step 2: add translations for each locale
            foreach (Locale::all() as $locale) {
                $content = match ($locale->code) {
                    'en' => $keyStr === 'auth.login.title' ? 'Login' :
                            ($keyStr === 'auth.logout' ? 'Logout' : 'Welcome to the dashboard'),
                    'fr' => $keyStr === 'auth.login.title' ? 'Connexion' :
                            ($keyStr === 'auth.logout' ? 'Déconnexion' : 'Bienvenue sur le tableau de bord'),
                    'es' => $keyStr === 'auth.login.title' ? 'Iniciar sesión' :
                            ($keyStr === 'auth.logout' ? 'Cerrar sesión' : 'Bienvenido al panel'),
                    default => $keyStr,
                };

                Translation::updateOrCreate(
                    [
                        'translation_key_id' => $key->id,
                        'locale_id' => $locale->id,
                        'tag' => 'web',
                    ],
                    ['content' => $content]
                );
            }
        }
    }
}
