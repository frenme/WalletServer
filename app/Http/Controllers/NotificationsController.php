<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Response;

class NotificationsController extends Controller
{

    public static function createNotification($userId, $mainTitle, $title, $content, $isReceived)
    {
        $notification = new Notification();
        $notification->user_id = $userId;
        $notification->main_title = $mainTitle;
        $notification->title = $title;
        $notification->content = $content;
        $notification->time = time();
        $notification->is_received = $isReceived;
        $notification->save();

        try {
            $user = User::query()->where("id", $userId)->first();
            if ($user->is_notifications) {
                AuthController::sendEmailMessage($user->email, $title, $content);
            }

            //todo FIREBASE
        } catch (\Exception $ex) {
        }
    }


    public static function getNotifications(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response('', 401);
        } else {

            $notifications = Notification::query()
                ->where('user_id', $userId)
                ->where('is_read', false)
                ->orderBy('time', 'DESC')
                ->take(4)
                ->get();

            try {
                $notificationId = $notifications[$notifications->count() - 1]->id;

                if ($notificationId != null)
                    Notification::query()
                        ->where('user_id', $userId)
                        ->where('id', '<', $notificationId)
                        ->update(['is_read' => true]);

            } catch (\Exception $ex) {

            }

            return $notifications;
        }
    }


    public function updateNotification(DashboardRequest $req, $notification_id)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response('', 401);
        } else {
            $exists = Notification::query()->where('id', $notification_id)->where('user_id', $userId)->exists();
            if ($exists) {
                Notification::query()->where('id', $notification_id)->update(['is_read' => true]);

                return new Response(['result' => 'ok'], 200);
            } else {
                return new Response(['result' => 'not found notification'], 404);
            }
        }
    }
}
