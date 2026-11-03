<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Route::post('/upload-image', function (Request $request) {
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = $file->store('uploads', 'public'); // Simpan di storage Laravel

        return response()->json([
            'location' => "/storage/" . basename($path), // Gunakan path relatif
        ]);
    }

    return response()->json(['error' => 'No file uploaded'], 400);
})->name('upload.image'); // Pastikan ada name() untuk route