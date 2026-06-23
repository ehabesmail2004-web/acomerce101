<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run()
    {
        Size::firstOrCreate(['name' => 'L']);
        Size::firstOrCreate(['name' => 'XL']);
        Size::firstOrCreate(['name' => 'XXL']);
    }
}