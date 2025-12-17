<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('home')->with('error', 'Session ID is missing.');
        }

        try {
            $session = Session::retrieve($sessionId);
            $orderId = $session->metadata->order_id ?? null;

            if (!$orderId) {
                throw new \Exception('cannot find order id');
            }

            $order = Order::findOrFail($orderId);

            if ($session->payment_status === 'paid') {
                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'status'         => 'processing',
                        'transaction_id' => $session->payment_intent,
                        'session_id'     => $sessionId
                    ]);
                }
                return view('checkout.success', [
                    'catName' => 'app',
                    'title' => 'Order Success',
                    "breadcrumbs" => ["Shop", "Checkout"],
                    'order' => $order->id,
                    'scrollspy' => 0,
                    'simplePage' => 0
                ]);
            }
            return redirect()->route('home')->with('warning', 'error in payment');
        } catch (\Exception $e) {
            Log::error('Stripe Payment Error: ' . $e->getMessage());
            return redirect()->route('checkout.cancel')->with('error', 'error in payment process');
        }
    }
    public function cancel()
    {
        return view('checkout.cancel')->with('error', 'Payment canceled.');
    }
}
