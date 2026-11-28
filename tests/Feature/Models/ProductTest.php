<?php

use App\Models\Product;

it('builds the image URL from the stored image path', function () {
    $product = Product::factory()->make(['image' => 'product_images/widget.png']);

    expect($product->image_url)->toBe(asset('storage/product_images/widget.png'));
});

it('falls back to a placeholder when there is no image', function () {
    expect(Product::factory()->make(['image' => null])->image_url)->toBe(asset('images/no-image.png'));
});
