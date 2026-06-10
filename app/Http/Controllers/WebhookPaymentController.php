<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookPaymentController extends Controller
{
    public function handle(Request $request)
    {
        // Validate webhook signature (exemplo com Stripe)
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        if ($endpointSecret) {
            try {
                $event = \Stripe\Webhook::constructEvent(
                    $payload, $sigHeader, $endpointSecret
                );
            } catch (\UnexpectedValueException $e) {
                Log::error('Invalid webhook payload', ['message' => $e->getMessage()]);
                return response('Invalid payload', 400);
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                Log::error('Invalid webhook signature', ['message' => $e->getMessage()]);
                return response('Invalid signature', 400);
            }
        } else {
            // Fallback: For Asaas/MercadoPago, just decode JSON and verify a secret token
            $secret = $request->header('X-Secret-Key');
            $expectedSecret = config('services.payment_webhook_secret');

            if ($expectedSecret && $secret !== $expectedSecret) {
                Log::warning('Webhook secret mismatch');
                return response('Unauthorized', 401);
            }

            $event = $request->all();
        }

        // Process the event
        $eventType = $event['type'] ?? $event['event'] ?? '';

        if (str_contains($eventType, 'payment') || str_contains($eventType, 'charge')) {
            $status = $event['data']['object']['status'] ?? $event['payment']['status'] ?? '';

            if ($status === 'paid' || $status === 'confirmed' || $status === 'completed') {
                // Find user and add credits
                $email = $event['data']['object']['customer_email']
                    ?? $event['payment']['customer']['email']
                    ?? $request->input('customer.email');

                $userId = $event['data']['object']['customer']
                    ?? $event['payment']['customer']['id']
                    ?? $request->input('customer.id');

                $user = null;

                if ($email) {
                    $user = User::where('email', $email)->first();
                } elseif (is_numeric($userId)) {
                    $user = User::find($userId);
                }

                if ($user) {
                    $creditsToAdd = $request->input('credits', 10);
                    $user->increment('credits', $creditsToAdd);

                    Log::info('Credits added to user', [
                        'user_id' => $user->id,
                        'credits_added' => $creditsToAdd,
                        'total_credits' => $user->credits,
                    ]);
                } else {
                    Log::warning('User not found for webhook payment', [
                        'email' => $email,
                        'user_id' => $userId,
                    ]);
                }
            }
        }

        return response('OK', 200);
    }
}