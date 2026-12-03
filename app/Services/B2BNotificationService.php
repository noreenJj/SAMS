<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class B2BNotificationService
{
    public function create($companyID, $type, $title, $message = null, $link = null)
    {
        DB::table('b2b_notifications')->insert([
            'id' => (string) Str::uuid(),
            'companyID' => $companyID,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function getNotifications($companyID, $limit = 20, $unreadOnly = false)
    {
        $query = DB::table('b2b_notifications')
            ->where('companyID', $companyID)
            ->orderByDesc('created_at');

        if ($unreadOnly) {
            $query->where('is_read', false);
        }

        return $query->limit($limit)->get();
    }

    public function countUnread($companyID)
    {
        return DB::table('b2b_notifications')
            ->where('companyID', $companyID)
            ->where('is_read', false)
            ->count();
    }

    public function markAsRead($notificationId, $companyID)
    {
        DB::table('b2b_notifications')
            ->where('id', $notificationId)
            ->where('companyID', $companyID)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function markAllAsRead($companyID)
    {
        DB::table('b2b_notifications')
            ->where('companyID', $companyID)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);
    }
}