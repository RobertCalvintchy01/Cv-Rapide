<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormationController extends Controller
{
    /**
     * Afficher les formations du client connecté.
     */
    public function index()
    {
        $formations = Auth::user()
            ->formations()
            ->orderByDesc('date_debut')
            ->get();

        return view('formations.index', compact('formations'));
    }

    /**
     * Afficher le formulaire d'ajout.
     */
    public function create()
    {
        return view('formations.create');
    }

    /**
     * Enregistrer une nouvelle formation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'diplome' => ['required', 'string', 'max:255'],
            'etablissement' => ['nullable', 'string', 'max:255'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'en_cours' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'diplome.required' => 'Le diplôme ou la formation est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        Auth::user()->formations()->create([
            'diplome' => $validated['diplome'],
            'etablissement' => $validated['etablissement'] ?? null,
            'lieu' => $validated['lieu'] ?? null,
            'date_debut' => $validated['date_debut'] ?? null,
            'date_fin' => $validated['date_fin'] ?? null,
            'en_cours' => $request->boolean('en_cours'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('formations.index')
            ->with('success', 'Votre formation a été ajoutée.');
    }

    /**
     * Afficher une formation.
     */
    public function show(Formation $formation)
    {
        abort_unless($formation->user_id === Auth::id(), 403);

        return view('formations.show', compact('formation'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Formation $formation)
    {
        abort_unless($formation->user_id === Auth::id(), 403);

        return view('formations.edit', compact('formation'));
    }

    /**
     * Modifier une formation.
     */
    public function update(Request $request, Formation $formation)
    {
        abort_unless($formation->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'diplome' => ['required', 'string', 'max:255'],
            'etablissement' => ['nullable', 'string', 'max:255'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'en_cours' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'diplome.required' => 'Le diplôme ou la formation est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        $formation->update([
            'diplome' => $validated['diplome'],
            'etablissement' => $validated['etablissement'] ?? null,
            'lieu' => $validated['lieu'] ?? null,
            'date_debut' => $validated['date_debut'] ?? null,
            'date_fin' => $validated['date_fin'] ?? null,
            'en_cours' => $request->boolean('en_cours'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('formations.index')
            ->with('success', 'Votre formation a été modifiée.');
    }

    /**
     * Supprimer une formation.
     */
    public function destroy(Formation $formation)
    {
        abort_unless($formation->user_id === Auth::id(), 403);

        $formation->delete();

        return redirect()
            ->route('formations.index')
            ->with('success', 'Votre formation a été supprimée.');
    }
}