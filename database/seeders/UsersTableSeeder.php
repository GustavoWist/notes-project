<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create multiple users

        DB::table('users')->insert([[
            'username' => 'user1@gmail.com',
            'password' => bcrypt('vasco'),
            'created_at' => date('Y-m-d H:i:s')
        ],
        [
            'username' => 'user2@gmail.com',
            'password' => bcrypt('vasco'),
            'created_at' => date('Y-m-d H:i:s')
        ],
        [
            'username' => 'user3@gmail.com',
            'password' => bcrypt('vasco'),
            'created_at' => date('Y-m-d H:i:s')
        ],
        [
            'username' => 'user4@gmail.com',
            'password' => bcrypt('vasco123'),
            'created_at' => date('Y-m-d H:i:s')
        ]]);
        
    }
}
