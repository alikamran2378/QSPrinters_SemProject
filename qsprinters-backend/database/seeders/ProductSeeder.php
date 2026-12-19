<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Custom Printed Boxes', 'Boxes', 'images/product-placeholder.svg',
                'Sturdy boxes printed with your logo and design, ideal for retail and gifting.',
                'Small, Medium, Large, Custom sizes', 'Kraft board, Duplex board, Corrugated board',
                'Full colour offset, Logo printing, Matte/Gloss lamination', '100 pieces',
                'Free design guidance available. Production time depends on quantity.'],
            ['Cake Bases', 'Cake Bases', 'images/product-placeholder.svg',
                'Strong, food-safe cake bases in popular shapes and sizes for bakeries.',
                '6 inch, 8 inch, 10 inch, 12 inch', 'Food-grade board with foil or paper finish',
                'Plain, Foil finish, Printed pattern', '200 pieces',
                'Suitable for round, square and heart-shaped cakes.'],
            ['Printed Paper Bags', 'Bags', 'images/product-placeholder.svg',
                'Eco-friendly paper bags with sharp, vibrant printing for your brand.',
                'Small, Medium, Large, Extra Large', 'Kraft paper, Art paper',
                'One colour, Full colour, Logo stamping', '250 pieces',
                'Available with twisted paper or flat handles.'],
            ['Custom Packaging Boxes', 'Packaging', 'images/product-placeholder.svg',
                'Packaging boxes made to fit your product perfectly and protect it in transit.',
                'Made to your exact measurements', 'Corrugated board, Rigid board, Duplex board',
                'Full colour, Spot UV, Embossing', '100 pieces',
                'Ideal for e-commerce, food, cosmetics and electronics.'],
            ['Luxury Gift Boxes', 'Boxes', 'images/product-placeholder.svg',
                'Elegant rigid gift boxes with premium finishes for special occasions.',
                'Small, Medium, Large, Custom sizes', 'Rigid board with art paper wrap',
                'Hot foil stamping, Embossing, Soft-touch lamination', '50 pieces',
                'Magnetic closure and ribbon options available.'],
            ['Custom Cake Boards', 'Cake Bases', 'images/product-placeholder.svg',
                'Thick cake boards cut to your size, available with branded printing.',
                '8 inch to 16 inch, Custom shapes', 'Thick MDF-style board, Corrugated board',
                'Plain, Foil wrapped, Logo printed', '100 pieces',
                'Great for tiered and heavy cakes.'],
            ['Branded Shopping Bags', 'Bags', 'images/product-placeholder.svg',
                'Premium shopping bags that carry your brand wherever customers go.',
                'Small, Medium, Large', 'Art card, Kraft paper, Laminated paper',
                'Full colour, Foil logo, Matte/Gloss lamination', '200 pieces',
                'Rope, ribbon or die-cut handle options.'],
            ['Custom Printed Packaging', 'Custom Printing', 'images/product-placeholder.svg',
                'Fully customised printed packaging created from your own artwork.',
                'Custom sizes', 'Paper, Board, Corrugated, Specialty stock',
                'Offset, Digital, Foil, Spot UV', '100 pieces',
                'Send us your design or let our team help you create one.'],
        ];

        foreach ($products as $i => [$name, $category, $image, $description, $sizes, $material, $printing, $moq, $info]) {
            Product::updateOrCreate(
                ['name' => $name],   // safe to run the seeder more than once
                compact('category', 'image', 'description', 'sizes', 'material', 'printing', 'moq', 'info')
                    + ['is_active' => true, 'sort_order' => $i + 1]
            );
        }
    }
}
