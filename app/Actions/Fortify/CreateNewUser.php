<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\Compte;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        $names = explode(' ', $input['name'] ?? '', 2);
        $prenom = $names[0] ?? 'User';
        $nom = $names[1] ?? $prenom;

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'prenom' => $input['prenom'] ?? $prenom,
            'nom' => $input['nom'] ?? $nom,
            'telephone' => $input['telephone'] ?? ('77'.rand(1000000, 9999999)),
            'role' => $input['role'] ?? 'client',
        ]);

        Compte::firstOrCreate(['user_id' => $user->id], ['solde' => 0]);

        return $user;
    }
}
