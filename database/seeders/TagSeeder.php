<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Peu de vaisselle', 'color' => '#8b5cf6'],
            ['name' => 'Économique', 'color' => '#3b82f6'],
            ['name' => 'Rapide', 'color' => '#ec4899'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate([
                'name' => $tag['name'],
            ], [
                'color' => $tag['color']
            ]);
        }
    }
}
