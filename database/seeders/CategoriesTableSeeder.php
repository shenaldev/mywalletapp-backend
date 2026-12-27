<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Category::create([
            'name' => 'Dining',
            'slug' => Str::slug('Dining'),
            'primary' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Fuel',
            'slug' => Str::slug('Fuel'),
            'primary' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Transport',
            'slug' => Str::slug('Transport'),
            'primary' => true,
            'sort_order' => 3,
        ]);

        Category::create([
            'name' => 'Utilities',
            'slug' => Str::slug('Utilities'),
            'primary' => true,
            'sort_order' => 4,
        ]);

        Category::create([
            'name' => 'Groceries',
            'slug' => Str::slug('Groceries'),
            'primary' => true,
            'sort_order' => 5,
        ]);

        Category::create([
            'name' => 'Health',
            'slug' => Str::slug('Health'),
            'primary' => true,
            'sort_order' => 6,
        ]);

        Category::create([
            'name' => 'General',
            'slug' => Str::slug('General'),
            'primary' => true,
            'sort_order' => 7,
        ]);
    }
}
