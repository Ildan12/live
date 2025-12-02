<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Country;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
       
        if (config('database.default') == 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }

        
        Product::query()->delete();
        Category::query()->delete();
        Country::query()->delete();
        
     
        if (config('database.default') == 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence');
        }

    
        $categories = Category::factory()->count(100)->create();
        $countries = Country::factory()->count(50)->create();
        
        echo "Created " . $categories->count() . " categories\n";
        echo "Created " . $countries->count() . " countries\n";

        Product::factory()->count(50)->create([
            'category_id' => function() use ($categories) {
                return $categories->random()->id;
            },
            'country_id' => function() use ($countries) {
                return $countries->random()->id;
            },
        ]);

        echo "Created 50 products\n";

        if (config('database.default') == 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }
}