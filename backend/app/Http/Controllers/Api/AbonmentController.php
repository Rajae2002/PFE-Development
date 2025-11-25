<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Http\Request;
use App\Models\Apprenant;

class AbonmentController extends Controller
{

    public function seePackAbonmenet(Request $request)
    { 
        //here checking the auth user by reading the token sent from the front
        $user = auth()->user();

        //checking the role of user

        if ($user->role !== 'apprenant') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        //find the apprenant

        $appre = Apprenant::find(auth()->user()->personne_id);

        if (!$appre) {
            return response()->json(['error' => 'No apprenant record found'], 404);
        }

        //get the abonnement to see the data

        $abon = Abonnement::where('apprenant_id', $appre->id)
            ->with('pack')
            ->get();
        if ($abon->isEmpty()) {
            return response()->json([
                'is_active' => false,
                'packs' => [],
                'message' => 'No subscription found'
            ]);
        }

        $activeAbon = $abon->filter(function($sub) {
            return strtolower($sub->statut) == 'actif';
        });

        //return the data needed

        return response()->json([
            'is_active' => $activeAbon->isNotEmpty(),
            'packs' => $activeAbon->map(function ($sub) {
                return [
                    'pack_id' => $sub->pack->idPack ?? null,
                    'pack_name' => $sub->pack->titre ?? null,
                    'statut' => $sub->statut,
                    'last_payment' => $sub->dateDernierPaiement
                ];
            })->values()
        ]);
    }
}
