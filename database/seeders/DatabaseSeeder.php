<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // DB::table('categeries')->insert([
        //     ['id' => 1 ,'name'=> 'shrimps','description'=> 'shrimps category'],
        //     ['id' => 2 ,'name'=> 'rice','description'=> 'rice category'],
        // ]);

        // another way
        // $products=[
        //     ['id' => 1 ,'name' => 'shrimp rice' , 'description' => 'rice contains shrimp' , 'price' =>25 , 'cat_id' =>5 ],
        //     ['id' => 2 ,'name' => 'seafoot rice' , 'description' => 'rice contains seafoot' , 'price' =>35 , 'cat_id' => 5]
        // ];
        // Product::insert($products);


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
