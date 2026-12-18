<?php

namespace App\Http\Controllers;

use App\Models\Langue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LangueController extends Controller
{
    /**
     * Afficher les langues de l'utilisateur connecté.
     */
    public function index()
    {
        $langues = Auth::user()
            ->langues()
            ->orderBy('created_at')
            ->get();

        return view('langues.index', compact('langues'));
    }

    /**
     * Afficher le formulaire d'ajout.
     */
    public function create()
    {
        return view('langues.create');
    }

    /**
     * Enregistrer une nouvelle langue.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'niveau' => 'required|string|max:100',
        ]);

        Auth::user()->langues()->create([
            'nom' => $request->nom,
            'niveau' => $request->niveau,
        ]);

        return redirect()
            ->route('langues.index')
            ->with('success', 'La langue a été ajoutée avec succès.');
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Langue $langue)
    {
        abort_unless($langue->user_id === Auth::id(), 403);

        return view('langues.edit', compact('langue'));
    }

    /**
     * Mettre à jour une langue.
     */
    public function update(Request $request, Langue $langue)
    {
        abort_unless($langue->user_id === Auth::id(), 403);

        $request->validate([
            'nom' => 'required|string|max:100',
            'niveau' => 'required|string|max:100',
        ]);

        $langue->update([
            'nom' => $request->nom,
            'niveau' => $request->niveau,
        ]);

        return redirect()
            ->route('langues.index')
            ->with('success', 'La langue a été modifiée avec succès.');
    }

    /**
     * Supprimer une langue.
     */
    public function destroy(Langue $langue)
    {
        abort_unless($langue->user_id === Auth::id(), 403);

        $langue->delete();

        return redirect()
            ->route('langues.index')
            ->with('success', 'La langue a été supprimée avec succès.');
    }
}