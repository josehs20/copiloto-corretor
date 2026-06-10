<?php

namespace App\Services;

use App\Models\User;
use Gemini\Data\Content;
use Gemini\Data\GenerationConfig;
use Gemini\Factory;
use Illuminate\Support\Facades\Log;

class AIService
{
    private \Gemini\Client $client;
    private string $apiKey;

    private array $freeModels = [
        'gemini-2.5-flash-lite',
        'gemini-2.0-flash',
        'gemini-2.5-flash',
        'gemini-1.5-flash',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');

        $this->client = (new Factory())
            ->withApiKey($this->apiKey)
            ->make();
    }

    public function getRequiredFields(): array
    {
        $prompts = $this->loadPrompts();
        return $this->extractRequiredFields($prompts);
    }

    private function extractRequiredFields(array $prompts): array
    {
        $fields = [];
        foreach ($prompts as $prompt) {
            preg_match_all('/\[([^\]]+)\]/', $prompt, $matches);
            foreach ($matches[1] as $field) {
                $field = trim($field);
              
                if (!empty($field) && !in_array($field, $fields)) {
                    $fields[] = $field;
                }
            }
        }
        return $fields;
    }

    /**
     * Executa generateContent com rotacao automatica de modelos gratuitos.
     * Se um modelo atinge quota, tenta o proximo.
     */
    private function callWithRotation(
        string $prompt,
        ?Content $systemInstruction = null,
        array $generationConfig = []
    ) {
        $models = $this->freeModels;
        $preferred = config('services.gemini.model');
        if ($preferred && !in_array($preferred, $models)) {
            $models = array_merge([$preferred], $models);
        }

        $lastError = null;
    
        foreach ($models as $model) {
            try {
                Log::info("AIService: trying model {$model}");
                $builder = $this->client->generativeModel($model);
                if ($systemInstruction) {
                    $builder = $builder->withSystemInstruction($systemInstruction);
                }
                if (!empty($generationConfig)) {
                    $builder = $builder->withGenerationConfig(new GenerationConfig(...$generationConfig));
                }
                return $builder->generateContent($prompt);
            } catch (\Exception $e) {
                $lastError = $e;
                $msg = $e->getMessage();
                if (
                    str_contains($msg, 'quota') ||
                    str_contains($msg, 'rate') ||
                    str_contains($msg, 'limit') ||
                    str_contains($msg, 'RESOURCE_EXHAUSTED') ||
                    str_contains($msg, '429')
                ) {
                    Log::warning("AIService: model {$model} hit quota, rotating");
                    continue;
                }
                throw $e;
            }
        }

        throw $lastError ?? new \Exception('Nenhum modelo Gemini disponivel no momento.');
    }

