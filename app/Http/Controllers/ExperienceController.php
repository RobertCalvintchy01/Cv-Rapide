<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Auth::user()
            ->experiences()
            ->orderByDesc('date_debut')
            ->get();

        return view('experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'poste' => ['required', 'string', 'max:255'],
            'entreprise' => ['nullable', 'string', 'max:255'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'en_cours' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'poste.required' => 'Le poste est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        Auth::user()->experiences()->create([
            'poste' => $validated['poste'],
            'entreprise' => $validated['entreprise'] ?? null,
            'lieu' => $validated['lieu'] ?? null,
            'date_debut' => $validated['date_debut'] ?? null,
            'date_fin' => $validated['date_fin'] ?? null,
            'en_cours' => $request->boolean('en_cours'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Votre expérience professionnelle a été ajoutée.');
    }

    public function edit(Experience $experience)
    {
        abort_unless($experience->user_id === Auth::id(), 403);

        return view('experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        abort_unless($experience->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'poste' => ['required', 'string', 'max:255'],
            'entreprise' => ['nullable', 'string', 'max:255'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'en_cours' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'poste.required' => 'Le poste est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        $experience->update([
            'poste' => $validated['poste'],
            'entreprise' => $validated['entreprise'] ?? null,
            'lieu' => $validated['lieu'] ?? null,
            'date_debut' => $validated['date_debut'] ?? null,
            'date_fin' => $validated['date_fin'] ?? null,
            'en_cours' => $request->boolean('en_cours'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Votre expérience professionnelle a été modifiée.');
    }

    public function destroy(Experience $experience)
    {
        abort_unless($experience->user_id === Auth::id(), 403);

        $experience->delete();

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Votre expérience professionnelle a été supprimée.');
    }
}