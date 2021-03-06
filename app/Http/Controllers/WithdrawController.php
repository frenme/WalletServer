<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\Constants;
use App\Http\Utils\CurrencyType;
use App\Http\Utils\TransactionsType;
use App\Http\Utils\WalletStatusType;
use App\Models\PendingTransaction;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Callback;
use BlockIo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    public static function sendMoney(DashboardRequest $req)
    {
        $req->validate([
            'wallet' => 'required|string|min:20',
            'crypto_id' => 'required',
            'fee' => 'required',
            'crypto_amount' => 'required'
        ]);

        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $toWallet = $req->input('wallet');
            $cryptoId = $req->input('crypto_id');
            $typeFee = $req->input('fee');
            $amount = $req->input('crypto_amount');
            $pin = $req->input('pin');
            $mobile = $req->input('mobile');

            if ($cryptoId != 1 && $cryptoId != 2 && $cryptoId != 3 && $cryptoId != 4)
                return new Response(['result' => 'error_currency'], 400);

            if ($typeFee != 0 && $typeFee != 1)
                return new Response(['result' => 'error_fee'], 400);

            $amount = floatval(str_replace(",", ".", $amount));

            $wallet = Wallet::query()->where('user_id', $userId)->firstOrFail();
            $currency = InitialController::getCurrency();
            $strCryptoBalance = "";
            $from = "";
            $balance = 0;
            $fee = 0;
            $amountUsd = 0;

            switch ($cryptoId) {
                case 1 :
                {
                    $balance = $wallet->btc_bal;
                    $strCryptoBalance = "btc_bal";
                    $from = "My Bitcoin Wallet";
                    $amountUsd = $amount * (1 / $currency->btc);

                    if ($typeFee == 0) {
                        $fee = $currency->btc * Constants::REGULAR_FEE;
                    } else {
                        $fee = $currency->btc * Constants::PRIORITY_FEE;
                    }
                    break;
                }

                case 2 :
                {
                    $balance = $wallet->eth_bal;
                    $strCryptoBalance = "eth_bal";
                    $from = "My Ethereum Wallet";
                    $amountUsd = $amount * (1 / $currency->eth);

                    if ($typeFee == 0) {
                        $fee = $currency->eth * Constants::REGULAR_FEE;
                    } else {
                        $fee = $currency->eth * Constants::PRIORITY_FEE;
                    }
                    break;
                }

                case 3 :
                {
                    $balance = $wallet->ltc_bal;
                    $strCryptoBalance = "ltc_bal";
                    $from = "My Litecoin Wallet";
                    $amountUsd = $amount * (1 / $currency->ltc);

                    if ($typeFee == 0) {
                        $fee = $currency->ltc * Constants::REGULAR_FEE;
                    } else {
                        $fee = $currency->ltc * Constants::PRIORITY_FEE;
                    }
                    break;
                }

                case 4 :
                {
                    $balance = $wallet->doge_bal;
                    $strCryptoBalance = "doge_bal";
                    $from = "My Dogecoin Wallet";
                    $amountUsd = $amount * (1 / $currency->doge);

                    if ($typeFee == 0) {
                        $fee = $currency->doge * Constants::REGULAR_FEE;
                    } else {
                        $fee = $currency->doge * Constants::PRIORITY_FEE;
                    }
                    break;
                }
            }

            $amount += $fee;

            if ($amount > $balance)
                return new Response(['result' => 'not_enough_money'], 400);

            if ($amountUsd < Constants::MIN_PAYOUT)
                return new Response(['result' => 'too_min_amount'], 400);

            //check limits for monthly
            $time = strtotime(date('Y-m-01 00:00:00'));
            $totalPayouts = TransactionsController::getTransactions($req, [TransactionsType::SEND], null, $time)->sum('amount_usd') + $amountUsd;
            $walletStatus = User::query()->where('id', $userId)->firstOrFail()->wallet_status;
            $limitPayouts = 0;
            $limitSinglePayouts = 0;
            switch ($walletStatus) {
                case WalletStatusType::ANONYMOUS :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L1;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L1;
                    break;
                }

                case WalletStatusType::REVIEWED :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L2;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L2;
                    break;
                }

                case WalletStatusType::IDENTIFIED :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L3;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L3;
                    break;
                }
            }

            if ($amountUsd > $limitSinglePayouts)
                return new Response(['result' => 'error_single_limit'], 400);

            if ($totalPayouts > $limitPayouts)
                return new Response(['result' => 'error_monthly_limit'], 400);

            if ($mobile == null && $pin == null)
                return new Response(['result' => 'pin_code'], 400);

            if ($mobile == null) {
                $exists = User::query()->where('id', $userId)->where('pin', $pin)->exists();
                if (!$exists)
                    return new Response(['result' => 'error_pin_code'], 400);
            }

            try {
                //fee is for us, not for withdraw
                $amount -= $fee;

                $isConfirmPaymentEmail = User::query()->where('id', $userId)->firstOrFail()->is_confirm_payment_email;
                if ($isConfirmPaymentEmail) {
                    //create confirm for withdraw
                    self::createPendingWithdraw($userId, $amount, $amountUsd, $from, $toWallet, $cryptoId, $fee, $req);

                    return new Response(["result" => "email_confirmation"], 201);
                } else {
                    //without confirm for withdraw
                    $isSuccess = WithdrawController::withdrawCrypto($req, $userId, $amount, $amountUsd, $from, $toWallet, $cryptoId, $fee);
                    if ($isSuccess) {
                        return new Response(["result" => "ok"], 200);
                    } else {
                        //fail
                        Wallet::query()->where('user_id', $userId)->update([$strCryptoBalance => $balance]);

                        return new Response(["result" => "error"], 500);
                    }
                }
            } catch (\Exception $e) {
                $callback = new Callback();
                $callback->name = "WithdrawController_checking_withdraw";
                $callback->content = "fail: " . mb_substr($e->getMessage(), 0, 200);
                $callback->save();

                Wallet::query()->where('user_id', $userId)->update([$strCryptoBalance => $balance]);

                return new Response(["result" => "error"], 500);
            }
        }
    }


    private static function withdrawCrypto(DashboardRequest $req, $userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee)
    {
        $isSuccess = false;

        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();

        switch ($cryptoId) {
            case CurrencyType::BITCOIN :
            {
                $controlCheck = self::controlCheck($req, $amount, $amountUsd, $cryptoId, $fee);
                if ($controlCheck) {
                    $isSuccess = self::withdraw(Constants::BITCOIN_KEY, $userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee);

                    $newBalance = $user->wallet->btc_bal - ($amount + $fee);
                    if ($newBalance < 0) $newBalance = 0;
                    if ($isSuccess) Wallet::query()->where('user_id', $userId)->update(["btc_bal" => $newBalance]);
                } else
                    $isSuccess = false;

                break;
            }

            case CurrencyType::ETHEREUM :
            {
                $controlCheck = self::controlCheck($req, $amount, $amountUsd, $cryptoId, $fee);
                if ($controlCheck) {
                    $isSuccess = self::withdrawEth($userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee);

                    $newBalance = $user->wallet->eth_bal - ($amount + $fee);
                    if ($newBalance < 0) $newBalance = 0;
                    if ($isSuccess) Wallet::query()->where('user_id', $userId)->update(["eth_bal" => $newBalance]);
                } else
                    $isSuccess = false;

                break;
            }

            case CurrencyType::LITECOIN :
            {
                $controlCheck = self::controlCheck($req, $amount, $amountUsd, $cryptoId, $fee);
                if ($controlCheck) {
                    $isSuccess = self::withdraw(Constants::LITECOIN_KEY, $userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee);

                    $newBalance = $user->wallet->ltc_bal - ($amount + $fee);
                    if ($newBalance < 0) $newBalance = 0;
                    if ($isSuccess) Wallet::query()->where('user_id', $userId)->update(["ltc_bal" => $newBalance]);
                } else
                    $isSuccess = false;

                break;
            }

            case CurrencyType::DOGECOIN :
            {
                $controlCheck = self::controlCheck($req, $amount, $amountUsd, $cryptoId, $fee);
                if ($controlCheck) {
                    $isSuccess = self::withdraw(Constants::DOGECOIN_KEY, $userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee);

                    $newBalance = $user->wallet->doge_bal - ($amount + $fee);
                    if ($newBalance < 0) $newBalance = 0;
                    if ($isSuccess) Wallet::query()->where('user_id', $userId)->update(["doge_bal" => $newBalance]);
                } else
                    $isSuccess = false;

                break;
            }
        }

        return $isSuccess;
    }


    private static function withdraw($apiKey, $userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee)
    {
        try {
            $version = 2;
            $pin = Constants::PIN_CODE;
            $block_io = new BlockIo($apiKey, $pin, $version);

            $data = $block_io->withdraw(array('amounts' => $amount, 'to_addresses' => $to, 'priority' => 'low'))->data;
            $paymentCode = $data->txid;

            return self::createTransaction($userId, $amount, $amountUsd, $from, $to, $cryptoId, $paymentCode, $fee);
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "Withdraw_cryptoId: " . $cryptoId;
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();

            return false;
        }
    }


    private static function withdrawEth($userId, $amount, $amountUsd, $from, $to, $cryptoId, $fee)
    {
        try {
            $url = "https://etherapi.net/api/v2/.send
            ?key=" . Constants::ETHERAPI_KEY . "
            &address=" . $to . "
            &amount=" . $amount . "
            &tag=" . $userId . "";

            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true]);
            $result = curl_exec($ch);
            $responseData = json_decode($result, true);

            //local EtherAPI id of transaction
            $otherId = $responseData['result'];

            return self::createTransaction($userId, $amount, $amountUsd, $from, $to, $cryptoId, null, $fee, $otherId);
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "WithdrawController_eth_withdraw";
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();

            return false;
        }
    }


    private static function createTransaction($userId, $amount, $amountUsd, $from, $to, $cryptoId, $paymentCode, $fee, $otherId = null)
    {
        $transaction = new Transaction();
        $transaction->user_id = $userId;
        $transaction->amount = $amount;
        $transaction->amount_usd = $amountUsd;
        $transaction->time = time();
        $transaction->type = TransactionsType::SEND;
        $transaction->from = $from;
        $transaction->to = $to;
        $transaction->currency = $cryptoId;
        $transaction->payment_code = $paymentCode;
        $transaction->fee = $fee;
        $transaction->other_id = $otherId;
        $result = $transaction->save();

        $crypto = "";
        $mainTitle = "";
        switch ($cryptoId) {
            case CurrencyType::BITCOIN :
            {
                $crypto = "BTC";
                $mainTitle = "BITCOIN";
                break;
            }

            case CurrencyType::ETHEREUM :
            {
                $crypto = "ETH";
                $mainTitle = "ETHEREUM";
                break;
            }

            case CurrencyType::LITECOIN :
            {
                $crypto = "LTC";
                $mainTitle = "LITECOIN";
                break;
            }

            case CurrencyType::DOGECOIN :
            {
                $crypto = "DOGE";
                $mainTitle = "DOGECOIN";
                break;
            }
        }

        NotificationsController::createNotification($userId, $mainTitle, "Sent • " . number_format(floor($amount * 100000000) / 100000000, 8, '.', '') . " " . $crypto, "Output " . number_format(floor($amount * 100000000) / 100000000, 8, '.', '') . " " . $crypto, false);

        return $result;
    }


    private static function createPendingWithdraw($userId, $amount, $amountUsd, $from, $toWallet, $cryptoId, $fee, $req)
    {
        $crypto = "";
        switch ($cryptoId) {
            case CurrencyType::BITCOIN :
            {
                $crypto = "BTC";
                break;
            }

            case CurrencyType::ETHEREUM :
            {
                $crypto = "ETH";
                break;
            }

            case CurrencyType::LITECOIN :
            {
                $crypto = "LTC";
                break;
            }

            case CurrencyType::DOGECOIN :
            {
                $crypto = "DOGE";
                break;
            }
        }

        $pendingTransaction = new PendingTransaction();
        $pendingTransaction->user_id = $userId;
        $pendingTransaction->amount = $amount;
        $pendingTransaction->amount_usd = $amountUsd;
        $pendingTransaction->time = time();
        $pendingTransaction->type = TransactionsType::SEND;
        $pendingTransaction->from = $from;
        $pendingTransaction->to = $toWallet;
        $pendingTransaction->currency = $cryptoId;
        $pendingTransaction->fee = $fee;
        $pendingTransaction->save();

        $user = User::query()->where("id", $userId)->firstOrFail();
        $id = $userId * 17 + 1000;
        $tr = $pendingTransaction->id * 17 + 1000;

        $token = null;
        if (Auth::check()) {
            $token = Auth::user()->getRememberToken();
        } else {
            $token = $req->bearerToken();
        }


        AuthController::sendEmailMessage(
            $user->email,
            "Confirm withdraw • " . number_format(floor($amount * 100000000) / 100000000, 8, '.', '') . " " . $crypto,
            route('index') . "/confirmation/?t=" . $token . "&id=" . $id . "&tr=" . $tr,
            null,
            "mails.confirm-withdraw");
    }


    public function confirmPendingWithdraw(Request $req)
    {
        $token = $req->input("t");
        $userId = ($req->input("id") - 1000) / 17;
        $transactionId = ($req->input("tr") - 1000) / 17;

        //create usual request (from mobile)
        $req->headers->set('Authorization', 'Bearer ' . $token);
        $req['user_id'] = $userId;

        try {
            $user = User::query()->where('id', $userId)->where('remember_token', $token)->with('wallet')->firstOrFail();

            if ($user != null) {
                $transaction = PendingTransaction::query()->where('user_id', $user->id)->where("id", $transactionId)->firstOrFail();

                if ($transaction != null) {
                    //confirm
                    self::withdrawCrypto($req, $userId, $transaction->amount, $transaction->amount_usd, $transaction->from, $transaction->to, $transaction->currency, $transaction->fee);

                    $transaction->delete();

                    return view('dashboard.confirm-withdraw', []);
                } else {
                    abort(404);
                }
            } else {
                abort(404);
            }
        } catch (\Exception $ex) {
            abort(404);
        }
    }


    //double check
    private static function controlCheck(DashboardRequest $req, $amount, $amountUsd, $cryptoId, $fee)
    {
        $isSuccess = true;

        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            $isSuccess = false;
        } else {
            $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
            $wallet = $user->wallet;
            $amount += $fee;
            $balance = 0;

            //check limits for monthly
            $time = strtotime(date('Y-m-01 00:00:00'));
            $totalPayouts = TransactionsController::getTransactions($req, [TransactionsType::SEND], null, $time)->sum('amount_usd') + $amountUsd;
            $walletStatus = $user->wallet_status;
            $limitPayouts = 0;
            $limitSinglePayouts = 0;
            switch ($walletStatus) {
                case WalletStatusType::ANONYMOUS :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L1;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L1;
                    break;
                }

                case WalletStatusType::REVIEWED :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L2;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L2;
                    break;
                }

                case WalletStatusType::IDENTIFIED :
                {
                    $limitPayouts = Constants::MONTHLY_PAYMENTS_L3;
                    $limitSinglePayouts = Constants::SINGLE_PAYMENT_L3;
                    break;
                }
            }
            if ($amountUsd > $limitSinglePayouts)
                $isSuccess = false;
            if ($totalPayouts > $limitPayouts)
                $isSuccess = false;

            switch ($cryptoId) {
                case 1 :
                {
                    $balance = $wallet->btc_bal;
                    break;
                }

                case 2 :
                {
                    $balance = $wallet->eth_bal;
                    break;
                }

                case 3 :
                {
                    $balance = $wallet->ltc_bal;
                    break;
                }

                case 4 :
                {
                    $balance = $wallet->doge_bal;
                    break;
                }

                default :
                {
                    $isSuccess = false;
                    break;
                }
            }


            if ($amount > $balance)
                $isSuccess = false;
        }


        return $isSuccess;
    }


    /**
     * Old APIs
     */

