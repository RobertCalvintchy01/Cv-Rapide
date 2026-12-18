<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    
    public function show()
    {
        $user = Auth::user();

        $cv = $user?->cv;

        $experiences = $user
            ? $user->experiences()->orderByDesc('date_debut')->get()
            : collect();

        $formations = $user
            ? $user->formations()->orderByDesc('date_debut')->get()
            : collect();

        // Charger les compétences de l'utilisateur connecté
        $competences = $user
            ? $user->competences()->latest()->get()
            : collect();

        // Charger les langues de l'utilisateur connecté
        $langues = $user
            ? $user->langues()->orderBy('created_at')->get()
            : collect();

            $interets = $user
    ? $user->interets()->orderBy('created_at')->get()
    : collect();

        return view('welcome', compact(
            'cv',
            'experiences',
            'formations',
            'competences',
            'langues',
            'interets',
        ));
    }

    public function edit()
    {
        $user = Auth::user();

        $cv = $user->cv;

        return view('cv.edit', compact('cv'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['nullable', 'string', 'max:255'],
            'profession' => ['required', 'string', 'max:255'],
            'ville' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'profession.required' => 'La profession est obligatoire.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format JPG, JPEG, PNG ou WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $cv = Auth::user()->cv;

        if (!$cv) {
            $cv = new Cv();

            $cv->user_id = Auth::id();
        }

        $cv->titre = $validated['titre'] ?? null;
        $cv->profession = $validated['profession'];
        $cv->ville = $validated['ville'] ?? null;
        $cv->telephone = $validated['telephone'] ?? null;
        $cv->description = $validated['description'] ?? null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');

            $cv->photo = $photoPath;
        }

        $cv->save();

        return redirect()
            ->route('account')
            ->with('success', 'Votre CV a été enregistré avec succès.');
    }
}