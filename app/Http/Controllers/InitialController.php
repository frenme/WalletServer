<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\Constants;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Http\Response;

class InitialController extends Controller
{
    public static function updateCurrency()
    {
        try {
            $timestamp = Currency::query()->firstOrFail()->timestamp;
        } catch (\Exception $e) {
            $curr = new Currency();
            $curr->save();

            $timestamp = 1;
        }


        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://min-api.cryptocompare.com/data/pricemulti?fsyms=USD&tsyms=BTC,ETH,LTC,DOGE&api_key=f4c48a22b0d34b6f4892399f2d0bab5ff184b078294b54f6738a3534c3247561");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            $json = json_decode(curl_exec($ch))->USD;
            curl_close ($ch);

            $btc = $json->BTC;
            $eth = $json->ETH;
            $ltc = $json->LTC;
            $doge = $json->DOGE;

            Currency::query()->update(['btc' => $btc, 'eth' => $eth, 'ltc' => $ltc, 'doge' => $doge, 'timestamp' => time()]);
        } catch (\Exception $e) {

        }
    }


    public static function getCurrency()
    {
        return Currency::query()->firstOrFail();
    }


    public function getInitialData()
    {
        $currency = self::getCurrency();
        $fee = (object)[
            "regular" => Constants::REGULAR_FEE, "priority" => Constants::PRIORITY_FEE
        ];
        $limits = (object)[
            'kept_in_wallet_1' => Constants::KEPT_IN_WALLET_L1,
            'kept_in_wallet_2' => Constants::KEPT_IN_WALLET_L2,
            'kept_in_wallet_3' => Constants::KEPT_IN_WALLET_L3,
            'single_payment_1' => Constants::SINGLE_PAYMENT_L1,
            'single_payment_2' => Constants::SINGLE_PAYMENT_L2,
            'single_payment_3' => Constants::SINGLE_PAYMENT_L3,
            'monthly_payments_1' => Constants::MONTHLY_PAYMENTS_L1,
            'monthly_payments_2' => Constants::MONTHLY_PAYMENTS_L2,
            'monthly_payments_3' => Constants::MONTHLY_PAYMENTS_L3,
        ];

        return response()->json([
            'currency' => $currency,
            "fee" => $fee,
            'limits' => $limits
        ])->getContent();
    }


    public function updateFirebaseToken(DashboardRequest $req, $user_id)
    {
        $token = $req->bearerToken();
        $userId = User::query()->where('id', $user_id)->where('remember_token', $token)->firstOrFail()->id;

        $req->validate([
            'fb_token' => 'required|string'
        ]);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            User::query()->where('id', $userId)->update(['fb_token' => $req->input("fb_token")]);
            return new Response([], 200);
        }
    }
}
