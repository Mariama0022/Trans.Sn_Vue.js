<?php

namespace Database\Seeders;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['telephone' => '770000001'],
            [
                'nom' => 'Admin',
                'prenom' => 'Super',
                'role' => 'admin',
                'name' => 'Super Admin',
                'email' => 'admin@trans.sn',
                'password' => Hash::make('TransSn2026!'),
            ]
        );

        Compte::updateOrCreate(
            ['user_id' => $admin->id],
            ['solde' => 500000000]
        );
    }
}
