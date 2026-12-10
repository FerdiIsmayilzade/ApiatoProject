<?php

use App\Containers\AppSection\Chat\UI\WEB\Controllers\ChatController;
use App\Containers\AppSection\Chat\UI\WEB\Controllers\ChatPageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(static function (): void {
    Route::get('/chat', ChatPageController::class)->name('chat.index');
    Route::get('/chat/users', [ChatController::class, 'users'])->name('chat.users');
    Route::get('/chat/conversations', [ChatController::class, 'conversations'])->name('chat.conversations');
    Route::post('/chat/conversations', [ChatController::class, 'start'])->name('chat.conversations.start');
    Route::get('/chat/conversations/{conversation}/messages', [ChatController::class, 'messages'])
        ->whereNumber('conversation')
        ->name('chat.messages');
    Route::post('/chat/conversations/{conversation}/messages', [ChatController::class, 'send'])
        ->whereNumber('conversation')
        ->middleware('throttle:60,1')
        ->name('chat.messages.store');
    Route::patch('/chat/conversations/{conversation}/messages/{message}', [ChatController::class, 'update'])
        ->whereNumber('conversation')
        ->whereNumber('message')
        ->middleware('throttle:60,1')
        ->name('chat.messages.update');
    Route::delete('/chat/conversations/{conversation}/messages/{message}', [ChatController::class, 'destroy'])
        ->whereNumber('conversation')
        ->whereNumber('message')
        ->middleware('throttle:60,1')
        ->name('chat.messages.destroy');
});
