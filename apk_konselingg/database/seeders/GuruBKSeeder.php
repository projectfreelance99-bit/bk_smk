<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GuruBKSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'gurubk'],
            [
                'name' => 'Guru Bimbingan Konseling',
                'password' => Hash::make('GuruBK123'),
                'role' => 'guru_bk',
            ]
        );
    }
}
