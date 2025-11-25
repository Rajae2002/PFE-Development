<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compte;
use App\Models\Apprenant;
use App\Models\Tuteur;
use App\Models\TuteurApprenant;

class TuteurController extends Controller
{
    /**
     * Summary of linkToApprenant
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * it link apprenant to  tutuer based on email 
     * and check that the sender of request it a tuteur
     */
    public function linkToApprenant(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:comptes,email',
        ]);

        /** @var \App\Models\Compte $compte */
        $compte = auth()->user();

        if ($compte->role !== 'tuteur') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Find apprenant by email in comptes
        $apprenantCompte = Compte::where('email', $request->email)
            ->where('role', 'apprenant')
            ->first();

        if (!$apprenantCompte) {
            return response()->json(['error' => 'Apprenant introuvable'], 404);
        }

        $tuteurId    = $compte->personne_id;
        $apprenantId = $apprenantCompte->personne_id;

        // Check that the apprenant exists in table apprenants
        if (!Apprenant::find($apprenantId)) {
            return response()->json(['error' => 'Aucune entrée apprenant liée à ce compte.'], 404);
        }

        // Create or update the association
        $pivot = TuteurApprenant::firstOrCreate([
            'tuteur_id'    => $tuteurId,
            'apprenant_id' => $apprenantId,
        ]);

        return response()->json([
            'message' => 'Association réussie',
            'apprenant_id' => $apprenantId
        ]);
    }
    /**
     * Summary of mesApprenants
     * @return mixed|\Illuminate\Http\JsonResponse
     * 
     * it list all apprenent linked to a tuteur
     */
    public function mesApprenants()
    {
        $tuteur = auth()->user();

        if ($tuteur->role !== 'tuteur') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $tuteurId = $tuteur->personne_id;

        $apprenants = TuteurApprenant::where('tuteur_id', $tuteurId)
            ->with(['apprenant.personne', 'apprenant.compte'])
            ->get()
            ->map(function ($link) {
                return [
                    'id'       => $link->apprenant->id,
                    'nom'      => $link->apprenant->personne->nom ?? '',
                    'prenom'   => $link->apprenant->personne->prenom ?? '',
                    'email'    => $link->apprenant->compte->email ?? '',
                    'mineur'   => $link->apprenant->estMineur,
                ];
            });

        return response()->json(['apprenants' => $apprenants]);
    }
}
