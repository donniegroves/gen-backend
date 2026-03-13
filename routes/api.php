<?php

use App\Models\Item;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json([
        'greeting' => 'Hello, World!',
        'items' => Item::all(),
    ]);
});
