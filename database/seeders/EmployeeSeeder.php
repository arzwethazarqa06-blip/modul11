<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Arka',
                'lastname' => 'Mahendra',
                'email' => 'arka.mahendra@gmail.com',
                'age' => 25,
                'position_id' => 1
            ],
            [
                'firstname' => 'Saga',
                'lastname' => 'Firmansyah',
                'email' => 'saga.firmansyah@gmail.com',
                'age' => 23,
                'position_id' => 2
            ],
            [
                'firstname' => 'Arzwetha',
                'lastname' => 'Zarqa',
                'email' => 'arzwetha.zarqa@gmail.com',
                'age' => 20,
                'position_id' => 3
            ],
        ]);
    }
}
