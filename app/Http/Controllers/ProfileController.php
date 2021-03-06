<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\TransactionsType;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class ProfileController extends Controller
{
    public function getProfileView(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        $time = strtotime(date('Y-m-01 00:00:00'));
        $monthlyTransactions = TransactionsController::getTransactions($req, [TransactionsType::SEND], null, $time);
        $infoReviewedStatus = IdentificationController::getInfoReviewedStatus($req);
        $currency = InitialController::getCurrency();

        return view('dashboard.profile', [
            'user' => $user,
            'transactions' => $monthlyTransactions,
            'info_reviewed_status' => $infoReviewedStatus,
            'currency' => $currency
        ]);
    }


    public function updatePhone(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $req->validate([
                'prefix' => 'required|string',
                'phone' => 'required|string'
            ]);

            $phone = ($req->input('prefix')) . ($req->input('phone'));
            $confirmCode = $req->input('confirm_code');

            //check already phone exists
            $existsPhone = User::query()->where('phone', $phone)->exists();
            if ($existsPhone)
                return new Response(['result' => 'phone_has_used'], 400);

            $oldPhone = User::query()->where('id', $userId)->first()->phone;
            if ($oldPhone != null)
                return new Response(['result' => 'not_access'], 400);

            if ($confirmCode == null) {
                //send sms
                $genCode = rand(100000, 999999);

                User::query()->where('id', $userId)->update(['confirm_code' => $genCode]);

                AuthController::sendSms($phone, $genCode);

                return new Response(['result' => 'code_sent'], 201);
            } else {
                //check phone code
                $exists = User::query()->where('id', $userId)->where('confirm_code', $confirmCode)->exists();

                if ($exists) {
                    //save new phone
                    User::query()->where('id', $userId)->update(['phone' => $phone]);

                    return new Response([], 200);
                } else
                    return new Response(['result' => 'error_code'], 400);
            }
        }
    }


    public function updateEmail(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $req->validate([
                'email' => 'required|email'
            ]);

            $email = $req->input('email');
            $confirmCode = $req->input('confirm_code');

            //check already email exists
            $existsEmail = User::query()->where('email', $email)->exists();
            if ($existsEmail)
                return new Response(['result' => 'email_has_used'], 400);

            $user = User::query()->where('id', $userId)->first();
            if ($user->email != null)
                return new Response(['result' => 'not_access'], 400);

            if ($confirmCode == null) {
                //send email
                $genCode = rand(100000, 999999);
                User::query()->where('id', $userId)->update(['confirm_code' => $genCode]);

                AuthController::sendEmailMessage($email, "Confirm Code • " . $genCode, "Enter this code in the field to confirm any action. Do not share it with third parties or Walletex employees!");

                return new Response(['result' => 'code_sent'], 201);
            } else {
                //check email code
                $exists = User::query()->where('id', $userId)->where('confirm_code', $confirmCode)->exists();

                if ($exists) {
                    //save new email
                    User::query()->where('id', $userId)->update(['email' => $email]);

                    return new Response([], 200);
                } else {
                    //bad code
                    return new Response(['result' => 'error_code'], 400);
                }
            }
        }
    }


    public function updateNames(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $req->validate([
                'first_name' => 'string',
                'last_name' => 'string'
            ]);

            $firstName = $req->input('first_name');
            $lastName = $req->input('last_name');

            User::query()->where('id', $userId)->update(['first_name' => $firstName, 'last_name' => $lastName]);

            return new Response([], 200);
        }
    }


    public function googleAuth()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        $user = null;

        try {
            $user = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('wallet#profile');
        }

        if ($user != null) {
            User::query()->where('id', Auth::id())->update(['google' => $user->getEmail()]);
        }

        return redirect('wallet#profile');
    }


    public function facebookAuth()
    {
        return Socialite::driver('facebook')->redirect();
    }


    public function handleFacebookCallback()
    {
        $user = null;

        try {
            $user = Socialite::driver('facebook')->user();
        } catch (\Exception $e) {
            return redirect('wallet#profile');
        }

        if ($user != null) {
            User::query()->where('id', Auth::id())->update(['facebook' => $user->getName()]);
        }

        return redirect('wallet#profile');
    }


    public function updateTelegram(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $req->validate([
                'telegram' => 'required|string'
            ]);

            $oldTelegram = User::query()->where('id', $userId)->first()->telegram;

            if ($oldTelegram != null) {
                return new Response(['result' => 'not_access'], 400);
            } else {
                User::query()->where('id', $userId)->update(['telegram' => $req->input('telegram')]);

                return new Response([], 200);
            }
        }
    }
}
