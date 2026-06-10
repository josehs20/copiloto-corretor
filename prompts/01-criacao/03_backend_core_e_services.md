# 03 - Backend Core e Integrações de IA

## Objetivo
Isolar a regra de negócio e chamadas externas em Services, garantindo a atomicidade das operações no banco de dados.

## Camada de Serviços (`app/Services/`)

### 1. `AudioTranscriptionService`
- Método `transcribe(string $filePath): string`
- Usa a API Whisper da OpenAI (`multipart/form-data`) para converter o áudio em texto. Lança exception em caso de falha.

### 2. `AIService`
- Método principal `generateAd(string $rawText, User $user): array`
- **Carregamento de Prompt:** O serviço deve ler arquivos físicos `.md` armazenados em `resources/prompts/` (ex: `01_portais.md`, `02_instagram.md`). Não coloque os prompts no código PHP.
- Injeta as variáveis dinâmicas (CRECI, WhatsApp do usuário) no prompt base.
- Faz as chamadas à API de *Chat Completions* da OpenAI. Retorna um array associativo com as três versões geradas.

## Camada de Controle (`app/Http/Controllers/AdGeneratorController.php`)
- Recebe o input (áudio ou texto) da requisição.
- **CRÍTICO: Controle Transacional e de Créditos.**
- Utilize a seguinte estrutura base:

```php
DB::beginTransaction();
try {
    // 1. Decrementa o crédito do usuário
    $user->decrement('credits');

    // 2. Chama a transcrição (se for áudio)
    // 3. Chama o AIService para gerar os textos
    // 4. Salva o registro na tabela 'properties'

    DB::commit();
    return response()->json(['success' => true, 'data' => $property]);
} catch (\Exception $e) {
    DB::rollBack();
    // Registrar erro no Log
    return response()->json(['success' => false, 'message' => 'Erro na geração'], 500);
}