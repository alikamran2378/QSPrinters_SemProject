<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomOrderRequest;
use App\Models\CustomOrder;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class CustomOrderController extends Controller
{
    public function store(StoreCustomOrderRequest $request)
    {
        $data = $request->validated();

        $wantsToUpload = ($data['has_design'] ?? 'yes') === 'yes';
        $data['has_design'] = $wantsToUpload;

        unset($data['design_file']);

        if ($wantsToUpload && $request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $ext = strtolower($file->getClientOriginalExtension());

            $data['design_file_name'] = $file->getClientOriginalName();
            $data['design_file_path'] = $file->storeAs(
                'designs',
                Str::uuid() . '.' . $ext,
                'local'
            );
        }

        if (($data['delivery_method'] ?? 'Pickup') !== 'Delivery') {
            $data['delivery_city'] = null;
            $data['delivery_phone'] = null;
            $data['delivery_notes'] = null;
        }

        // Save order in database
        $order = CustomOrder::create($data);

        // Send confirmation email to customer
        try {
            Mail::to($order->email)
                ->send(new OrderConfirmationMail($order));
        } catch (Throwable $e) {
            report($e); //Eror log mein ajayega and order hoajyega
        }

        return response()->json([
            'success' => true,
            'message' => 'Your order request has been received. We will contact you with a quotation soon.',
            'reference' => $order->fresh()->reference,
        ], 201);
    }
}
