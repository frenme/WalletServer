<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Models\AuthLogIn;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Callback;
use App\Http\Utils\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function getLoginView()
    {
        if (Auth::check()) {
            return redirect("/wallet");
        } else {
            return view('login');
        }
    }


    public static function sendSms($phone, $content)
    {
        $account_sid = 'AC29661ddfe482bfb3cd7452268e50127d';
        $auth_token = '44e59fdf12748656c0704f360029ab11';
        $twilio_number = "+16172061813";

        $client = new \Twilio\Rest\Client($account_sid, $auth_token);
        $client->messages->create(
            "+" . $phone,
            array(
                'from' => $twilio_number,
                'body' => $content
            )
        );
    }


    public static function sendEmailMessage($email, $title, $content, $phone = null, $template = null)
    {
        $data = [
            'title' => $title,
            'content' => $content,
            'phone' => $phone,
            'email' => $email
        ];

        if ($template == null) {
            $template = "mails.main";
        }

        //send email
        Mail::send(['html' => $template], ['data' => $data], function ($message) use ($email, $title) {
            $message->to($email)->subject("Walletex • " . $title);
            $message->from('support@vikzelikov.pro', 'Walletex');
        });
    }


    public function getCode(AuthRequest $req)
    {
        $req->validate([
            'prefix' => 'string',
            'phone' => 'string',
            'email' => 'email'
        ]);

        //get code from sms ru for login/sign up
        $phone = ($req->input('prefix')) . ($req->input('phone'));
        $email = $req->input('email');
        $code = rand(100000, 999999);

        //event referral
        $refer1_id = null;
        $refer2_id = null;
        $refer3_id = null;
        try {
            $refer1_id = Session::get('refer1_id');
            $refer2_id = User::query()->where('id', $refer1_id)->firstOrFail()->refer1_id;
            $refer3_id = ($refer2_id != null) ? User::query()->where('id', $refer2_id)->firstOrFail()->refer1_id : null;
        } catch (\Exception $e) {
        }

        try {
            if ($phone != null) {
                self::sendSms($phone, "Confirm Code: " . $code);

                $exists = User::query()->where('phone', $phone)->exists();

                if ($exists) {
                    User::query()->where('phone', $phone)->update(['confirm_code' => $code]);
                } else {
                    $user = new User();
                    $user->phone = $phone;
                    $user->confirm_code = $code;
                    $user->refer1_id = $refer1_id;
                    $user->refer2_id = $refer2_id;
                    $user->refer3_id = $refer3_id;
                    $user->save();
                }
            } else {
                self::sendEmailMessage($email, "Confirm Code • " . $code, "Enter this code in the field to confirm any action. Do not share it with third parties or Walletex employees!");

                $exists = User::query()->where('email', $email)->exists();

                if ($exists) {
                    User::query()->where('email', $email)->update(['confirm_code' => $code]);
                } else {
                    $user = new User();
                    $user->email = $email;
                    $user->confirm_code = $code;
                    $user->refer1_id = $refer1_id;
                    $user->refer2_id = $refer2_id;
                    $user->refer3_id = $refer3_id;
                    $user->save();
                }
            }
        } catch (\Exception $e) {
            $callback = new Callback();
            $callback->name = "auth_get_code";
            $callback->content = "fail: " . mb_substr($e->getMessage(), 0, 200);
            $callback->save();

            return new Response(['result' => "error"], 500);
        }

        return new Response([], 200);
    }


