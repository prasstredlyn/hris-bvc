<?php
namespace App\Services;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function createForRole(string $role, string $title, string $message = '', string $url = '')
    {
        $users = User::role($role)->get();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]);
        }
    }

    public static function createForUser(User $user, string $title, string $message = '', string $url = '')
    {
        Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'url' => $url,
        ]);
    }
}