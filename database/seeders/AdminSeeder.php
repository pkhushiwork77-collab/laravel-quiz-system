<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create(
            [
                'name' => 'khushi',
                'password' => 'khushi123',
                'role' => 'admin',
            ]
        );

        Admin::create(
            [
                'name' => 'john',
                'password' => 'john123',
                'role' => 'creator',
            ]
        );
    }
}
