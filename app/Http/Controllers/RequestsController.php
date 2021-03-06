<?php

namespace App\Http\Controllers;

use App\Http\Utils\Constants;
use App\Http\Utils\CurrencyType;
use App\Http\Utils\TransactionsType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Callback;
use BlockIo;

class RequestsController extends Controller
{

    public static function createAddress($apiKey)
    {
        $version = 2;
        $pin = Constants::PIN_CODE;
        $block_io = new BlockIo($apiKey, $pin, $version);

        $data = $block_io->get_new_address()->data;

        return $data->address;
    }


    public static function createEthAddress($userId)
    {
        $url = "https://etherapi.net/api/v2"
            . "?method=give"
            . "&key=" . Constants::ETHERAPI_KEY
            . "&tag=" . $userId
            . "&address=" . Constants::ETH_WALLET
            . "&statusURL=" . route('callback-eth');

        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true]);
        $result = curl_exec($ch);
        $responseData = json_decode($result, true);

        if (empty($responseData['result'])) {
            return null;
        } else {
            return $responseData['result'];
        }
    }


    /*********************
     * ETHEREUM CALLBACK via etherapi api
     *******************
     * @return mixed
     */
    public function callbackEth()
    {
        if (!$_POST) {
            $_POST = @json_decode(file_get_contents('php://input'), true);
        }
        if (!$_POST['etherapi.net']) {
            return 0;
        }
        $sign = sha1(implode(':', array(
            $_POST['type'],
            $_POST['date'],
            $_POST['from'],
            $_POST['to'],
            $_POST['amount'],
            $_POST['txid'],
            $_POST['confirmations'],
            $_POST['tag'],
            Constants::ETHERAPI_KEY
        )));

        //check hash sing
        if ($sign === $_POST['sign']) {
            $type = $_POST['type'];

            if ($type == "in" && intval($_POST['confirmations']) > 0) {
                $currency = InitialController::getCurrency();
                $user = User::query()->where('id', $_POST['tag'])->with('wallet')->firstOrFail();
                $wallet = $user->wallet;
                $amount = $_POST['amount'];

                try {
                    //update timestamps for correct daily profit event
                    if ($wallet->eth_first_add == 0 || $wallet->eth_bal < $currency->eth * 5) {
                        Wallet::query()->where('id', $wallet->id)->update(['eth_time' => time(), 'eth_first_add' => time()]);
                    }

                    $updateBalance = $user->wallet->eth_bal + $amount;
                    Wallet::query()->where('id', $wallet->id)->update(['eth_bal' => $updateBalance]);

                    $transaction = new Transaction();
                    $transaction->user_id = $user->id;
                    $transaction->amount = $amount;
                    $transaction->amount_usd = $amount * (1 / $currency->eth);
                    $transaction->time = time();
                    $transaction->type = TransactionsType::RECEIVED;
                    $transaction->from = $_POST['from'];
                    $transaction->to = "My Ethereum Wallet";
                    $transaction->currency = CurrencyType::ETHEREUM;
                    $transaction->payment_code = $_POST['txid'];
                    $transaction->fee = 0.1 * $currency->eth;
                    $transaction->save();

                    NotificationsController::createNotification($user->id, "ETHEREUM", "Received", "Income " . number_format($amount, 8, '.', '') . " ETH", true);

                    return "user_id: " . $user->id;
                } catch (\Exception $ex) {
                    $callback = new Callback();
                    $callback->name = "RequestsController_eth_callback";
                    $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
                    $callback->save();

                    Wallet::query()->where('user_id', $user->id)->update(['eth_bal' => $wallet->eth_bal]);

                    abort(404);
                }
            }
        } else {
            abort(404);
        }
    }








    /**
     * Old APIs
     * */
