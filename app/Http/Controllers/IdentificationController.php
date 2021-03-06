<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\WalletStatusType;
use App\Models\Identification;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

/**
 * Type of statuses
 * 1 - ANONYMOUS
 * 2 - REVIEWED
 * 3 - IDENTIFIED
 */
class IdentificationController extends Controller
{
    public function getIdentificationView(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        $check = self::checkRequestStatus($req);

        return view('dashboard.identification', ['user' => $user, 'check' => $check]);
    }


    public function passReviewedStatus(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $check = self::checkRequestStatus($req);
            if ($check) {
                return new Response([], 400);
            }

            $user = User::query()->where('id', $userId)->firstOrFail();
            $newStatus = WalletStatusType::REVIEWED;

            if ($user->wallet_status != WalletStatusType::ANONYMOUS) {
                return new Response([], 400);
            }

            if ($user->phone == null || $user->email == null) {
                return new Response([], 400);
            }

            $req->validate([
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'birth_date' => 'required|string',
                'state' => 'required|string',
                'city' => 'required|string',
                'passport_number' => 'required|string',
                'date_issue_passport' => 'required|string'
            ]);

            $identification = new Identification();
            $identification->user_id = $userId;
            $identification->old_status = $user->wallet_status;
            $identification->new_status = $newStatus;
            $identification->first_name = $req->input('first_name');
            $identification->last_name = $req->input('last_name');
            $identification->birth_date = $req->input('birth_date');
            $identification->state = $req->input('state');
            $identification->city = $req->input('city');
            $identification->passport_number = $req->input('passport_number');
            $identification->passport_issue_date = $req->input('date_issue_passport');
            $identification->save();

            return new Response([], 200);
        }
    }


    public function passIdentifiedStatus(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $check = self::checkRequestStatus($req);
            if ($check) {
                return new Response([], 400);
            }

            $path = "images-security-docs-identifications";

            $user = User::query()->where('id', $userId)->firstOrFail();
            $newStatus = WalletStatusType::IDENTIFIED;
            if ($user->wallet_status != WalletStatusType::REVIEWED) {
                return new Response([], 400);
            }

            if ($user->phone == null || $user->email == null) {
                return new Response([], 400);
            }

            $req->validate([
                'first_passport_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'second_passport_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'selfie_with_dashboard_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $photoName1 = hash('sha256',
                    (time() . $userId . $req->first_passport_photo->getClientOriginalName())) . '.' . $req->first_passport_photo->extension();
            $photoName2 = hash('sha256',
                    (time() . $userId . $req->second_passport_photo->getClientOriginalName())) . '.' . $req->second_passport_photo->extension();
            $photoName3 = hash('sha256',
                    (time() . $userId . $req->selfie_with_dashboard_photo->getClientOriginalName())) . '.' . $req->selfie_with_dashboard_photo->extension();

            $req->first_passport_photo->move(public_path($path), $photoName1);
            $req->second_passport_photo->move(public_path($path), $photoName2);
            $req->selfie_with_dashboard_photo->move(public_path($path), $photoName3);

            $photoUrl1 = asset('/' . $path . '/' . $photoName1);
            $photoUrl2 = asset('/' . $path . '/' . $photoName2);
            $photoUrl3 = asset('/' . $path . '/' . $photoName3);

            $identification = new Identification();
            $identification->user_id = $userId;
            $identification->old_status = $user->wallet_status;
            $identification->new_status = $newStatus;
            $identification->first_passport_photo = $photoUrl1;
            $identification->second_passport_photo = $photoUrl2;
            $identification->selfie_with_dashboard_photo = $photoUrl3;
            $identification->save();

            return new Response([], 200);
        }
    }


    public function checkRequestStatus(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Identification::query()
                ->where('user_id', $userId)
                ->where('is_approve', null)
                ->exists();
        }
    }


    public function checkIdentificationRequest(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Identification::query()->where('user_id', $userId)->exists();
        }
    }


    public static function getInfoReviewedStatus(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Identification::query()
                ->where('user_id', $userId)
                ->where('is_approve', true)
                ->where('new_status', WalletStatusType::REVIEWED)
                ->first();
        }
    }
}
