<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * Afficher la page de connexion administrateur.
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * Connecter l'administrateur.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('messages.index');
        }

        return back()
            ->withErrors([
                'email' => 'Les identifiants sont incorrects.',
            ])
            ->withInput($request->only('email'));
    }

    /**
     * Déconnecter l'administrateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Afficher le formulaire de changement de mot de passe.
     */
    public function showChangePassword()
    {
        return view('admin.change-password');
    }

    /**
     * Modifier le mot de passe de l'administrateur.
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Veuillez saisir votre mot de passe actuel.',
            'password.required' => 'Veuillez saisir un nouveau mot de passe.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        if (!Hash::check($validated['current_password'], Auth::user()->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Votre mot de passe actuel est incorrect.',
                ]);
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}