<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Step 1: Insert parent modules first
        $parents = [
            'blogs' => Module::create([
                'name' => 'blogs',
                'module_type' => 'blog',
                'view_prefix' => 'admin.pages.posts',
                'title' => 'Blog Posts',
                'is_active' => 1,
                'is_editable' => 0,
            ]),
            'pages' => Module::create([
                'name' => 'pages',
                'module_type' => 'page',
                'view_prefix' => 'admin.pages.pages',
                'title' => 'Page',
                'is_active' => 1,
                'is_editable' => 0,
            ]),
            'doctors' => Module::create([
                'name' => 'doctors',
                'module_type' => 'doctor',
                'view_prefix' => 'admin.pages.doctors',
                'title' => 'Doctors',
                'is_active' => 1,
                'is_editable' => 0,
            ]),
        ];

        // Step 2: Insert child modules with dynamic parent_id
        $children = [
            [
                'name' => 'blog-categories',
                'module_type' => 'blog-category',
                'view_prefix' => 'admin.pages.categories',
                'title' => 'Blog Categories',
                'parent_id' => $parents['blogs']->id,
                'is_active' => 1,
                'is_editable' => 0,
            ],
            [
                'name' => 'blog-tags',
                'module_type' => 'blog-tag',
                'view_prefix' => 'admin.pages.categories',
                'title' => 'Blog Tags',
                'parent_id' => $parents['blogs']->id,
                'is_active' => 1,
                'is_editable' => 0,
            ],
            [
                'name' => 'doctor-categories',
                'module_type' => 'doctor-category',
                'view_prefix' => 'admin.pages.categories',
                'title' => 'Doctor Categories',
                'parent_id' => $parents['doctors']->id,
                'is_active' => 1,
                'is_editable' => 0,
            ],
            [
                'name' => 'locations',
                'module_type' => 'location',
                'view_prefix' => 'admin.pages.categories',
                'title' => 'Location',
                'parent_id' => $parents['doctors']->id,
                'is_active' => 1,
                'is_editable' => 0,
            ],
        ];

        Module::insert($children);
    }
}
