<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::truncate();

        for ($i = 1; $i <= 50; $i++) {
            Project::create([
                'name' => 'Project saya ke ' . $i,
                'category_id' => ($i % 3) + 1
                // 'title' => 'Post judul ke ' . $i,
                // 'description' => 'Description untuk judul post ke ' . $i
            ]);
        }
    }
}
