<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $namespaces = ['auth', 'user', 'profile', 'dashboard', 'settings', 'email', 'notification', 'payment', 'order', 'product'];
        $actions = ['login', 'logout', 'register', 'edit', 'update', 'delete', 'view', 'save', 'title', 'description', 'success', 'error'];

        $keys = [];

        for ($i = 1; $i <= 30000; $i++) { // 30k keys → ~150k+ translations with 5 locales
            $namespace = $namespaces[array_rand($namespaces)];
            $action = $actions[array_rand($actions)];

            $keys[] = [
                'key' => "{$namespace}.{$action}.{$i}",
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($i % 1000 === 0) {
                DB::table('translation_keys')->insert($keys);
                $keys = [];
            }
        }

        if (!empty($keys)) {
            DB::table('translation_keys')->insert($keys);
        }
    }
}
