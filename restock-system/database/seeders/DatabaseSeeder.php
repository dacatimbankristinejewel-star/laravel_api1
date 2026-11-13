<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\RestockRequest;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Siguraduhing may products muna bago gumawa ng restock requests
        if (Product::count() === 0) {
            Product::factory(10)->create();
        }

        // Gumawa ng 50 fake restock requests
        RestockRequest::factory(50)->create();
    }
}
