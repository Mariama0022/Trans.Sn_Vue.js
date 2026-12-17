<?php

namespace App\Http\Controllers;

use App\Models\DemandeCredit;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemandeCreditController extends Controller
{
    public function demander(Request $request)
    {
        $demandeur = $request->user();

        if ($demandeur->role !== 'distributeur') {
            abort(403, 'Seuls les distributeurs peuvent demander du crédit.');
        }

        $request->validate([
            'montant' => ['required', 'numeric', 'min:1000'],
        ], [
            'montant.required' => 'Veuillez saisir le montant de crédit demandé.',
            'montant.min' => 'Le montant minimum pour une demande de crédit est de 1 000 FCFA.',
        ]);

        $montant = (float) $request->input('montant');

        $destinataireId = $demandeur->cree_par_id;
        if (! $destinataireId) {
            $admin = User::where('role', 'admin')->first();
            $destinataireId = $admin?->id;
        }

        if (! $destinataireId) {
            return back()->withErrors([
                'montant' => 'Aucun responsable ou administrateur n\'est assigné à votre compte.',
            ]);
        }

        DemandeCredit::create([
            'demandeur_id' => $demandeur->id,
            'destinataire_id' => $destinataireId,
            'montant' => $montant,
            'statut' => 'en_attente',
        ]);

        $destinataire = User::find($destinataireId);
        $nomDestinataire = $destinataire ? $destinataire->prenom.' '.$destinataire->nom : 'votre responsable';

        return back()->with('succes', 'Votre demande de crédit de '.number_format($montant, 0, ',', ' ').' FCFA a été envoyée à '.$nomDestinataire.' !');
    }

    public function valider(Request $request, int $id)
    {
        $destinataire = $request->user();
        $demande = DemandeCredit::with(['demandeur.compte'])->findOrFail($id);

        if ($demande->destinataire_id !== $destinataire->id) {
            abort(403, 'Vous n\'êtes pas autorisé à valider cette demande de crédit.');
        }

        if ($demande->statut !== 'en_attente') {
            return back()->withErrors([
                'demande' => 'Cette demande de crédit a déjà été traitée.',
            ]);
        }

        $soldeDestinataire = (float) ($destinataire->compte?->solde ?? 0);
        if ($soldeDestinataire < $demande->montant) {
            return back()->withErrors([
                'demande' => 'Votre solde ('.number_format($soldeDestinataire, 0, ',', ' ').' FCFA) est insuffisant pour valider cette recharge de '.number_format($demande->montant, 0, ',', ' ').' FCFA.',
            ]);
        }

        DB::transaction(function () use ($destinataire, $demande) {
            $destinataire->compte()->decrement('solde', $demande->montant);
            $demande->demandeur->compte()->increment('solde', $demande->montant);

            Transaction::create([
                'reference' => 'CRD-'.strtoupper(Str::random(8)),
                'type' => 'depot',
                'montant' => $demande->montant,
                'expediteur_id' => $destinataire->id,
                'destinataire_id' => $demande->demandeur_id,
                'statut' => 'reussie',
            ]);

            $demande->update(['statut' => 'validee']);
        });

        return back()->with('succes', 'Demande validée ! '.number_format($demande->montant, 0, ',', ' ').' FCFA ont été crédités sur le compte de '.$demande->demandeur->prenom.' '.$demande->demandeur->nom.'.');
    }

    public function refuser(Request $request, int $id)
    {
        $destinataire = $request->user();
        $demande = DemandeCredit::findOrFail($id);

        if ($demande->destinataire_id !== $destinataire->id) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette demande.');
        }

        if ($demande->statut !== 'en_attente') {
            return back()->withErrors([
                'demande' => 'Cette demande a déjà été traitée.',
            ]);
        }

        $demande->update(['statut' => 'refusee']);

        return back()->with('succes', 'La demande de crédit a été refusée.');
    }
}
