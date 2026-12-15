<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomOrderRequest;
use App\Models\CustomOrder;
use Illuminate\Support\Str;

class CustomOrderController extends Controller
{
    // POST /api/custom-orders   (multipart/form-data from custom-order.js)
    public function store(StoreCustomOrderRequest $request)
    {
        $data = $request->validated();

        $wantsToUpload = ($data['has_design'] ?? 'yes') === 'yes';
        $data['has_design'] = $wantsToUpload;

        // Save the design file on the PRIVATE disk (storage/app/...), not in public/.
        // Only the admin panel can download it.
        unset($data['design_file']);
        if ($wantsToUpload && $request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $ext  = strtolower($file->getClientOriginalExtension());
            $data['design_file_name'] = $file->getClientOriginalName();
            $data['design_file_path'] = $file->storeAs('designs', Str::uuid() . '.' . $ext, 'local');
        }

        // Pickup orders don't need delivery details
        if (($data['delivery_method'] ?? 'Pickup') !== 'Delivery') {
            $data['delivery_city'] = $data['delivery_phone'] = $data['delivery_notes'] = null;
        }

        $order = CustomOrder::create($data);

        return response()->json([
            'success'   => true,
            'message'   => 'Your order request has been received. We will contact you with a quotation soon.',
            'reference' => $order->fresh()->reference,
        ], 201);
    }
}
