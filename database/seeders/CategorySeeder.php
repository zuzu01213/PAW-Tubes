<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'SDG 4 - Pendidikan Berkualitas',
            'SDG 3 - Kehidupan Sehat & Sejahtera',
            'SDG 12 - Konsumsi & Produksi Bertanggung Jawab',
            'SDG 8 - Pekerjaan Layak & Pertumbuhan Ekonomi',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }
    }
}
