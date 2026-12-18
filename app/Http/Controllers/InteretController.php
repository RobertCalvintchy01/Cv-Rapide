<?php

namespace App\Http\Controllers;

use App\Models\Interet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteretController extends Controller
{
    public function index()
    {
        $interets = Auth::user()
            ->interets()
            ->orderBy('created_at')
            ->get();

        return view('interets.index', compact('interets'));
    }

    public function create()
    {
        return view('interets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
        ]);

        Auth::user()->interets()->create([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route('interets.index')
            ->with('success', 'L’intérêt a été ajouté avec succès.');
    }

    public function edit(Interet $interet)
    {
        abort_unless($interet->user_id === Auth::id(), 403);

        return view('interets.edit', compact('interet'));
    }

    public function update(Request $request, Interet $interet)
    {
        abort_unless($interet->user_id === Auth::id(), 403);

        $request->validate([
            'nom' => 'required|string|max:100',
        ]);

        $interet->update([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route('interets.index')
            ->with('success', 'L’intérêt a été modifié avec succès.');
    }

    public function destroy(Interet $interet)
    {
        abort_unless($interet->user_id === Auth::id(), 403);

        $interet->delete();

        return redirect()
            ->route('interets.index')
            ->with('success', 'L’intérêt a été supprimé avec succès.');
    }
}
