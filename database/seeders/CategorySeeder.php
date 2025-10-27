<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Mémoires de Licence'],
            ['name' => 'Mémoires de Master'],
            ['name' => 'Thèses'],
            ['name' => 'Articles'],
            ['name' => 'Ouvrages'],
        ]);
    }
}
