<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityPhotoController;


Route::get('/', function () {
    return auth()->check() ? redirect()->route('activities.index') : view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/me/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/me', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show');

    // Photos
    Route::post('/photos', [ActivityPhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{photo}', [ActivityPhotoController::class, 'destroy'])->name('photos.destroy');

    // Friends
    Route::get('/friends', [FriendController::class, 'index'])->name('friends.index');
    Route::post('/friends/request/{user}', [FriendController::class, 'send'])->name('friends.request');
    Route::post('/friends/accept/{friendship}', [FriendController::class, 'accept'])->name('friends.accept');
    Route::delete('/friends/decline/{friendship}', [FriendController::class, 'decline'])->name('friends.decline');
    Route::delete('/friends/{user}', [FriendController::class, 'remove'])->name('friends.remove');

    // Messages (direct)
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');

    // Activities
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
    Route::post('/activities/{activity}/join', [ActivityController::class, 'join'])->name('activities.join');
    Route::post('/activities/{activity}/leave', [ActivityController::class, 'leave'])->name('activities.leave');
    Route::post('/activities/{activity}/comments', [ActivityController::class, 'storeComment'])->name('activities.comments.store');
    Route::post('/activities/{activity}/confirm-completion', [ActivityController::class, 'confirmCompletion'])->name('activities.confirm-completion');

    Route::middleware('activity.admin')->group(function () {
        Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
        Route::patch('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
        Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
        Route::delete('/activities/{activity}/participants/{user}', [ActivityController::class, 'removeParticipant'])->name('activities.participants.remove');
        Route::delete('/activities/{activity}/comments/{comment}', [ActivityController::class, 'destroyComment'])->name('activities.comments.destroy');
    });

    // Groups
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::post('/groups/{group}/join', [GroupController::class, 'join'])->name('groups.join');
    Route::post('/groups/{group}/leave', [GroupController::class, 'leave'])->name('groups.leave');

    Route::middleware('group.member')->group(function () {
        Route::post('/groups/{group}/messages', [GroupController::class, 'postMessage'])->name('groups.messages.store');
    });

    Route::middleware('group.admin')->group(function () {
        Route::get('/groups/{group}/edit', [GroupController::class, 'edit'])->name('groups.edit');
        Route::patch('/groups/{group}', [GroupController::class, 'update'])->name('groups.update');
        Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
        Route::delete('/groups/{group}/members/{user}', [GroupController::class, 'removeMember'])->name('groups.members.remove');
        Route::post('/groups/{group}/members/{user}/promote', [GroupController::class, 'promote'])->name('groups.members.promote');
        Route::post('/groups/{group}/members/{user}/demote', [GroupController::class, 'demote'])->name('groups.members.demote');
        Route::delete('/groups/{group}/messages/{message}', [GroupController::class, 'deleteMessage'])->name('groups.messages.destroy');
    });

 
});
