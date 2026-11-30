<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemoireDocumentController extends Controller
{
    public function consulter(Request $request, Memoire $memoire): View
    {
        $user = $request->user();

        if (! $memoire->peutEtreConsultePar($user)) {
            abort(403, 'Vous n\'êtes pas autorisé à consulter ce mémoire.');
        }

        $memoire->load(['etudiant', 'encadreur', 'filiere', 'anneeAcademique']);
        $peutTelecharger = $memoire->peutEtreTelechargePar($user);

        return view('memoires.consulter', compact('memoire', 'peutTelecharger'));
    }

    public function fluxPdf(Request $request, Memoire $memoire): StreamedResponse
    {
        $user = $request->user();

        if (! $memoire->peutEtreConsultePar($user)) {
            abort(403, 'Accès non autorisé.');
        }

        if (! $memoire->fichier_pdf || ! Storage::disk('local')->exists($memoire->fichier_pdf)) {
            abort(404, 'Fichier PDF introuvable.');
        }

        $nomFichier = Str::slug($memoire->titre) . '.pdf';

        return Storage::disk('local')->response($memoire->fichier_pdf, $nomFichier, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $nomFichier . '"',
        ]);
    }

    public function telecharger(Request $request, Memoire $memoire): StreamedResponse
    {
        $user = $request->user();

        if (! $memoire->peutEtreTelechargePar($user)) {
            abort(403, 'Le téléchargement n\'est pas autorisé pour ce mémoire (consultation en lecture seule uniquement).');
        }

        if (! $memoire->fichier_pdf || ! Storage::disk('local')->exists($memoire->fichier_pdf)) {
            abort(404, 'Fichier PDF introuvable.');
        }

        $nomFichier = Str::slug($memoire->titre) . '.pdf';

        return Storage::disk('local')->download($memoire->fichier_pdf, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}