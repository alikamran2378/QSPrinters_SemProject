<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Display all customer reviews.
     */
    public function index()
    {
        $reviews = Review::query()
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Approve or reject a customer review.
     */
    public function update(Request $request, Review $review)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        $review->update([
            'status' => $data['status'],
        ]);

        $message = $data['status'] === 'approved'
            ? 'Customer review approved successfully.'
            : 'Customer review rejected successfully.';

        return redirect()
            ->back()
            ->with('success', $message);
    }

    /**
     * Delete a customer review.
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->back()
            ->with('success', 'Customer review deleted successfully.');
    }
}
