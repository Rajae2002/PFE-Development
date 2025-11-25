<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Abonnement;
use Carbon\Carbon;
use App\Services\PaymentGateway\GatewayFactory;
use App\Models\Pack;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Services\PaymentGateway\BankTransferGateway;


class PaymentController extends Controller
{
    /*create payment for payapl */
    public function create(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $gateway = GatewayFactory::make('paypal');
        $order = $gateway->createOrder($request->amount);

        $approval = collect($order['links'])->firstWhere('rel', 'approve');
        $approvalUrl = $approval['href'] ?? null;

        return response()->json([
            'order_id' => $order['id'],
        ]);
    }

    /*capture the response of the create that send an orderId to be finalize*/
    public function capture(Request $request)
    {
        $request->validate([
            'orderID' => 'required|string',
            'pack_id' => 'required|exists:packs,idPack',
            'apprenant_id' => 'required|exists:apprenants,id',
        ]);

        $gateway = GatewayFactory::make('paypal');
        $data = $gateway->captureOrder($request->orderID);

        $capture = data_get($data, 'purchase_units.0.payments.captures.0');

        if (!$capture) {
            return response()->json(['error' => 'Unexpected PayPal response format.'], 500);
        }

        $paiement = Paiement::create([
            'montant'      => $capture['amount']['value'],
            'datePaiement'  => Carbon::parse($capture['create_time'])->toDateString(),
            'moyenPaiement' => 'paypal',
            'status'       => $capture['status'],
            'pathRecu'     => '',
        ]);

        $filename = 'receipts/' . $paiement->idPaiement . '.pdf';
        $pdf = Pdf::loadView('pdf.receipt', ['paiement' => $paiement]);
        Storage::disk('public')->put($filename, $pdf->output());

        $paiement->pathRecu = $filename;
        $paiement->save();


        $updated = DB::table('abonnements')
            ->where('apprenant_id', $request->apprenant_id)
            ->where('pack_id', $request->pack_id)
            ->update([
                'paiement_id'         => $paiement->idPaiement,
                'dateDernierPaiement' => now()->toDateString(),
                'statut'              => 'actif',
            ]);

        if ($updated) {
            // Fetch the updated record
            $abonnement = DB::table('abonnements')
                ->where('apprenant_id', $request->apprenant_id)
                ->where('pack_id', $request->pack_id)
                ->first();

            return response()->json([
                'message' => 'Abonnement mis à jour avec le nouveau paiement',
                'paiement' => $paiement,
                'abonnement' => $abonnement,
                'receipt_url' => Storage::disk('public')->url($filename),
            ]);
        }


        $abonnement = Abonnement::create([
            'apprenant_id'        => $request->apprenant_id,
            'pack_id'             => $request->pack_id,
            'paiement_id'         => $paiement->idPaiement,
            'dateDebut'           => now()->toDateString(),
            'statut'              => 'actif',
            'dateDernierPaiement' => now()->toDateString(),
        ]);

        return response()->json([
            'message' => 'Paiement et abonnement enregistrés',
            'paiement' => $paiement,
            'abonnement' => $abonnement,
            'receipt_url' => Storage::disk('public')->url($filename),

        ]);
    }
    /* list all paiment for admin to seee*/
    public function listAll()
    {

        if (auth()->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        $paiements = Paiement::with('abonnements.apprenant.personne')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'paiements' => $paiements
        ]);
    }

    /*intial paiment of tuteur for apprenant */
    public function tuteurPayInit(Request $request)
    {
        $request->validate([
            'apprenant_id' => 'required|exists:apprenants,id',
            'pack_id'      => 'required|exists:packs,idPack',
        ]);

        $tuteur = auth()->user();
        if ($tuteur->role !== 'tuteur') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Ensure the apprenant is linked to this tuteur
        $linked = \App\Models\TuteurApprenant::where('tuteur_id', $tuteur->personne_id)
            ->where('apprenant_id', $request->apprenant_id)
            ->exists();

        if (!$linked) {
            return response()->json(['error' => 'Cet apprenant ne vous est pas lié'], 403);
        }

        $pack = Pack::findOrFail($request->pack_id);

        $gateway = GatewayFactory::make('paypal');
        $order = $gateway->createOrder($pack->prix);

        $approvalUrl = collect($order['links'])->firstWhere('rel', 'approve')['href'] ?? null;

        return response()->json([
            'order_id'     => $order['id'],
            'approval_url' => $approvalUrl,
            'apprenant_id' => $request->apprenant_id,
            'pack_id'      => $pack->idPack,
            'prix'         => $pack->prix,
        ]);
    }


    /*this is responceple for vierment recipte with minimal ocr that check only montant it call validateTransfer
    from banktransfer gateway*/
    public function uploadVirement(Request $request, BankTransferGateway $bankTransferGateway)
    {
        $data = $request->validate([
            'apprenant_id' => 'required|exists:apprenants,id',
            'pack_id'      => 'required|exists:packs,idPack',
            'receipt'      => 'required|file|mimes:jpeg,png,pdf|max:5120',
        ]);

        $data['receipt'] = $request->file('receipt');

        $result = $bankTransferGateway->validateTransfer($data);

        if ($result['status'] === 'failed') {
            return response()->json($result, 400);
        }

        return response()->json($result, 201);
    }
}