    public function analyzeOrGenerate(string $rawText, User $user): array
    {
        $prompts = $this->loadPrompts();

        $variables = [
            'CORRETOR_NOME' => $user->name ?? 'Corretor',
            'CORRETOR_CRECI' => $user->creci ?? 'Não informado',
            'CORRETOR_WHATSAPP' => $user->whatsapp ?? 'Não informado',
            'DADOS_BRUTOS' => $rawText,
        ];

        $promptsFilled = [];
        foreach ($prompts as $key => $template) {
            $promptsFilled[$key] = $this->fillTemplate($template, $variables);
        }
    
        $requiredFields = $this->extractRequiredFields($prompts);

        try {
            $fieldsList = '';
            foreach ($requiredFields as $i => $field) {
                $fieldsList .= ($i + 1) . ". " . $field . "\n";
            }

            $checkPrompt = "Voce e um assistente que ajuda corretores a criar anuncios imobiliarios.\n\n"
                . "O usuario enviou informacoes sobre um imovel.\n"
                . "Informacoes disponiveis:\n{$rawText}\n\n"
                . "Campos que o anuncio DEVE conter obrigatoriamente:\n"
                . "{$fieldsList}\n\n"
                . "REGRAS CRITICAS (seja MUITO permissivo):\n"
                . "- Voce DEVE tentar PREENCHER cada campo com o que encontrar no texto do usuario.\n"
                . "- Se o titulo nao esta explicito, CRIE um titulo chamativo baseado no que entendeu do imovel.\n"
                . "- Se a localizacao nao e detalhada, use o que tem (ex: se diz 'Rio Preto', use 'Rio Preto').\n"
                . "- Se nao tem preco exato mas tem valor parcelado, use o valor disponivel.\n"
                . "- Se falta algo MINOR, INVENTE algo plausivel (ex: se nao diz quantos quartos, assuma 3 quartos).\n"
                . "- So pergunte se FALTAR algo REALMENTE essencial e impossivel deduzir.\n"
                . "- No maximo 2 pergunta, e apenas se for absolutamente necessaria.\n\n"
                . "Responda EXATAMENTE:\n"
                . "Se tudo pode ser preenchido (mesmo que voce tenha que deduzir/inventar): COMPLETO\n"
                . "Se falta algo realmente impossivel de deduzir: FALTA||o que falta (sugestao: valor provavel)";

            $checkResponse = $this->callWithRotation(
                $checkPrompt,
                null,
                ['temperature' => 0.2, 'maxOutputTokens' => 512]
            );

            $checkResult = trim($checkResponse->text());
            
            if (str_starts_with($checkResult, 'COMPLETO')) {
                $ads = $this->generateAds($rawText, $user, $promptsFilled);
                return array_merge(['complete' => true, 'questions' => null], $ads);
            }

            if (str_starts_with($checkResult, 'FALTA')) {
                $questionsPart = substr($checkResult, 6);
                $questions = explode('||', $questionsPart);
                $questions = array_map('trim', $questions);
                $questions = array_filter($questions, fn($q) => !empty($q));

                return [
                    'complete' => false,
                    'questions' => array_values($questions),
                ];
            }

            // Fallback: se a IA respondeu algo diferente, gera mesmo assim
            $ads = $this->generateAds($rawText, $user, $promptsFilled);
            return array_merge(['complete' => true, 'questions' => null], $ads);

        } catch (\Exception $e) {
            Log::error('AI Service error', [
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function generateAd(string $rawText, User $user): array
    {
        $prompts = $this->loadPrompts();
        $variables = [
            'CORRETOR_NOME' => $user->name ?? 'Corretor',
            'CORRETOR_CRECI' => $user->creci ?? 'Não informado',
            'CORRETOR_WHATSAPP' => $user->whatsapp ?? 'Não informado',
            'DADOS_BRUTOS' => $rawText,
        ];

        $promptsFilled = [];
        foreach ($prompts as $key => $template) {
            $promptsFilled[$key] = $this->fillTemplate($template, $variables);
        }

        return $this->generateAds($rawText, $user, $promptsFilled);
    }

    private function generateAds(string $rawText, User $user, array $promptsFilled): array
    {
        $cleanPrompt = function (string $text): string {
            return preg_replace('/\[([^\]]+)\]/', '**$1**', $text);
        };

        $systemMessage = "Voce e um copywriter especializado em anuncios imobiliarios.\n\n"
            . "Voce recebera 3 prompts diferentes. Para cada um, gere o texto solicitado.\n\n"
            . "--- PROMPT 1: PORTAL IMOBILIARIO ---\n{$cleanPrompt($promptsFilled['portais'])}\n\n"
            . "--- PROMPT 2: INSTAGRAM ---\n{$cleanPrompt($promptsFilled['instagram'])}\n\n"
            . "--- PROMPT 3: WHATSAPP ---\n{$cleanPrompt($promptsFilled['whatsapp'])}";

        $userMessage = "Com base nos dados abaixo, gere os 3 anuncios separados pelos marcadores.\n\n"
            . "### PORTAL ###\n"
            . "### INSTAGRAM ###\n"
            . "### WHATSAPP ###\n\n"
            . "Dados do imovel:\n{$rawText}";

        $response = $this->callWithRotation(
            $userMessage,
            Content::parse($systemMessage),
            ['temperature' => 0.7, 'maxOutputTokens' => 4096]
        );

        $fullText = $response->text();

        $portalText = $this->extractSection($fullText, '### PORTAL ###', '### INSTAGRAM ###');
        $instagramText = $this->extractSection($fullText, '### INSTAGRAM ###', '### WHATSAPP ###');
        $whatsappText = $this->extractSection($fullText, '### WHATSAPP ###', null);

        Log::info("Gemini API success");

        return [
            'portal_text' => trim($portalText),
            'instagram_text' => trim($instagramText),
            'whatsapp_text' => trim($whatsappText),
        ];
    }

    private function extractSection(string $text, string $startMarker, ?string $endMarker): string
    {
        $startPos = strpos($text, $startMarker);
        if ($startPos === false) {
            return '';
        }

        $startPos += strlen($startMarker);

        if ($endMarker === null) {
            return substr($text, $startPos);
        }

        $endPos = strpos($text, $endMarker, $startPos);
        if ($endPos === false) {
            return substr($text, $startPos);
        }

        return substr($text, $startPos, $endPos - $startPos);
    }

    private function loadPrompts(): array
    {
        $prompts = [];
        $files = [
            'portais' => 'prompts/02-configuracoes/01_portais_imobiliarios.md',
            'instagram' => 'prompts/02-configuracoes/02_instagram.md',
            'whatsapp' => 'prompts/02-configuracoes/03_whatsapp.md',
        ];

        foreach ($files as $key => $path) {
            if (!file_exists(base_path($path))) {
                throw new \Exception("Prompt file not found: {$path}");
            }
            $prompts[$key] = file_get_contents(base_path($path));
        }

        return $prompts;
    }

    private function fillTemplate(string $template, array $variables): string
    {
        $search = [];
        $replace = [];

        foreach ($variables as $key => $value) {
            $search[] = '{{' . $key . '}}';
            $replace[] = $value;
        }

        return str_replace($search, $replace, $template);
    }
}