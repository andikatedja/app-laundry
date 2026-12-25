<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ServiceType::insert([
            ['id' => 1, 'name' => 'Regular Service', 'description' => 'Layanan reguler dengan lama waktu pengerjaan yang tidak tentu', 'cost' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Priority Service', 'description' => 'Layanan prioritas dengan waktu pengerjaan satu hari', 'cost' => 10000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
