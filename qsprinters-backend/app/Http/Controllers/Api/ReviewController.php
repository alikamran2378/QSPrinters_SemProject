<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Get approved customer reviews.
     */
    public function index()
    {
        $reviews = Review::query()
            ->where('status', 'approved')
            ->latest()
            ->limit(30)
            ->get([
                'id',
                'customer_name',
                'rating',
                'message',
                'created_at',
            ]);

        return response()->json([
            'reviews' => $reviews,
        ]);
    }

    /**
     * Submit a new customer review.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],
            'message' => [
                'required',
                'string',
                'min:5',
                'max:1200',
            ],
        ]);

        $review = Review::create([
            'customer_name' => trim($data['customer_name']),
            'rating' => $data['rating'],
            'message' => trim($data['message']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your review has been submitted and will appear after approval.',
            'review_id' => $review->id,
        ], 201);
    }
}
