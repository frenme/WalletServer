<?php

namespace App\Console\Commands;

use App\Http\Controllers\InitialController;
use App\Http\Controllers\NotificationsController;
use App\Http\Utils\Constants;
use App\Http\Utils\CurrencyType;
use App\Http\Utils\TransactionsType;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Callback;
use Illuminate\Console\Command;

class WalletRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'For detect balances of addresses in various APIs';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->checkBtcTransactions();

        $this->checkEthTransaction();

        $this->checkLtcTransactions();

        $this->checkDogeTransactions();

        return 0;
    }


    /**
     * Checking new income
     */
    private function checkBtcTransactions()
    {
        $currency = InitialController::getCurrency();

        $url = "https://block.io/api/v2/get_transactions/"
            . "?api_key=" . Constants::BITCOIN_KEY
            . "&type=received";

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $responseData = json_decode(curl_exec($ch));
            curl_close ($ch);

            $transactions = $responseData->data->txs;

            foreach ($transactions as $transaction) {
                $amount = $transaction->amounts_received[0]->amount;
                $address = $transaction->amounts_received[0]->recipient;
                $from = $transaction->senders[0];
                $paymentCode = $transaction->txid;
                $time = $transaction->time;

                $wallet = Wallet::query()->where('btc_wallet', $address)->first();
                if ($wallet != null) {
                    $user = User::query()->where('id', $wallet->user_id)->firstOrFail();

                    $exists = Transaction::query()->where('payment_code', $paymentCode)->exists();
                    if ($exists != 1) {
                        //update timestamps for correct daily profit event
                        if ($wallet->btc_first_add == 0 || $wallet->btc_bal < $currency->btc * 5) {
                            Wallet::query()->where('id', $wallet->id)->update(['btc_time' => time(), 'btc_first_add' => time()]);
                        }

                        $updateBalance = $wallet->btc_bal + $amount;
                        Wallet::query()->where('id', $wallet->id)->update(['btc_bal' => $updateBalance]);

                        $transaction = new Transaction();
                        $transaction->user_id = $user->id;
                        $transaction->amount = $amount;
                        $transaction->amount_usd = $amount * (1 / $currency->btc);
                        $transaction->time = $time;
                        $transaction->type = TransactionsType::RECEIVED;
                        $transaction->from = $from;
                        $transaction->to = "My Bitcoin Wallet";
                        $transaction->currency = CurrencyType::BITCOIN;
                        $transaction->payment_code = $paymentCode;
                        $transaction->fee = 0.01 * $amount;
                        $transaction->save();

                        NotificationsController::createNotification($user->id, "BITCOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " BTC", true);
                    }
                }
            }
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "btc_request";
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();
        }
    }


    private function checkLtcTransactions()
    {
        $currency = InitialController::getCurrency();

        $url = "https://block.io/api/v2/get_transactions/"
            . "?api_key=" . Constants::LITECOIN_KEY
            . "&type=received";

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $responseData = json_decode(curl_exec($ch));
            curl_close ($ch);

            $transactions = $responseData->data->txs;

            foreach ($transactions as $transaction) {
                $amount = $transaction->amounts_received[0]->amount;
                $address = $transaction->amounts_received[0]->recipient;
                $from = $transaction->senders[0];
                $paymentCode = $transaction->txid;
                $time = $transaction->time;

                $wallet = Wallet::query()->where('ltc_wallet', $address)->first();
                if ($wallet != null) {
                    $user = User::query()->where('id', $wallet->user_id)->firstOrFail();

                    $exists = Transaction::query()->where('payment_code', $paymentCode)->exists();
                    if ($exists != 1) {
                        //update timestamps for correct daily profit event
                        if ($wallet->ltc_first_add == 0 || $wallet->ltc_bal < $currency->ltc * 5) {
                            Wallet::query()->where('id', $wallet->id)->update(['ltc_time' => time(), 'ltc_first_add' => time()]);
                        }

                        $updateBalance = $wallet->ltc_bal + $amount;
                        Wallet::query()->where('id', $wallet->id)->update(['ltc_bal' => $updateBalance]);

                        $transaction = new Transaction();
                        $transaction->user_id = $user->id;
                        $transaction->amount = $amount;
                        $transaction->amount_usd = $amount * (1 / $currency->ltc);
                        $transaction->time = $time;
                        $transaction->type = TransactionsType::RECEIVED;
                        $transaction->from = $from;
                        $transaction->to = "My Litecoin Wallet";
                        $transaction->currency = CurrencyType::LITECOIN;
                        $transaction->payment_code = $paymentCode;
                        $transaction->fee = 0.01 * $amount;
                        $transaction->save();

                        NotificationsController::createNotification($user->id, "LITECOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " LTC", true);
                    }
                }
            }
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "ltc_request";
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();
        }
    }


    private function checkDogeTransactions()
    {
        $currency = InitialController::getCurrency();

        $url = "https://block.io/api/v2/get_transactions/"
            . "?api_key=" . Constants::DOGECOIN_KEY
            . "&type=received";

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $responseData = json_decode(curl_exec($ch));
            curl_close ($ch);

            $transactions = $responseData->data->txs;

            foreach ($transactions as $transaction) {
                $amount = $transaction->amounts_received[0]->amount;
                $address = $transaction->amounts_received[0]->recipient;
                $from = $transaction->senders[0];
                $paymentCode = $transaction->txid;
                $time = $transaction->time;

                $wallet = Wallet::query()->where('doge_wallet', $address)->first();
                if ($wallet != null) {
                    $user = User::query()->where('id', $wallet->user_id)->firstOrFail();

                    $exists = Transaction::query()->where('payment_code', $paymentCode)->exists();
                    if ($exists != 1) {
                        //update timestamps for correct daily profit event
                        if ($wallet->doge_first_add == 0 || $wallet->doge_bal < $currency->doge * 5) {
                            Wallet::query()->where('id', $wallet->id)->update(['doge_time' => time(), 'doge_first_add' => time()]);
                        }

                        $updateBalance = $wallet->doge_bal + $amount;
                        Wallet::query()->where('id', $wallet->id)->update(['doge_bal' => $updateBalance]);

                        $transaction = new Transaction();
                        $transaction->user_id = $user->id;
                        $transaction->amount = $amount;
                        $transaction->amount_usd = $amount * (1 / $currency->doge);
                        $transaction->time = $time;
                        $transaction->type = TransactionsType::RECEIVED;
                        $transaction->from = $from;
                        $transaction->to = "My Dogecoin Wallet";
                        $transaction->currency = CurrencyType::DOGECOIN;
                        $transaction->payment_code = $paymentCode;
                        $transaction->fee = 0.01 * $amount;
                        $transaction->save();

                        NotificationsController::createNotification($user->id, "DOGECOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " DOGE", true);
                    }
                }
            }
        } catch (\Exception $ex) {
            $callback = new Callback();
            $callback->name = "doge_request";
            $callback->content = "fail: " . mb_substr($ex->getMessage(), 0, 200);
            $callback->save();
        }
    }


    /**
     * Checking correct payouts from EtherAPI
     */
    private function checkEthTransaction()
    {
        $transactions = Transaction::query()
            ->where('type', TransactionsType::SEND)
            ->where('currency', CurrencyType::ETHEREUM)
            ->where('payment_code', null)
            ->get();

        foreach ($transactions as $transaction) {
            $id = $transaction->other_id;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://etherapi.net/api/v2/.status?key=" . Constants::ETHERAPI_KEY . "&id=" . $id);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            $headers = array();
            $headers[] = "Accept: application/json";
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $result = json_decode(curl_exec($ch))->result;
            curl_close ($ch);

            if ($result->txid != "" && $result->result = "") {
                Transaction::query()->where('id', $transaction->id)->update(['payment_code' => $result->txid]);
            }

            //EtherAPI has limits 5x requests per second
            sleep(1);
        }
    }
}
