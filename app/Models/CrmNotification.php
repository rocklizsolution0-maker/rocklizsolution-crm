<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrmNotification extends Model
{
    protected $fillable = [
        'user_id',
        'sender_id',
        'title',
        'message',
        'url',
        'type',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public static function sendToUser($userId, $title, $message, $url = null, $type = 'info', $senderId = null)
    {
        if (!$userId)
            return;

        self::create([
            'user_id' => $userId,
            'sender_id' => $senderId ?? auth()->id(),
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'type' => $type,
            'is_read' => false,
        ]);
    }

    public static function sendToAdmins($title, $message, $url = null, $type = 'info', $senderId = null)
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            self::sendToUser($admin->id, $title, $message, $url, $type, $senderId);
        }
    }
}