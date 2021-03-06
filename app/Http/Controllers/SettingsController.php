<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\AuthLogIn;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SettingsController extends Controller
{
    public function getSettingsView(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        return view('dashboard.settings', ['user' => $user]);
    }


    public function getAuthHistoryView(DashboardRequest $req)
    {
        $authHistory = $this->getAuthHistory($req);
        return view('dashboard.auth-history', ['auth_history' => $authHistory]);
    }


    public function getAuthHistory(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return AuthLogIn::query()->where("user_id", $userId)->orderBy('id', 'DESC')->take(5)->get();
        }
    }


    public function updateSettings(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();

            $phone = $user->phone;
            $email = $user->email;

            $notifications = ($req->has('notifications')) ? true : false;
            $is_2fa = ($req->has('2fa')) ? true : false;
            $payment_confirmation = ($req->has('payment_confirmation')) ? true : false;

            if ($email == null) {
                $notifications = false;
                $is_2fa = false;
                $payment_confirmation = false;
            }

            if ($phone == null) {
                $is_2fa = false;
            }

            User::query()->where('id', $userId)->update(
                ['is_notifications' => $notifications, 'is_2fa' => $is_2fa, 'is_confirm_payment_email' => $payment_confirmation]
            );

            return new Response([], 200);
        }
    }
}
