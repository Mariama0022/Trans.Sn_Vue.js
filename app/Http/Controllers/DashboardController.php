<?php

namespace App\Http\Controllers;

use App\Models\DemandeCredit;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $utilisateur = $request->user()->load(['compte', 'creePar:id,nom,prenom,telephone,role']);

        $transactions = Transaction::where('expediteur_id', $utilisateur->id)
            ->orWhere('destinataire_id', $utilisateur->id)
            ->with(['expediteur:id,nom,prenom,telephone,role', 'destinataire:id,nom,prenom,telephone,role'])
            ->latest()
            ->take(50)
            ->get();

        $distributeurs = [];
        if ($utilisateur->role === 'admin') {
            $distributeurs = User::where('role', 'distributeur')
                ->with(['compte', 'creePar:id,nom,prenom,telephone'])
                ->latest()
                ->get()
                ->map(fn ($d) => [
                    'id' => $d->id,
                    'nom' => $d->nom,
                    'prenom' => $d->prenom,
                    'telephone' => $d->telephone,
                    'solde' => $d->compte?->solde ?? 0,
                    'cree_par' => $d->creePar ? [
                        'id' => $d->creePar->id,
                        'nom' => $d->creePar->nom,
                        'prenom' => $d->creePar->prenom,
                    ] : null,
                ]);
        } elseif ($utilisateur->role === 'distributeur') {
            $distributeurs = User::where('role', 'distributeur')
                ->where('cree_par_id', $utilisateur->id)
                ->with('compte')
                ->latest()
                ->get()
                ->map(fn ($d) => [
                    'id' => $d->id,
                    'nom' => $d->nom,
                    'prenom' => $d->prenom,
                    'telephone' => $d->telephone,
                    'solde' => $d->compte?->solde ?? 0,
                ]);
        }

        $demandesCreditRecues = [];
        if (in_array($utilisateur->role, ['admin', 'distributeur'])) {
            $demandesCreditRecues = DemandeCredit::where('destinataire_id', $utilisateur->id)
                ->with('demandeur:id,nom,prenom,telephone')
                ->latest()
                ->get();
        }

        $demandesCreditEnvoyees = [];
        if ($utilisateur->role === 'distributeur') {
            $demandesCreditEnvoyees = DemandeCredit::where('demandeur_id', $utilisateur->id)
                ->with('destinataire:id,nom,prenom,telephone')
                ->latest()
                ->get();
        }

        $clients = User::where('role', 'client')
            ->where('id', '!=', $utilisateur->id)
            ->latest()
            ->get(['id', 'nom', 'prenom', 'telephone']);

        $qrCodeInitial = QrCodeController::genererPourUtilisateur($utilisateur);

        return Inertia::render('Dashboard', [
            'utilisateur' => [
                'id' => $utilisateur->id,
                'nom' => $utilisateur->nom,
                'prenom' => $utilisateur->prenom,
                'telephone' => $utilisateur->telephone,
                'role' => $utilisateur->role,
                'solde' => (float) ($utilisateur->compte?->solde ?? 0),
                'cree_par' => $utilisateur->creePar ? [
                    'id' => $utilisateur->creePar->id,
                    'nom' => $utilisateur->creePar->nom,
                    'prenom' => $utilisateur->creePar->prenom,
                    'telephone' => $utilisateur->creePar->telephone,
                    'role' => $utilisateur->creePar->role,
                ] : null,
            ],
            'transactions' => $transactions,
            'distributeurs' => $distributeurs,
            'demandesCreditRecues' => $demandesCreditRecues,
            'demandesCreditEnvoyees' => $demandesCreditEnvoyees,
            'clients' => $clients,
            'qrCodeInitial' => $qrCodeInitial,
        ]);
    }
}
