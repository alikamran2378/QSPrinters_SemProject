<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'image')) {
            return;
        }

        $images = [
            'Custom Printed Boxes' => 'images/custom-printedboxes.jpeg',
            'Cake Bases' => 'images/cake-bases.jpeg',
            'Printed Paper Bags' => 'images/printed-paper-bags.jpeg',
            'Custom Packaging Boxes' => 'images/custom-printedboxes.jpeg',
            'Luxury Gift Boxes' => 'images/luxury-giftboxes.jpeg',
            'Custom Cake Boards' => 'images/cake-bases.jpeg',
            'Branded Shopping Bags' => 'images/branded-shopping-bags.jpeg',
            'Custom Printed Packaging' => 'images/custom-printedboxes.jpeg',
        ];

        foreach ($images as $name => $path) {
            DB::table('products')->where('name', $name)
                ->where(function ($query) {
                    $query->whereNull('image')
                        ->orWhere('image', '')
                        ->orWhere('image', 'like', '%product-placeholder.svg');
                })
                ->update(['image' => $path]);
        }
    }

    public function down(): void
    {
        // Intentionally no rollback: original per-product image values may have
        // been customized before this safe placeholder-only backfill.
    }
};
