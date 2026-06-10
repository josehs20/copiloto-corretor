# 06 - Segurança, Rate Limiting e Limpeza

## Objetivo
Garantir que a aplicação não trave o servidor com arquivos pesados e proteger a chave da API da OpenAI contra requisições massivas.

## 1. Rate Limiting (Proteção de Caixa)
- No `AppServiceProvider` (ou no novo roteamento do Laravel 11), configure um limitador para a rota de IA:
  ```php
  RateLimiter::for('ai-generation', function (Request $request) {
      return Limit::perMinute(3)->by($request->user()?->id ?: $request->ip());
  });