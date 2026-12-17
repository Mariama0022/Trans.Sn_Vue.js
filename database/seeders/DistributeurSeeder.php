<?php

namespace Database\Seeders;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DistributeurSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $distributeur = User::firstOrCreate(
            ['telephone' => '770000000'],
            [
                'nom' => 'Ba',
                'prenom' => 'Mariama',
                'role' => 'distributeur',
                'cree_par_id' => $admin?->id,
                'name' => 'Mariama Ba',
                'email' => 'distributeur@trans.sn',
                'password' => Hash::make('TransSn2026!'),
            ]
        );

        if ($admin && ! $distributeur->cree_par_id) {
            $distributeur->update(['cree_par_id' => $admin->id]);
        }

        Compte::firstOrCreate(
            ['user_id' => $distributeur->id],
            ['solde' => 20000000]
        );
    }
}
