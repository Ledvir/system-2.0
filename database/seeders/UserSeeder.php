<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('people')->insert([
            'name' => 'Ledvir Ventura',            
        ]);

        DB::table('users')->insert([
            'id' => 1,
            'user' => 'ledvir',            
            'password' => Hash::make('123456'),
            'role_id' => 1,
        ]);
    }
}
