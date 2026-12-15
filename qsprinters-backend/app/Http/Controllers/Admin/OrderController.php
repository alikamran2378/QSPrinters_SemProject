<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = CustomOrder::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('full_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('reference', 'like', $term)
                    ->orWhere('product_name', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = CustomOrder::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(CustomOrder $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, CustomOrder $order)
    {
        $data = $request->validate([
            'status'       => ['required', Rule::in(array_keys(CustomOrder::STATUSES))],
            'quoted_price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'admin_notes'  => ['nullable', 'string', 'max:2000'],
        ]);

        // status / quoted_price / admin_notes are not mass-assignable, so set them explicitly
        $order->status       = $data['status'];
        $order->quoted_price = $data['quoted_price'] ?? null;
        $order->admin_notes  = $data['admin_notes'] ?? null;
        $order->save();

        return back()->with('success', 'Order updated.');
    }

    public function downloadDesign(CustomOrder $order)
    {
        abort_unless($order->design_file_path && Storage::disk('local')->exists($order->design_file_path), 404);

        return Storage::disk('local')->download($order->design_file_path, $order->design_file_name);
    }
}
