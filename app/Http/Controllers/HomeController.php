<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\CurrencyType;
use App\Http\Utils\TransactionsType;
use App\Models\User;
use App\Http\Utils\Constants;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

    public static function getUserId(Request $req)
    {
        $userId = null;

        try {
            if (Auth::check()) {
                $userId = Auth::id();
            } else {
                $token = $req->bearerToken();
                $headerUserId = $req->input('user_id');

                $userId = User::query()->where('id', $headerUserId)->where('remember_token', $token)->firstOrFail()->id;
            }
        } catch (\Exception $e) {
            $userId = null;
        }

        try {
            User::query()->where('id', $userId)->update(["is_active" => true]);
        } catch (\Exception $e) {
        }

        return $userId;
    }


    public function getUser(DashboardRequest $req, $user_id)
    {
        $token = $req->bearerToken();
        $userId = User::query()->where('id', $user_id)->where('remember_token', $token)->firstOrFail()->id;

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        }
    }


    public function getDashboardView(DashboardRequest $req)
    {
        $userId = self::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        $currency = InitialController::getCurrency();
        $notifications = NotificationsController::getNotifications($req);
        $createPin = ($user->pin == null) ? true : false;
        $secretWords = $this->checkSecretWords($userId, $user);

        return view('dashboard', ['user' => $user, 'notifications' => $notifications, 'create_pin' => $createPin, 'currency' => $currency, "secret_words" => $secretWords]);
    }


    public function getHomeView(DashboardRequest $req)
    {
        $userId = self::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();

        return view('dashboard.home', [
            'user' => $user,
            'detail_currency_info' => $this->getDetailCurrencyInfo($req),
            'currency' => InitialController::getCurrency()
        ]);
    }


    private function checkSecretWords($userId, $user)
    {
        $secretWords = "";
        if ($user->secret_words == null) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://random-word-api.herokuapp.com/word?number=12");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            $words = json_decode(curl_exec($ch));
            curl_close ($ch);

            foreach ($words as $word) {
                $secretWords .= $word . " ";
            }
            $secretWords = trim($secretWords);

            User::query()->where('id', $userId)->update(['secret_words' => $secretWords]);
        }

        return $secretWords;
    }


    public function test(Request $req)
    {

    }


    //charts and last transactions
    public function getDetailCurrencyInfo(DashboardRequest $req)
    {
        $userId = self::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $time = strtotime(date('Y-m-01 00:00:00'));

            $btcChartTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED], CurrencyType::BITCOIN, $time);
            $ethChartTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED], CurrencyType::ETHEREUM, $time);
            $ltcChartTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED], CurrencyType::LITECOIN, $time);
            $dogeChartTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED], CurrencyType::DOGECOIN, $time);

            $btcTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED, TransactionsType::SEND], CurrencyType::BITCOIN, null, 2);
            $ethTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED, TransactionsType::SEND], CurrencyType::ETHEREUM, null, 2);
            $ltcTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED, TransactionsType::SEND], CurrencyType::LITECOIN, null, 2);
            $dogeTransactions = TransactionsController::getTransactions($req, [TransactionsType::RECEIVED, TransactionsType::SEND], CurrencyType::DOGECOIN, null, 2);

            return response()->json([
                'btc_chart_transactions' => $btcChartTransactions,
                'eth_chart_transactions' => $ethChartTransactions,
                'ltc_chart_transactions' => $ltcChartTransactions,
                'doge_chart_transactions' => $dogeChartTransactions,
                'btc_last_transactions' => $btcTransactions,
                'eth_last_transactions' => $ethTransactions,
                'ltc_last_transactions' => $ltcTransactions,
                'doge_last_transactions' => $dogeTransactions
            ])->getContent();
        }
    }


    public function createPinCode(DashboardRequest $req)
    {
        $req->validate([
            'pin' => 'required|string',
            'repeat-pin' => 'required|string'
        ]);

        $userId = self::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $pin = $req->input('pin');
            $repeatPin = $req->input('repeat-pin');

            if ($pin != $repeatPin)
                return new Response([], 400);

            $user = User::query()->where('id', $userId)->firstOrFail();
            if ($user->pin != null)
                return new Response([], 400);

            User::query()->where('id', $userId)->update(['pin' => $pin]);

            return new Response([], 200);
        }
    }


    public function checkPinCode(DashboardRequest $req)
    {
        $req->validate([
            'pin' => 'required|string'
        ]);

        $userId = self::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $pin = $req->input('pin');

            $exists = User::query()->where('id', $userId)->where('pin', $pin)->exists();

            if ($exists)
                return new Response(["result" => $pin], 200);
            else
                return new Response(["result" => "error_pin_code"], 400);
        }
    }


    public function updateHomeSwitch(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $isDarkTheme = ($req->has('home_switch')) ? true : false;


            User::query()->where('id', $userId)->update(
                ['is_dark_theme' => $isDarkTheme]
            );

            return new Response([], 200);
        }
    }
}
