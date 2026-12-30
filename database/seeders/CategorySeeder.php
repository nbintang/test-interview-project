<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        foreach (['Elektronik', 'Furnitur', 'Alat Tulis', 'Aksesori', 'Peralatan Rumah'] as $name) {
            Category::query()->create(['name' => $name]);
        }
    }
}
