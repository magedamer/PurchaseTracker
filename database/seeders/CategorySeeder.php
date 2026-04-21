<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\CategoryTranslation;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Groceries', 'icon' => '🛒', 'color' => '#10b981', 'ar_name' => 'المواد الغذائية'],
            ['name' => 'Utilities', 'icon' => '💡', 'color' => '#f59e0b', 'ar_name' => 'المرافق'],
            ['name' => 'Rent', 'icon' => '🏠', 'color' => '#6366f1', 'ar_name' => 'الإيجار'],
            ['name' => 'Transport', 'icon' => '🚗', 'color' => '#ef4444', 'ar_name' => 'المواصلات'],
            ['name' => 'Entertainment', 'icon' => '🎬', 'color' => '#8b5cf6', 'ar_name' => 'الترفيه'],
            ['name' => 'Shopping', 'icon' => '🛍️', 'color' => '#06b6d4', 'ar_name' => 'التسوق'],
            ['name' => 'Dining', 'icon' => '🍽️', 'color' => '#84cc16', 'ar_name' => 'المطاعم'],
            ['name' => 'Healthcare', 'icon' => '🏥', 'color' => '#ec4899', 'ar_name' => 'الرعاية الصحية'],
            ['name' => 'Education', 'icon' => '📚', 'color' => '#3b82f6', 'ar_name' => 'التعليم'],
            ['name' => 'Insurance', 'icon' => '🛡️', 'color' => '#a855f7', 'ar_name' => 'التأمين'],
        ];
        
        foreach ($categories as $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'icon' => $cat['icon'],
                'color' => $cat['color'],
            ]);
            
            // Add Arabic translation
            CategoryTranslation::create([
                'category_id' => $category->id,
                'locale' => 'ar',
                'name' => $cat['ar_name'],
            ]);
        }
    }
}