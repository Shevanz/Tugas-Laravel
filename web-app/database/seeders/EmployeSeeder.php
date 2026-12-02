<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
//load DB dan Faker
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //generate 10 data pegawai dummy
        $faker = Faker::create('id_ID');
        for ($i = 1; $i <= 10; $i++) {
            DB::table('employes')->insert([
                'id' => $i,
                'nama' => $faker->firstName(),
                'alamat' => $faker->city(),
                'gender' => $faker->randomElement(['L', 'P']),
                'gaji' => $faker->randomElement([100000, 80000, 250000]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
