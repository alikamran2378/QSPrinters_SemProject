<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Product;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        // Total orders
        $totalOrders = CustomOrder::count();

        // New and reviewing orders
        $newOrders = CustomOrder::whereIn(
            'status',
            ['new', 'reviewing']
        )->count();

        // Completed orders
        $completedOrders = CustomOrder::where(
            'status',
            'completed'
        )->count();

        // Active products
        $activeProducts = Product::where(
            'is_active',
            true
        )->count();

        // Pending customer reviews
        $pendingReviews = Review::where(
            'status',
            'pending'
        )->count();

        // Total quoted amount
        $quotedTotal = CustomOrder::whereIn(
            'status',
            ['confirmed', 'completed']
        )->sum('quoted_price');

        // Orders of last six months
        $months = collect(range(5, 0))->map(function ($back) {

            $date = now()->startOfMonth()->subMonths($back);

            return [
                'label' => $date->format('M'),

                'count' => CustomOrder::whereBetween(
                    'created_at',
                    [
                        $date->copy()->startOfMonth(),
                        $date->copy()->endOfMonth()
                    ]
                )->count(),
            ];
        });

        $maxMonthly = max(
            1,
            (int) $months->max('count')
        );

        // Order status counts
        $statusCounts = collect(
            CustomOrder::STATUSES
        )->mapWithKeys(function ($label, $key) {

            return [
                $key => CustomOrder::where(
                    'status',
                    $key
                )->count()
            ];

        });

        // Latest seven orders
        $recentOrders = CustomOrder::latest()
            ->limit(7)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'newOrders',
            'completedOrders',
            'activeProducts',
            'pendingReviews',
            'quotedTotal',
            'months',
            'maxMonthly',
            'statusCounts',
            'recentOrders'
        ));
    }
}
