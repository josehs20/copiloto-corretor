# 05 - Monetização, Créditos e Webhooks

## Objetivo
Impedir abusos da plataforma e configurar a estrutura para recebimento de pagamentos via PIX ou Cartão para recarga de créditos.

## Middleware de Bloqueio (`app/Http/Middleware/CheckCredits.php`)
- Crie um middleware que intercepte as requisições para a rota de geração de anúncios.
- Lógica: `if (auth()->user()->credits <= 0)` -> Retorna HTTP 402 (Payment Required) para requisições AJAX, ou redireciona para a tela de planos.
- Registre no `bootstrap/app.php` (Laravel 11) ou `Kernel.php` (Laravel 10).

## Webhook de Pagamento (`app/Http/Controllers/WebhookPaymentController.php`)
- Rota: `POST /api/webhooks/payments`. Esta rota deve estar FORA do middleware `VerifyCsrfToken`.
- O método deve receber o payload do gateway (ex: Asaas, Stripe ou Mercado Pago).
- Deve validar a assinatura do webhook (secret key).
- Em caso de status "Pago", encontra o usuário pelo ID ou E-mail e adiciona os créditos: `$user->increment('credits', $pacoteComprado)`.
- Responde rapidamente com HTTP 200.