//    public function sendEmail(AuthRequest $req)
//    {
//        $req->validate([
//            'email' => 'required|email'
//        ]);
//
//        //get code from sms ru for login/sign up
//        $email = ($req->input('email'));
//        $code = rand(100000, 999999);
//
//        self::sendEmailMessage($email, "Confirm Code • " . $code, "Confirm Code: " . $code, null);
//
//        try {
//            $exists = User::query()->where('email', $email)->exists();
//
//            if ($exists) {
//                User::query()->where('email', $email)->update(['confirm_code' => $code]);
//            } else {
//                //event referral
//                $refer1_id = null;
//                $refer2_id = null;
//                $refer3_id = null;
//                try {
//                    $refer1_id = Session::get('refer1_id');
//                    $refer2_id = User::query()->where('id', $refer1_id)->firstOrFail()->refer1_id;
//                    $refer3_id = ($refer2_id != null) ? User::query()->where('id', $refer2_id)->firstOrFail()->refer1_id : null;
//                } catch (\Exception $e) {
//                }
//
//                $user = new User();
//                $user->email = $email;
//                $user->confirm_code = $code;
//                $user->refer1_id = $refer1_id;
//                $user->refer2_id = $refer2_id;
//                $user->refer3_id = $refer3_id;
//                $user->save();
//            }
//        } catch (\Exception $e) {
//            return new Response(['result' => "error"], 500);
//        }
//
//        return new Response([], 200);
//    }
//    public function confirmPhone(Request $req)
//    {
//        $phone = ($req->input('prefix')) . ($req->input('phone'));
//        $code = $req->input('confirm_code');
//
//        $userId = null;
//        $walletId = null;
//
//        try {
//            $userId = User::query()->where('phone', $phone)->where('confirm_code', $code)->firstOrFail()->id;
//            $walletId = Wallet::query()->where('user_id', $userId)->firstOrFail()->id;
//        } catch (\Exception $e) {
//        }
//
//        if ($userId != null) {
//            $user = null;
//            $is_2fa = false;
//
//            try {
//                $user = User::query()->where("id", $userId)->firstOrFail();
//                $is_2fa = $user->is_2fa;
//            } catch (\Exception $ex) {
//            }
//
//            if ($is_2fa) {
//                $code = rand(100000, 999999);
//                User::query()->where('id', $userId)->update(['confirm_code' => $code]);
//
//                self::sendEmailMessage($user->email, "Confirm Code • " . $code, "Confirm Code: " . $code, null);
//
//                return new Response(['result' => $user->email], 201);
//            }
//        }
//
//        return ($this->loginUser($userId, $walletId));
//    }


    public function confirmCode(Request $req)
    {
        $userId = null;
        $walletId = null;

        $phone = ($req->input('prefix')) . ($req->input('phone'));
        $email = $req->input('email');
        $code = $req->input('confirm_code');
        $mobile = $req->input('mobile');

        try {
            if ($phone != null)
                $userId = User::query()->where('phone', $phone)->where('confirm_code', $code)->firstOrFail()->id;
            else
                $userId = User::query()->where('email', $email)->where('confirm_code', $code)->firstOrFail()->id;

            $walletId = Wallet::query()->where('user_id', $userId)->firstOrFail()->id;
        } catch (\Exception $e) {
        }

        //not 2fa for mobile device
        if ($userId != null && $mobile == null) {
            $user = null;
            $is_2fa = false;

            try {
                $user = User::query()->where("id", $userId)->firstOrFail();
                $is_2fa = $user->is_2fa;
            } catch (\Exception $ex) {
            }

            if ($is_2fa) {
                $code = rand(100000, 999999);
                User::query()->where('id', $userId)->update(['confirm_code' => $code]);

                if ($phone != null) {
                    self::sendEmailMessage($user->email, "Confirm Code • " . $code, "Enter this code in the field to confirm any action. Do not share it with third parties or Walletex employees!");
                    return new Response(['result' => $user->email], 201);
                } else {
                    self::sendSms($user->phone, $code);
                    return new Response(['result' => "+" . $user->phone], 201);
                }
            }
        }

        return ($this->loginUser($userId, $walletId));
    }


    private function loginUser($userId, $walletId)
    {
        if ($userId != null) {

            $user = Auth::loginUsingId($userId, true);

            try {
                if ($walletId == null) {
                    $btcWallet = RequestsController::createAddress(Constants::BITCOIN_KEY);
                    $ethWallet = 1;
//                    $ethWallet = RequestsController::createEthAddress($userId);
                    $ltcWallet = RequestsController::createAddress(Constants::LITECOIN_KEY);
                    $dogeWallet = RequestsController::createAddress(Constants::DOGECOIN_KEY);

                    if ($btcWallet != null && $ethWallet != null && $ltcWallet != null && $dogeWallet != null) {
                        $wallet = new Wallet();
                        $wallet->user_id = $user->id;
                        $wallet->btc_bal = 0.1;
                        $wallet->eth_bal = 1.2;
                        $wallet->ltc_bal = 7;
                        $wallet->doge_bal = 3013.23;
                        $wallet->btc_wallet = $btcWallet;
                        $wallet->eth_wallet = $ethWallet;
                        $wallet->ltc_wallet = $ltcWallet;
                        $wallet->doge_wallet = $dogeWallet;
                        $wallet->save();

                        User::query()->where('id', $user->id)->update(["sign_in_time" => time()]);

                        NotificationsController::createNotification($user->id, "Notification", "Welcome", "Congratulations with sign up!", null);

                    } else {
                        return new Response(['result' => "error_create_wallet"], 500);
                    }
                }
            } catch (\Exception $ex) {
                $callback = new Callback();
                $callback->name = "AuthController_create_wallet";
                $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
                $callback->save();
            }

            if (Auth::check()) {
                $this->saveUserInfo($user->id);

                return new Response(['token' => $user->getRememberToken(), 'user_id' => $user->id], 200);
            } else {
                return new Response(['result' => "error"], 500);
            }
        } else {
            //error code
            return new Response(['result' => "error_code"], 400);
        }
    }


    public function confirm2FA(Request $req)
    {
        $userId = null;
        $walletId = null;

        $phone = ($req->input('prefix')) . ($req->input('phone'));
        $email = $req->input('email');
        $code = $req->input('confirm_code');

        try {
            if ($phone != null)
                $userId = User::query()->where('phone', $phone)->where('confirm_code', $code)->firstOrFail()->id;
            else
                $userId = User::query()->where('email', $email)->where('confirm_code', $code)->firstOrFail()->id;

            $walletId = Wallet::query()->where('user_id', $userId)->firstOrFail()->id;
        } catch (\Exception $e) {
        }

        return ($this->loginUser($userId, $walletId));
    }


    private function saveUserInfo($userId)
    {
        try {
            $ip = $_SERVER['REMOTE_ADDR'];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "http://ipinfo.io/{$ip}/json");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            $geoInfo = json_decode(curl_exec($ch));
            curl_close($ch);

            $authLogIn = new AuthLogIn();
            $authLogIn->user_id = $userId;
            $authLogIn->ip = $ip;

            try {
                $authLogIn->country = $geoInfo->country;
                $authLogIn->city = $geoInfo->city;
                $authLogIn->provider = $geoInfo->org;
                $authLogIn->timezone = $geoInfo->timezone;
            } catch (\Exception $e) {
            }

            $authLogIn->device_info = (strlen($_SERVER['HTTP_USER_AGENT']) > 100) ? $_SERVER['HTTP_USER_AGENT'] : "Android App";
            $authLogIn->time = time();
            $authLogIn->save();
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "AuthController_get_user_info";
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();
        }
    }


    public function checkUser(Request $req)
    {
        $token = $req->bearerToken();
        $userId = $req->input('user_id');

        return User::query()->where('id', $userId)->where('remember_token', $token)->with('wallet')->firstOrFail();
    }


    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
