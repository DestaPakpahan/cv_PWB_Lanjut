<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class productSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prd = new Product;
        $prd -> insert(
            ['nama'=> 'Laptop', 'qty'=>'10','harga'=>'5000000',],
            ['nama'=>'HP','qty'=>'7','harga'=>'2000000',],
            ['nama'=>'Keyboard','qty'=>'5','harga'=>'300000']
        );
    }
}
