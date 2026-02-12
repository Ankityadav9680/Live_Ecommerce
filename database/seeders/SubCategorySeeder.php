<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;

class SubCategorySeeder extends Seeder
{
    public function run()
    {
        SubCategory::truncate();
        $categories = [
            'Electronics' => ['Mobiles', 'Laptops', 'Washing Machine', 'Computer'],
            'Clothing'    => ['Mans', 'Women', 'Children'],
        ];

        foreach ($categories as $categoryName => $subcategories) {

            $category = Category::firstOrCreate([
                'name' => $categoryName
            ]);

            foreach ($subcategories as $subCategoryName) {

                $SubCategory = SubCategory::firstOrCreate([
                    'category_id' => $category->id,
                    'name'        => $subCategoryName,
                ]);
                
                if (!$SubCategory->exists){
                    $SubCategory->save();
                }
            }
        }
    }
}
