<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransfertController extends Controller
{
    public function transferer(Request $request)
    {
        $request->validate([
            'telephone' => ['required', 'string'],
            'montant' => ['required', 'numeric', 'min:1'],
        ]);

        $expediteur = $request->user();
        $telephone = trim($request->input('telephone'));
        $montant = (float) $request->input('montant');

        $telephone = preg_replace('/^(\+221|221)/', '', preg_replace('/\s+/', '', $telephone));

        $destinataire = User::where('telephone', $telephone)->first();

        if (!$destinataire) {
            return back()->withErrors([
                'telephone' => 'Aucun compte trouvé avec le numéro '.$telephone.'.',
            ]);
        }

        if ($destinataire->id === $expediteur->id) {
            return back()->withErrors([
                'telephone' => 'Vous ne pouvez pas effectuer de transfert vers votre propre compte.',
            ]);
        }

        $soldeActuel = (float) ($expediteur->compte?->solde ?? 0);
        if ($soldeActuel < $montant) {
            return back()->withErrors([
                'montant' => 'Solde insuffisant ! Votre solde actuel est de '.number_format($soldeActuel, 0, ',', ' ').' FCFA.',
            ]);
        }

        if ($expediteur->role === 'client') {
            if ($destinataire->role !== 'client') {
                return back()->withErrors([
                    'telephone' => 'Opération refusée : Un client ne peut envoyer de l\'argent qu\'à un autre client.',
                ]);
            }
        }

        if ($expediteur->role === 'distributeur') {
            if ($destinataire->role === 'admin') {
                return back()->withErrors([
                    'telephone' => 'Opération refusée : Vous ne pouvez pas transférer de fonds vers un compte Administrateur.',
                ]);
            }

            if ($destinataire->role === 'distributeur') {
                if ($destinataire->cree_par_id !== $expediteur->id) {
                    return back()->withErrors([
                        'telephone' => 'Opération refusée : Vous ne pouvez effectuer un transfert qu\'aux distributeurs que vous avez vous-même créés.',
                    ]);
                }
            }
        }

        $typeTransaction = 'transfert';
        if ($destinataire->role === 'client' && in_array($expediteur->role, ['distributeur', 'admin'])) {
            $typeTransaction = 'depot';
        }

        DB::transaction(function () use ($expediteur, $destinataire, $montant, $typeTransaction) {
            $expediteur->compte()->decrement('solde', $montant);
            $destinataire->compte()->increment('solde', $montant);

            Transaction::create([
                'reference' => 'TRF-'.strtoupper(Str::random(8)),
                'type' => $typeTransaction,
                'montant' => $montant,
                'expediteur_id' => $expediteur->id,
                'destinataire_id' => $destinataire->id,
                'statut' => 'reussie',
            ]);
        });

        $libelleDestinataire = $destinataire->prenom.' '.$destinataire->nom.' ('.$destinataire->telephone.')';

        return back()->with('succes', 'Opération de '.number_format($montant, 0, ',', ' ').' FCFA vers '.$libelleDestinataire.' réussie avec succès !');
    }
}
