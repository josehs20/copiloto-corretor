<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Services\AIService;
use App\Services\PDFGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdGeneratorController extends Controller
{
    public function generate(Request $request)
    {
        $user = $request->user();

        // Check credits
        if ($user->credits <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Créditos insuficientes. Adquira mais créditos para gerar novos anúncios.',
            ], 402);
        }

        $request->validate([
            'text' => 'required|string|max:10000',
        ]);

        $rawText = $request->input('text');

        $aiService = new AIService();

        // Se for uma resposta complementar (vindo de perguntas anteriores)
        $previousText = $request->input('previous_text', '');

        if ($previousText) {
            $rawText = $previousText . "\n\nInformações complementares fornecidas pelo usuário:\n" . $rawText;
        }

        $result = $aiService->analyzeOrGenerate($rawText, $user);
    
        // Se faltam informações, retorna as perguntas sem consumir crédito
        if (!$result['complete']) {
            return response()->json([
                'success' => true,
                'incomplete' => true,
                'questions' => $result['questions'],
                'partial_text' => $rawText,
            ]);
        }

        // Se está completo, consome crédito, salva e retorna os anúncios
        DB::beginTransaction();

        try {
            $user->decrement('credits');

            $property = Property::create([
                'user_id' => $user->id,
                'raw_input' => $rawText,
                'portal_text' => $result['portal_text'],
                'instagram_text' => $result['instagram_text'],
                'whatsapp_text' => $result['whatsapp_text'],
            ]);

            // Generate PDF
            try {
                $pdfService = new PDFGeneratorService();
                $pdfPath = $pdfService->generate($property);
                $property->update(['pdf_path' => $pdfPath]);
            } catch (\Exception $e) {
                Log::warning('PDF generation failed', [
                    'property_id' => $property->id,
                    'message' => $e->getMessage(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'incomplete' => false,
                'data' => [
                    'id' => $property->id,
                    'portal_text' => $property->portal_text,
                    'instagram_text' => $property->instagram_text,
                    'whatsapp_text' => $property->whatsapp_text,
                    'pdf_path' => $property->pdf_path ? asset('storage/' . $property->pdf_path) : null,
                ],
                'credits' => $user->fresh()->credits,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Ad generation failed', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar anúncios: ' . $e->getMessage(),
            ], 500);
        }
    }
}