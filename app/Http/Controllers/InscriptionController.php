<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InscriptionController extends Controller
{
    public function inscrire(Request $request)
    {

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'max:20', 'unique:users,telephone'],
            'password' => ['required', 'string', 'min:8', $request->has('password_confirmation') ? 'confirmed' : 'nullable'],
        ]);

        $client = DB::transaction(function () use ($donnees) {
            $client = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'telephone' => $donnees['telephone'],
                'role' => 'client',
                'name' => $donnees['prenom'].' '.$donnees['nom'],
                'password' => Hash::make($donnees['password']),
            ]);

            Compte::create([
                'user_id' => $client->id,
                'solde' => 0,
            ]);

            return $client;
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->header('X-Inertia')) {
            return redirect()->back()->with('message', 'Inscription réussie.');
        }

        return response()->json([
            'message' => 'Inscription réussie.',
            'client' => $client,
        ], 201);
    }
}
