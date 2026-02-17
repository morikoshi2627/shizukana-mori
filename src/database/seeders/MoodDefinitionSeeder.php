<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MoodDefinitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['key' => 'tsurai',           'label' => '今、つらい',             'sort_order' => 1, 'is_active' => 1],
            ['key' => 'kiitehosii',       'label' => '誰かに聞いてほしい',     'sort_order' => 2, 'is_active' => 1],
            ['key' => 'irudakedeii',      'label' => 'ここに居るだけでいい',   'sort_order' => 3, 'is_active' => 1],
            ['key' => 'sukoshi_raku',     'label' => '今は少し楽',             'sort_order' => 4, 'is_active' => 1],
            ['key' => 'hitoritokanziru',  'label' => 'ひとりだなと感じる',     'sort_order' => 5, 'is_active' => 1],
        ];

        foreach ($rows as $row) {
            DB::table('mood_definitions')->updateOrInsert(
                ['key' => $row['key']],
                $row
            );
        }
    }
}
