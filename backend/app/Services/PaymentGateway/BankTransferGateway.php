<?php

namespace App\Services\PaymentGateway;

use App\Models\Paiement;
use App\Models\Pack;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Carbon\Carbon;
use thiagoalessio\TesseractOCR\TesseractOCR;

class BankTransferGateway implements ManualGatewayInterface
{
    public function validateTransfer(array $data): array
    {
        $apprenantId = $data['apprenant_id'];
        $packId = $data['pack_id'];
        $receiptFile = $data['receipt'];

        // Save the receipt temporarily
        $tempPath = $receiptFile->store('temp_receipts', 'public');

        // OCR Processing
        $ocrResult = $this->runRealOCR($tempPath);

        if (!$ocrResult['success']) {
            return [
                'status' => 'failed',
                'message' => 'OCR failed: ' . ($ocrResult['error'] ?? 'Unknown error'),
                'ocr_text' => $ocrResult['text'] ?? null,
            ];
        }

        // Validate amount against Pack price
        $pack = Pack::where('idPack', $packId)->firstOrFail();
        $expectedMontant = $pack->prix;

        if (abs($ocrResult['montant'] - $expectedMontant) > 0.01) {
            return [
                'status' => 'failed',
                'message' => 'Montant does not match the expected price.',
                'expected' => $expectedMontant,
                'detected' => $ocrResult['montant'],
                'ocr_text' => $ocrResult['text'],
            ];
        }

        // Create Paiement
        $paiement = Paiement::create([
            'montant' => $ocrResult['montant'],
            'dateDernierPaiement' => now(),
            'moyenPaiement' => 'bank_transfer',
            'status' => 'validated',
            'pathRecu' => '',
        ]);

        // Check if abonnement exists (safe composite key check)
        $exists = DB::table('abonnements')
            ->where('apprenant_id', $apprenantId)
            ->where('pack_id', $packId)
            ->exists();

        if ($exists) {
            // Update existing abonnement
            DB::table('abonnements')
                ->where('apprenant_id', $apprenantId)
                ->where('pack_id', $packId)
                ->update([
                    'paiement_id'         => $paiement->idPaiement,
                    'dateDernierPaiement' => now()->toDateString(),
                    'statut'              => 'actif',
                ]);
        } else {
            // Insert new abonnement
            DB::table('abonnements')->insert([
                'apprenant_id'        => $apprenantId,
                'pack_id'             => $packId,
                'paiement_id'         => $paiement->idPaiement,
                'dateDebut'           => now()->toDateString(),
                'statut'              => 'actif',
                'dateDernierPaiement' => now()->toDateString(),
            ]);
        }

        // Generate receipt PDF
        $pdfPath = $this->generateReceiptPdf($paiement, [
            'apprenant_id' => $apprenantId,
            'pack_id' => $packId
        ]);

        $paiement->update(['pathRecu' => $pdfPath]);

        // Delete temporary uploaded receipt
        // Storage::disk('public')->delete($tempPath);

        return [
            'status' => 'success',
            'receipt_url' => Storage::disk('public')->url($pdfPath),
            'paiement' => $paiement,
        ];
    }

    public function getGatewayName(): string
    {
        return 'bank_transfer';
    }

    protected function runRealOCR($filePath)
    {
        $fullPath = Storage::disk('public')->path($filePath);

        try {
            $text = (new TesseractOCR($fullPath))
                ->lang('fra+eng') // French + English OCR
                ->run();

            $montant = $this->extractAmountFromText($text);

            if ($montant === null) {
                return [
                    'success' => false,
                    'error' => 'Montant not found in receipt text',
                    'text' => $text,
                ];
            }

            return [
                'success' => true,
                'montant' => $montant,
                'text' => $text,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function extractAmountFromText(string $text)
    {
        // Regex to find amount like 1234.56 or 1 234,56
        if (preg_match('/(\d{1,3}(?:[\s.,]\d{3})*(?:[.,]\d{2}))/u', $text, $matches)) {
            $amount = str_replace([' ', ','], ['', '.'], $matches[1]); // Normalize
            return floatval($amount);
        }

        return null;
    }

    protected function generateReceiptPdf($paiement, array $abonnementData)
    {
        $pdf = Pdf::loadView('pdf.receipt', [
            'paiement' => $paiement,
            'abonnement' => $abonnementData,
            'date' => Carbon::now()->toDateString(),
        ]);

        $fileName =  $paiement->idPaiement . '.pdf';
        $filePath = 'receipts/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }
}
