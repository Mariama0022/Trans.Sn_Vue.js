<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable([
    'nom',
    'prenom',
    'telephone',
    'role',
    'cree_par_id',
    'name',
    'email',
    'password',
])]
#[Hidden([
    'password',
    'two_factor_secret',
    'two_factor_recovery_codes',
    'remember_token',
])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function compte(): HasOne
    {
        return $this->hasOne(Compte::class);
    }

    public function transactionsEnvoyees(): HasMany
    {
        return $this->hasMany(Transaction::class, 'expediteur_id');
    }

    public function transactionsRecues(): HasMany
    {
        return $this->hasMany(Transaction::class, 'destinataire_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par_id');
    }

    public function distributeursCrees(): HasMany
    {
        return $this->hasMany(User::class, 'cree_par_id');
    }

    public function demandesCreditEnvoyees(): HasMany
    {
        return $this->hasMany(DemandeCredit::class, 'demandeur_id');
    }

    public function demandesCreditRecues(): HasMany
    {
        return $this->hasMany(DemandeCredit::class, 'destinataire_id');
    }
}
