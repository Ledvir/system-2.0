<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'id' => 1,
                'name' => 'Administrator',
                'description' => 'Area administrators',
            ],
            [
                'id' => 2,
                'name' => 'Seller',
                'description' => 'Sales area salesperson.',
            ],
            [
                'id' => 3,
                'name' => 'Warehouseman',
                'description' => 'Warehouseman in the purchasing area.',
            ],
        ]);
    }
}
