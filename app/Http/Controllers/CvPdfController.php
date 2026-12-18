<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class CvPdfController extends Controller
{
    public function download()
    {
        $user = Auth::user();

        $cv = $user->cv;

        $experiences = $user
            ->experiences()
            ->orderByDesc('date_debut')
            ->get();

        $formations = $user
            ->formations()
            ->orderByDesc('date_debut')
            ->get();

        $langues = $user
            ->langues()
            ->orderBy('created_at')
            ->get();

        $interets = $user
            ->interets()
            ->orderBy('created_at')
            ->get();

        $pdf = Pdf::loadView('cv-pdf', [
            'user' => $user,
            'cv' => $cv,
            'experiences' => $experiences,
            'formations' => $formations,
            'langues' => $langues,
            'interets' => $interets,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'CV-' . $user->name . '.pdf'
        );
    }
}