<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landingpage.home')->name('home');
Route::livewire('/post/create', 'pages::post.create');
