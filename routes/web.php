<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/notifications', function () {
    $user = User::first();

    return [
        'unread' => $user->unreadNotifications,
        'read'   => $user->readNotifications,
    ];
});

Route::post('/notifications/{id}/read', function ($id) {
    $user = User::first();

    $notification = $user->notifications()->findOrFail($id);
    $notification->markAsRead();

    return ['status' => 'ok'];
});

