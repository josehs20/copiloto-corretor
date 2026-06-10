<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AudioTranscriptionService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    }

    /**
     * @throws \Exception
     */
    public function transcribe(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new \Exception('Audio file not found: ' . $filePath);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->attach(
                'file',
                file_get_contents($filePath),
                basename($filePath)
            )->post('https://api.openai.com/v1/audio/transcriptions', [
                'model' => 'whisper-1',
                'response_format' => 'text',
                'language' => 'pt',
            ]);

            if ($response->failed()) {
                Log::error('Whisper API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new \Exception('Falha na transcrição do áudio: ' . $response->body());
            }

            return trim($response->body());
        } catch (RequestException $e) {
            Log::error('Whisper API request exception', [
                'message' => $e->getMessage(),
            ]);
            throw new \Exception('Erro de conexão com o serviço de transcrição.');
        }
    }
}