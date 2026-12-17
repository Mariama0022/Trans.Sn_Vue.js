<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DistributeurController extends Controller
{
    public function creer(Request $request)
    {
        $createur = $request->user();

        if (! in_array($createur->role, ['admin', 'distributeur'])) {
            abort(403, 'Action non autorisée. Seuls les administrateurs et distributeurs peuvent créer un distributeur.');
        }

        $telephone = preg_replace('/^(\+221|221)/', '', preg_replace('/\s+/', '', (string) $request->input('telephone')));
        $request->merge(['telephone' => $telephone]);

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => [
                'required',
                'string',
                'regex:/^(77|78|76|75|70)[0-9]{7}$/',
                'unique:users,telephone',
            ],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'telephone.regex' => 'Le numéro doit comporter 9 chiffres et commencer par 77, 78, 76, 75 ou 70.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé par un autre compte.',
            'password.min' => 'Le mot de passe doit comporter au moins 8 caractères.',
        ]);

        DB::transaction(function () use ($donnees, $createur) {
            $nouveauDistributeur = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'telephone' => $donnees['telephone'],
                'role' => 'distributeur',
                'cree_par_id' => $createur->id,
                'name' => $donnees['prenom'].' '.$donnees['nom'],
                'email' => 'distrib_'.$donnees['telephone'].'@trans.sn',
                'password' => Hash::make($donnees['password']),
            ]);

            Compte::create([
                'user_id' => $nouveauDistributeur->id,
                'solde' => 0,
            ]);
        });

        return back()->with('succes', 'Le distributeur '.$donnees['prenom'].' '.$donnees['nom'].' ('.$donnees['telephone'].') a été créé avec succès !');
    }
}
