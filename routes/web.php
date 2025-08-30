<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LastNameSenderController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/send-last-name', [LastNameSenderController::class, 'send'])->name('send.last.name');