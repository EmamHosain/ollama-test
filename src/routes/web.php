<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChatController::class, 'home'])->name('home');
Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::post('/chat', [ChatController::class, 'chat'])->name('chat.chat');
Route::get('/documents',[DocumentController::class,'index']);

Route::get('/test-api', function(){
    return response()->json(['message' => 'API is working']);
});