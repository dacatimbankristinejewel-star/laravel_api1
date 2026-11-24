<?php

namespace Database\Seeders;

use App\Models\RestockRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Gumawa ng 10 fake users
        $users = User::factory(10)->create();

        // Gumawa ng 50 fake restock requests (kung may RestockRequestFactory ka)
        if (class_exists(\Database\Factories\RestockRequestFactory::class)) {
            RestockRequest::factory(50)
                ->recycle($users)
                ->create();
        }

        // A manager account used to test the manager abilities
        User::updateOrCreate(
            ['email' => 'manager@manager.com'],
            [
                'name' => 'The Manager',
                'password' => 'password',
                'is_manager' => true,
            ]
        );
    }
}
