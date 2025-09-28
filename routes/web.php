<?php

use App\Livewire\Home;
use App\Livewire\Test;
use Illuminate\Support\Facades\Route;


Route::get('/', Home::class)->name('home');