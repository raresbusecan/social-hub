<?php

namespace App\Providers;
use Livewire\Volt\Volt;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Friendship;
use App\Models\Message;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $pendingRequests = 0;
            $unreadMessages = 0;
            if ($user) {
                $pendingRequests = Friendship::where('friend_id', $user->id)->where('status', 'pending')->count();
                $unreadMessages = Message::where('receiver_id', $user->id)->whereNull('read_at')->count();
            }
            $view->with(compact('pendingRequests', 'unreadMessages'));
        });

    }
}