//    public function withdraw()
//    {
//        $url = Constants::COINPAY_URL;
//        $public_key = Constants::COINPAY_PUBLIC_KEY;
//        $private_key = Constants::COINPAY_PRIVATE_KEY;
//
//        //set the API command and required fields
//        $req['version'] = 1;
//        $req['key'] = $public_key;
//        $req['format'] = 'json';
//        $req['cmd'] = 'create_withdrawal';
//        $req['currency'] = 'LTC';
//        $req['amount'] = 0.012;
//        $req['address'] = 'LN3Q3CBqYe3ZP3gkhZ9uAwWzNrtw9sTP4q';
//        $req['note'] = 'remember-token';
//        $req['auto_confirm'] = 1;
//
//        $data = array(
//            'version' => $req['version'],
//            'key' => $req['key'],
//            'format' => $req['format'],
//            'cmd' => $req['cmd'],
//            'currency' => $req['currency'],
//            'amount' => $req['amount'],
//            'address' => $req['address'],
//            'note' => $req['note'],
//            'auto_confirm' => $req['auto_confirm']
//        );
//
//        //generate the query string
//        $post_data = http_build_query($req, '', '&');
//
//        //calculate the HMAC signature on the POST data
//        $hmac = hash_hmac('sha512', $post_data, $private_key);
//
//        $options = array(
//            'http' => array(
//                'header' => "Content-type: application/x-www-form-urlencoded\r\nHMAC: " . $hmac . "\r\n",
//                'method' => 'POST',
//                'content' => http_build_query($data)
//            )
//        );
//        $context = stream_context_create($options);
//        $result = file_get_contents($url, false, $context);
//
//        return $result;
//    }
//    private static function sendBtc($userId, $amount, $amountUsd, $from, $to, $cryptoId)
//    {
//        $url = 'https://api.bitaps.com/btc/v1/wallet/send/payment/{wallet_id}';
//        $data = array('wallet_id' => Constants::BTC_WALLET);
//
//        $options = array(
//            'http' => array(
//                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
//                'method' => 'POST',
//                'content' => json_encode($data)
//            )
//        );
//        $context = stream_context_create($options);
//        $result = file_get_contents($url, false, $context);
//
//        return self::createTransaction($userId, $amount, $amountUsd, $from, $to, $cryptoId, $paymentCode, $fee);
//    }
//
//    private static function sendLtc($userId, $amount, $amountUsd, $from, $to, $cryptoId)
//    {
//
//    }
//
//
//    private static function sendDoge($userId, $amount, $amountUsd, $from, $to, $cryptoId)
//    {
//        $apiKey = Constants::DOGECOIN_KEY;
//        $version = 2;
//        $pin = "498249824982";
//        $block_io = new BlockIo($apiKey, $pin, $version);
//
//        $data = $block_io->withdraw(array('amounts' => $amount, 'to_addresses' => $to, 'priority' => 'low'))->data;
//        $paymentCode = $data->txid;
//        $fee = $data->network_fee;
//
//        return self::createTransaction($userId, $amount, $amountUsd, $from, $to, $cryptoId, $paymentCode, $fee);
//    }
}
