<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Faze Halo Dadus Category Manual, maibe Static
        Category::create([
            'name' => 'Web Design',
            'slug' => 'web-design',
            'color' => 'bg-red-100'
        ]);

          Category::create([
            'name' => 'web programming',
            'slug' => 'web-programming',
            'color' => 'bg-green-100'
        ]);

          Category::create([
            'name' => 'Artificial Intelegent',
            'slug' => 'ai',
            'color' => 'bg-blue-100'
        ]);

        Category::create([
            'name' => 'Networking',
            'slug' => 'net',
            'color' => 'bg-yellow-100'
        ]);
    }
}
