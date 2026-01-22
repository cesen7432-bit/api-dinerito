<?php

use Illuminate\Support\Facades\Route;

Route::get('/docs', function () {
    return response()->file(base_path('openapi.yaml'), [
        'Content-Type' => 'application/yaml',
    ]);
});
