<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function track(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'min:5', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Find order using reference and email.
        $order = CustomOrder::query()
            ->where('reference', trim($data['reference']))
            ->whereRaw(
                'LOWER(email) = ?',
                [strtolower(trim($data['email']))]
            )
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found. Please check your Order ID and email address.',
            ], 404);
        }

        // Existing QS Printers order status workflow.
        $progress = [
            'new' => 'New',
            'reviewing' => 'Reviewing',
            'quoted' => 'Quoted',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
        ];

        $keys = array_keys($progress);

        //Array_Search value ki index return karta
        $currentIndex = array_search($order->status, $keys,true);

        // Next step based on current order status.
        $nextSteps = [
            'new' => 'Your order will be reviewed by the QS Printers team.',
            'reviewing' => 'The team is reviewing your requirements and preparing the quotation.',
            'quoted' => 'Please contact the team to confirm the quotation and proceed.',
            'confirmed' => 'Your order is confirmed and is being processed.',
        ];

        return response()->json([
            'order' => [
                'reference' => $order->reference,
                'order_date' => $order->created_at?->format('d M Y'),
                'status' => $order->statusLabel(),
                'status_key' => $order->status,
                'category' => $order->category,

                'expected_next_step' => $nextSteps[$order->status] ?? null,

                'progress_steps' => array_values($progress),

                'current_step' => $currentIndex === false
                    ? null
                    : $currentIndex,

                'cancelled' => $order->status === 'cancelled',
            ],
        ]);
    }
}
