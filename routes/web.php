<?php

namespace App\Livewire;

use Illuminate\Http\Request;
use Filament\Http\Livewire\Forms\Components\TinyEditorComponent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;


//route home
Route::get('/', Web\Home\Index::class)->name('home');

//route berita index
Route::get('/beritas', Web\Beritas\Index::class)->name('web.berita.index');

// route category show
Route::get('/category/{slug}', Web\Category\Show::class)->name('web.category.show');

// route berita show
Route::get('/beritas/{slug}', Web\Beritas\Show::class)->name('web.beritas.show');


Route::get('/navigation/{slug}', Web\Navigation\Show::class)->name('web.navigation.show');

Route::get('/settings', Web\Setting\Index::class)->name('web.settings.index');
