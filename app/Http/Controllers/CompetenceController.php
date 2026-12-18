<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences = Auth::user()
            ->competences()
            ->orderBy('nom')
            ->get();

        return view('competences.index', compact('competences'));
    }

    public function create()
    {
        return view('competences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'niveau' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'nom.required' => 'Le nom de la compétence est obligatoire.',
        ]);

        Auth::user()->competences()->create([
            'nom' => $validated['nom'],
            'niveau' => $validated['niveau'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('competences.index')
            ->with('success', 'Votre compétence a été ajoutée.');
    }

    public function show(Competence $competence)
    {
        abort_unless($competence->user_id === Auth::id(), 403);

        return view('competences.show', compact('competence'));
    }

    public function edit(Competence $competence)
    {
        abort_unless($competence->user_id === Auth::id(), 403);

        return view('competences.edit', compact('competence'));
    }

    public function update(Request $request, Competence $competence)
    {
        abort_unless($competence->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'niveau' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'nom.required' => 'Le nom de la compétence est obligatoire.',
        ]);

        $competence->update([
            'nom' => $validated['nom'],
            'niveau' => $validated['niveau'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('competences.index')
            ->with('success', 'Votre compétence a été modifiée.');
    }

    public function destroy(Competence $competence)
    {
        abort_unless($competence->user_id === Auth::id(), 403);

        $competence->delete();

        return redirect()
            ->route('competences.index')
            ->with('success', 'Votre compétence a été supprimée.');
    }
}