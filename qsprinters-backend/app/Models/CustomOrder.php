<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    public const STATUSES = [
        'new'       => 'New',
        'reviewing' => 'Reviewing',
        'quoted'    => 'Quoted',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    // Only fields a customer may set.
    // Status, price and admin notes are excluded intentionally.
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'company',
        'city',
        'address',
        'category',
        'product_name',
        'quantity',
        'required_date',
        'length',
        'width',
        'height',
        'unit',
        'material',
        'thickness',
        'printing',
        'sides',
        'finishing',
        'has_design',
        'design_file_path',
        'design_file_name',
        'notes',
        'delivery_method',
        'delivery_city',
        'delivery_phone',
        'delivery_notes',
    ];

    protected $casts = [
        'required_date' => 'date',
        'finishing'     => 'array',
        'has_design'    => 'boolean',
        'quoted_price'  => 'decimal:2',
    ];

    protected static function booted(): void
    {
        // Generate reference after the order is created.
        static::created(function (CustomOrder $order) {
            $order->reference = 'QS-' . now()->format('Y') . '-'
                . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);

            $order->saveQuietly();
        });
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]
            ?? ucfirst($this->status);
    }
}
