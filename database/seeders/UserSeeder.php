<?php

namespace Database\Seeders;

use App\Models\UserModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = UserModel::find(1);
        $teknisi = UserModel::find(4);
        $user = UserModel::find(12);

        $admin->assignRole('admin');

        $teknisi->assignRole('teknisi');

        $user->assignRole('user');
    }
}
