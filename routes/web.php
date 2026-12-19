<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Dashboard', [
        'pesan' => 'Laravel + Inertia + Vue 3 sudah terhubung!',
    ]);
});
