<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch (SignatureVerificationException $e) {
            Log::error('Stripe Webhook Signature Error: ' . $e->getMessage());
            return response()->json(['error' => __('messages.invalid_signature')], 400);
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => __('messages.invalid_payload')], 400);
        }
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleCheckoutSessionCompleted($session);
                break;

            default:
                Log::info('Received unknown event type ' . $event->type);
        }
        return api_success();
    }
    protected function handleCheckoutSessionCompleted($session)
    {
        $orderId = $session->metadata->order_id ?? null;

        if (!$orderId) {
            Log::error('Order ID not found in Stripe session metadata');
            return; // سيعود بـ 200 تلقائياً
        }

        // استخدام find بدلاً من findOrFail لتجنب استثناء 404 الذي يجعل Stripe يعيد المحاولة
        $order = Order::find($orderId);

        if (!$order) {
            Log::error("Order #{$orderId} not found during Webhook processing.");
            return; // ننهي العملية بسلام
        }

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'transaction_id' => $session->payment_intent
            ]);
            Log::info("Order #{$order->id} marked as paid via Webhook.");
        }
    }
}
