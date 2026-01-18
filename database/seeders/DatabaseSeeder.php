<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Item::create(['name'=>'Pen', 'model'=>'Blue', 'price'=>10, 'quantity'=>100]);
        \App\Models\Supplier::create(['name'=>'ABC Stationery', 'contact'=>'03001234567']);
    }
}
