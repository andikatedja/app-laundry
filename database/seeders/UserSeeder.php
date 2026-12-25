<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = new User([
            'email' => 'admin@laundryxyz.com',
            'password' => 'admin123',
            'name' => 'Admin Laundry',
            'role' => Role::Admin->value,
        ]);
        $user->save();
    }
}
