<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class EsewaController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function pay($order_id)
{
    $order = Order::findOrFail($order_id);

    // Create payment record
    $payment = Payment::create([
        'transaction_uuid' => Str::uuid(),
        'amount' => $order->total,
        'status' => 'pending',
        'order_id' => $order->id
    ]);

    $data = [
        'amount' => $order->total,
        'tax_amount' => 0,
        'total_amount' => $order->total,
        'transaction_uuid' => $payment->transaction_uuid,
        'product_code' => env('ESEWA_MERCHANT_ID'),
        'product_service_charge' => 0,
        'product_delivery_charge' => 0,
        'success_url' => route('esewa.success'),
        'failure_url' => route('esewa.failure'),
        'signed_field_names' => 'total_amount,transaction_uuid,product_code',
    ];

    $data['signature'] = base64_encode(hash_hmac(
        'sha256',
        "total_amount={$data['total_amount']},transaction_uuid={$data['transaction_uuid']},product_code={$data['product_code']}",
        env('ESEWA_SECRET_KEY'),
        true
    ));

    return view('esewa-redirect', compact('data'));
}

    public function success(Request $request)
{
    if (!$request->has('data')) {
        return "Invalid Response";
    }

    // 1️⃣ Decode Base64
    $decoded = base64_decode($request->data);

    // 2️⃣ Convert JSON to array
    $response = json_decode($decoded, true);

    if (!$response) {
        return "Invalid Payment Data";
    }

    $uuid = $response['transaction_uuid'];
    $total_amount = $response['total_amount'];
    $status = $response['status'];

    // 3️⃣ Verify via eSewa server
    $verify = Http::get(env('ESEWA_VERIFY_URL'), [
        'product_code' => env('ESEWA_MERCHANT_ID'),
        'total_amount' => $total_amount,
        'transaction_uuid' => $uuid,
    ]);

    if ($verify->successful()) {

        $verifyData = $verify->json();

        if (isset($verifyData['status']) && $verifyData['status'] === 'COMPLETE') {

            $payment = Payment::where('transaction_uuid', $uuid)->first();

if (!$payment) {
    return "Payment record not found.";
}

// Avoid double update
if ($payment->status === 'completed') {
    return "Payment already processed.";
}

$payment->update([
    'status' => 'completed',
    'ref_id' => $response['transaction_code']
]);

$order = $payment->order;

if (!$order) {
    return "Order not linked to payment.";
}

$order->update([
    'payment_status' => 'paid',
    'status' => 'confirmed'
]);

session()->forget('cart');

return redirect()
    ->route('user.orders.show', $order)
    ->with('success', 'Payment successful!');
        }
    }

    return "Verification Failed!";
}

    public function failure()
    {
        return "Payment Failed!";
    }
}