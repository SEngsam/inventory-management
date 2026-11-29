<?php

use App\Models\StockMovement;

it('cannot be updated', function () {
    $movement = StockMovement::factory()->create();

    $movement->update(['quantity' => $movement->quantity + 1]);
})->throws(LogicException::class, 'immutable');

it('cannot be deleted', function () {
    StockMovement::factory()->create()->delete();
})->throws(LogicException::class, 'immutable');
