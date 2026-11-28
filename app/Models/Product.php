<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'image',
        'category_id',
        'brand_id',
        'tax_value',
        'tax_type',
        'description',
        'price',
        'warranty_period',
        'has_warranty',
        'has_imei',
        'threshold_stock',
        'type',
        'code',
        'unit_id',
    ];

    protected function casts(): array
    {
        return [
            'stock_quantity' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Unit, $this>
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return HasMany<SaleItem, $this>
     */
    public function sales(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->product_image
            ? asset('storage/'.$this->product_image)
            : asset('images/no-image.png');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
