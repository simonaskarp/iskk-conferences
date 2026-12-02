<?php

namespace Database\Seeders;

use App\Models\Conference;
use Faker\Provider\Lorem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConferencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        (new Conference())->insert([
            [
                'title' => Lorem::sentence(5),
                'description' => Lorem::text(),
                'date' => '2026-12-31',
                'address' => 'Plytines g. 27A'
            ],
            [
                'title' => Lorem::sentence(5),
                'description' => Lorem::text(),
                'date' => '2027-01-05',
                'address' => 'Sauletekio al. 14'
            ]
        ]);
    }
}
