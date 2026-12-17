<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnexionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConnexionController extends Controller
{
    public function connecter(ConnexionRequest $request)
    {
        $donnees = $request->validated();

        if (Auth::attempt([
            'telephone' => $donnees['telephone'],
            'password' => $donnees['password'],
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        throw ValidationException::withMessages([
            'telephone' => 'Le numéro de téléphone ou le mot de passe est incorrect.',
        ]);
    }
}