//    public static function createBtcWallet()
//    {
//        $url = 'https://api.bitaps.com/btc/v1/create/payment/address';
//        $data = array('forwarding_address' => Constants::BTC_WALLET, 'callback_link' => route('callback-btc-ltc'), 'confirmations' => 1);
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
//        if ($result === FALSE) {
//            return null;
//        }
//
//        return $result;
//    }
//
//    /*********************
//     * BITCOIN & LITECOIN CALLBACK via bitaps api
//     *******************
//     * @param Request $req
//     * @return mixed
//     */
//    public function callbackBtcLtc(Request $req)
//    {
//        $this->logging($req);
//
//        if ($_SERVER['REMOTE_ADDR'] != '37.139.3.136' && $_SERVER['REMOTE_ADDR'] != '193.106.93.173') {
//            abort(404);
//        }
//
//        $curr = $req->input('currency');
//
//        $currency = InitialController::getCurrency();
//        $amount = (($req->input('amount')) / 100000000);
//        $wallet = $req->input('address');
//        $hashTransaction = $req->input('tx_hash');
//        $fee = $req->input('payout_service_fee');
//        $invoice = $req->input('invoice');
//        $payoutOuts = $req->input('payout_tx_outs');
//        $pendingReceived = $req->input('pending_received_tx');
//        $wallet = Wallet::query()->where('btc_wallet', $wallet)->orWhere('ltc_wallet', $wallet)->firstOrFail();
//        $userId = $wallet->user_id;
//
//        if ($req->input('currency') == null || $wallet == null || $hashTransaction == null || $fee == null || $invoice == null || $payoutOuts == null || $pendingReceived == null) {
//            abort(404);
//        }
//
//        if (intval($req->input('confirmations')) == 0) {
//            return $invoice;
//        }
//
//        $checkTransactions = Transaction::query()->where('payment_code', $hashTransaction)->exists();
//        if ($checkTransactions != true) {
//            try {
//                //create transaction
//                $updateBalance = 0;
//                $cryptoId = 0;
//                $strCurrency = "";
//                $strTo = "";
//                if ($curr == 'BTC') {
//                    $strCurrency = "btc_bal";
//                    $strTo = "My Bitcoin Wallet";
//                    $updateBalance = $wallet->btc_bal + $amount;
//                    $currency = $currency->btc;
//                    $cryptoId = CurrencyType::BITCOIN;
//                }
//                if ($curr == 'LTC') {
//                    $strCurrency = "ltc_bal";
//                    $strTo = "My Litcoin Wallet";
//                    $updateBalance = $wallet->ltc_bal + $amount;
//                    $currency = $currency->ltc;
//                    $cryptoId = CurrencyType::LITECOIN;
//                }
//
//                //update first add for correct show chart
//                if ($curr == "BTC" && ($wallet->btc_first_add == null || $wallet->btc_bal < $currency * 5)) {
//                    Wallet::query()->where('id', $wallet->id)->update(['btc_time' => time(), 'btc_first_add' => time()]);
//                }
//                if ($curr == "LTC" && ($wallet->ltc_first_add == null || $wallet->ltc_bal < $currency * 5)) {
//                    Wallet::query()->where('id', $wallet->id)->update(['ltc_time' => time(), 'ltc_first_add' => time()]);
//                }
//
//                //update with new balance (income)
//                Wallet::query()->where('id', $wallet->id)->update([$strCurrency => $updateBalance]);
//
//                $transaction = new Transaction();
//                $transaction->user_id = $userId;
//                $transaction->amount = $amount;
//                $transaction->amount_usd = $amount * (1 / $currency);
//                $transaction->time = time();
//                $transaction->type = TransactionsType::RECEIVED;
//                $transaction->from = "External Wallet";
//                $transaction->to = $strTo;
//                $transaction->currency = $cryptoId;
//                $transaction->payment_code = $hashTransaction;
//                $transaction->fee = $fee;
//                $transaction->save();
//
//                //200 OK
//                return $invoice;
//
//            } catch (\Exception $e) {
//                //reset
//                if ($curr == "BTC") {
//                    Wallet::query()->where('user_id', $userId)->update(['btc_bal' => $wallet->btc_bal]);
//                }
//                if ($curr == "LTC") {
//                    Wallet::query()->where('user_id', $userId)->update(['ltc_bal' => $wallet->ltc_bal]);
//                }
//
//                abort(404);
//            }
//        } else {
//            return $invoice;
//        }
//    }
//
//
//
//    public static function createAddress($crypto, $rememberToken)
//    {
//        $url = Constants::COINPAY_URL;
//        $public_key = Constants::COINPAY_PUBLIC_KEY;
//        $private_key = Constants::COINPAY_PRIVATE_KEY;
//
//        //set the API command and required fields
//        $req['version'] = 1;
//        $req['key'] = $public_key;
//        $req['format'] = 'json';
//        $req['cmd'] = 'get_callback_address';
//        $req['currency'] = $crypto;
//        $req['ipn_url'] = route('callback-ipn');
//        $req['label'] = $rememberToken;
//
//        $data = array(
//            'version' => $req['version'],
//            'key' => $req['key'],
//            'format' => $req['format'],
//            'cmd' => $req['cmd'],
//            'currency' => $req['currency'],
//            'ipn_url' => $req['ipn_url'],
//            'label' => $req['label']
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
//        return json_decode($result)->result->address;
//    }
//    public function callbackIPN()
//    {
//        $merchant_id = Constants::MERCHANT_ID;
//        $secret = 'gothic';
//
//        if (!isset($_SERVER['HTTP_HMAC']) || empty($_SERVER['HTTP_HMAC'])) {
//            abort(404);
//        }
//
//        $merchant = isset($_POST['merchant']) ? $_POST['merchant'] : '';
//        if (empty($merchant)) {
//            abort(404);
//        }
//
//        if ($merchant != $merchant_id) {
//            abort(404);
//        }
//
//        $request = file_get_contents('php://input');
//        if ($request === FALSE || empty($request)) {
//            abort(404);
//        }
//
//        $hmac = hash_hmac("sha512", $request, $secret);
//        if ($hmac != $_SERVER['HTTP_HMAC']) {
//            abort(404);
//        }
//
//        $status = intval($_POST['status']);
//
//        if ($status >= 100) {
//            //process IPN here
//            $currency = InitialController::getCurrency();
//
//            $crypto = $_POST['currency'];
//            $paymentCode = $_POST['txn_id'];
//            $amount = floatval($_POST['amount']);
//            $fee = floatval($_POST['fee']);
//            $rememberToken = $_POST['label'];
//
//            $checkTransactions = Transaction::query()->where('payment_code', $paymentCode)->exists();
//            if ($checkTransactions != true) {
//
//                $user = User::query()->where('remember_token', $rememberToken)->with('wallet')->firstOrFail();
//
//                try {
//                    $updateBalance = 0;
//                    $cryptoId = 0;
//                    $strCurrency = "";
//                    $strTo = "";
//
//                    if ($crypto == 'BTC') {
//                        $strCurrency = "btc_bal";
//                        $strTo = "My Bitcoin Wallet";
//                        $updateBalance = $user->wallet->btc_bal + $amount;
//                        $currency = $currency->btc;
//                        $cryptoId = CurrencyType::BITCOIN;
//
//                        if ($user->wallet->btc_first_add == null || $user->wallet->btc_bal < $currency * 5) {
//                            Wallet::query()->where('id', $user->wallet->id)->update(['btc_time' => time(), 'btc_first_add' => time()]);
//                        }
//                    }
//
//                    if ($crypto == 'ETH') {
//                        $strCurrency = "eth_bal";
//                        $strTo = "My Ethereum Wallet";
//                        $updateBalance = $user->wallet->eth_bal + $amount;
//                        $currency = $currency->eth;
//                        $cryptoId = CurrencyType::ETHEREUM;
//
//                        if ($user->wallet->eth_first_add == null || $user->wallet->eth_bal < $currency * 5) {
//                            Wallet::query()->where('id', $user->wallet->id)->update(['eth_time' => time(), 'eth_first_add' => time()]);
//                        }
//                    }
//
//                    if ($crypto == 'LTC') {
//                        $strCurrency = "ltc_bal";
//                        $strTo = "My Litcoin Wallet";
//                        $updateBalance = $user->wallet->ltc_bal + $amount;
//                        $currency = $currency->ltc;
//                        $cryptoId = CurrencyType::LITECOIN;
//
//                        if ($user->wallet->ltc_first_add == null || $user->wallet->ltc_bal < $currency * 5) {
//                            Wallet::query()->where('id', $user->wallet->id)->update(['ltc_time' => time(), 'ltc_first_add' => time()]);
//                        }
//                    }
//
//                    if ($crypto == 'DOGE') {
//                        $strCurrency = "ltc_bal";
//                        $strTo = "My Dogecoin Wallet";
//                        $updateBalance = $user->wallet->doge_bal + $amount;
//                        $currency = $currency->doge;
//                        $cryptoId = CurrencyType::DOGECOIN;
//
//                        if ($user->wallet->doge_first_add == null || $user->wallet->doge_bal < $currency * 5) {
//                            Wallet::query()->where('id', $user->wallet->id)->update(['doge_time' => time(), 'doge_first_add' => time()]);
//                        }
//                    }
//
//
//                    //update with new balance (income)
//                    Wallet::query()->where('id', $user->wallet->id)->update([$strCurrency => $updateBalance]);
//
//                    $transaction = new Transaction();
//                    $transaction->user_id = $user->id;
//                    $transaction->amount = $amount;
//                    $transaction->amount_usd = $amount * (1 / $currency);
//                    $transaction->time = time();
//                    $transaction->type = TransactionsType::RECEIVED;
//                    $transaction->from = "External Wallet";
//                    $transaction->to = $strTo;
//                    $transaction->currency = $cryptoId;
//                    $transaction->payment_code = $paymentCode;
//                    $transaction->fee = $fee;
//                    $transaction->save();
//
//                    return new Response('', 200);
//
//                } catch (\Exception $e) {
//                    //reset
//                    Wallet::query()->where('user_id', $user->id)->update([
//                        'btc_bal' => $user->wallet->btc_bal,
//                        'eth_bal' => $user->wallet->eth_bal,
//                        'ltc_bal' => $user->wallet->ltc_bal,
//                        'doge_bal' => $user->wallet->doge_bal
//                    ]);
//
//                    return new Response('', 500);
//                }
//            } else {
//                return new Response('', 200);
//            }
//        } else {
//            return new Response('', 500);
//        }
//    }
//
//    private function logging(Request $req)
//    {
//        $userId = -1;
//
//        try {
//            $wallet = Wallet::query()
//                ->where('btc_wallet', $req->input('address'))
//                ->orWhere('ltc_wallet', $req->input('address'))
//                ->firstOrFail();
//            $userId = $wallet->user_id;
//        } catch (\Exception $ex) {
//        }
//
//        $callback = new Callback();
//        $callback->user_id = $userId;
//        $callback->event = $req->input('event');
//        $callback->address = $req->input('address');
//        $callback->currency = $req->input('currency');
//        $callback->amount = (($req->input('amount')) / 100000000);
//        $callback->confirmations = $req->input('confirmations');
//        $callback->tx_hash = $req->input('tx_hash');
//        $callback->invoice = $req->input('invoice');
//        $callback->code = $req->input('code');
//        $callback->payout_service_fee = $req->input('payout_service_fee');
//        $callback->ip = $_SERVER['REMOTE_ADDR'];
//        $callback->save();
//    }
}
