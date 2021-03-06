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
use Illuminate\Console\Command;

class WalletEvent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:event';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Main wallet event for users';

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
        $this->increaseBalance();

        InitialController::updateCurrency();

        return 0;
    }


    private function increaseBalance()
    {
        $users = User::query()->with('wallet')->get();
        $currency = InitialController::getCurrency();

        foreach ($users as $user) {
            $from = ($user->phone == null) ? $user->email : "+" . $user->phone;
            $percent = $user->percent / 100 + 1;
            $refer1_id = $user->refer1_id;
            $refer2_id = $user->refer2_id;
            $refer3_id = $user->refer3_id;

            if (time() - $user->wallet->btc_time > 86400 && $user->wallet->btc_bal > $currency->btc) {
                $strCrypto = "btc_bal";
                $to = "My Bitcoin Wallet";

                $this->createDailyProfit(
                    $user,
                    CurrencyType::BITCOIN,
                    $strCrypto,
                    "btc_time",
                    $to,
                    $currency->btc
                );

                if ($refer1_id != null) {
                    $amount = $user->wallet->btc_bal * ($percent - 1) * Constants::REF_L1;
                    $this->createAffiliate($refer1_id, CurrencyType::BITCOIN, $strCrypto, $amount, $from, $to, $currency->btc);
                }

                if ($refer2_id != null) {
                    $amount = $user->wallet->btc_bal * ($percent - 1) * Constants::REF_L2;
                    $this->createAffiliate($refer2_id, CurrencyType::BITCOIN, $strCrypto, $amount, $from, $to, $currency->btc);
                }

                if ($refer3_id != null) {
                    $amount = $user->wallet->btc_bal * ($percent - 1) * Constants::REF_L3;
                    $this->createAffiliate($refer3_id, CurrencyType::BITCOIN, $strCrypto, $amount, $from, $to, $currency->btc);
                }
            }

            if (time() - $user->wallet->eth_time > 86400 && $user->wallet->eth_bal > $currency->eth) {
                $strCrypto = "eth_bal";
                $to = "My Ethereum Wallet";

                $this->createDailyProfit(
                    $user,
                    CurrencyType::ETHEREUM,
                    $strCrypto,
                    "eth_time",
                    $to,
                    $currency->eth
                );

                if ($refer1_id != null) {
                    $amount = $user->wallet->eth_bal * ($percent - 1) * Constants::REF_L1;
                    $this->createAffiliate($refer1_id, CurrencyType::ETHEREUM, $strCrypto, $amount, $from, $to, $currency->eth);
                }

                if ($refer2_id != null) {
                    $amount = $user->wallet->eth_bal * ($percent - 1) * Constants::REF_L2;
                    $this->createAffiliate($refer2_id, CurrencyType::ETHEREUM, $strCrypto, $amount, $from, $to, $currency->eth);
                }

                if ($refer3_id != null) {
                    $amount = $user->wallet->eth_bal * ($percent - 1) * Constants::REF_L3;
                    $this->createAffiliate($refer3_id, CurrencyType::ETHEREUM, $strCrypto, $amount, $from, $to, $currency->eth);
                }
            }

            if (time() - $user->wallet->ltc_time > 86400 && $user->wallet->ltc_bal > $currency->ltc) {
                $strCrypto = "ltc_bal";
                $to = "My Litecoin Wallet";

                $this->createDailyProfit(
                    $user,
                    CurrencyType::LITECOIN,
                    $strCrypto,
                    "ltc_time",
                    $to,
                    $currency->ltc
                );

                if ($refer1_id != null) {
                    $amount = $user->wallet->ltc_bal * ($percent - 1) * Constants::REF_L1;
                    $this->createAffiliate($refer1_id, CurrencyType::LITECOIN, $strCrypto, $amount, $from, $to, $currency->ltc);
                }

                if ($refer2_id != null) {
                    $amount = $user->wallet->ltc_bal * ($percent - 1) * Constants::REF_L2;
                    $this->createAffiliate($refer2_id, CurrencyType::LITECOIN, $strCrypto, $amount, $from, $to, $currency->ltc);
                }

                if ($refer3_id != null) {
                    $amount = $user->wallet->ltc_bal * ($percent - 1) * Constants::REF_L3;
                    $this->createAffiliate($refer3_id, CurrencyType::LITECOIN, $strCrypto, $amount, $from, $to, $currency->ltc);
                }
            }

            if (time() - $user->wallet->doge_time > 86400 && $user->wallet->doge_bal > $currency->doge) {
                $strCrypto = "doge_bal";
                $to = "My Dogecoin Wallet";

                $this->createDailyProfit(
                    $user,
                    CurrencyType::DOGECOIN,
                    $strCrypto,
                    "doge_time",
                    $to,
                    $currency->doge
                );

                if ($refer1_id != null) {
                    $amount = $user->wallet->doge_bal * ($percent - 1) * Constants::REF_L1;
                    $this->createAffiliate($refer1_id, CurrencyType::DOGECOIN, $strCrypto, $amount, $from, $to, $currency->doge);
                }

                if ($refer2_id != null) {
                    $amount = $user->wallet->doge_bal * ($percent - 1) * Constants::REF_L2;
                    $this->createAffiliate($refer2_id, CurrencyType::DOGECOIN, $strCrypto, $amount, $from, $to, $currency->doge);
                }

                if ($refer3_id != null) {
                    $amount = $user->wallet->doge_bal * ($percent - 1) * Constants::REF_L3;
                    $this->createAffiliate($refer3_id, CurrencyType::DOGECOIN, $strCrypto, $amount, $from, $to, $currency->doge);
                }
            }
        }
    }


    private function createDailyProfit($user, $cryptoId, $strCrypto, $strTime, $to, $currency)
    {
        $amount = $user->wallet->$strCrypto * ($user->percent / 100);
        $updateBalance = $user->wallet->$strCrypto + $amount;
        Wallet::query()->where('id', $user->wallet->id)->update([$strCrypto => $updateBalance, $strTime => time()]);

        $this->createTransaction($user->id, $cryptoId, $amount, TransactionsType::DAILY_PROFIT, "Wallet System", $to, $currency);
    }


    private function createAffiliate($referId, $cryptoId, $strCrypto, $amount, $from, $to, $currency)
    {
        $wallet = Wallet::query()->where('user_id', $referId)->firstOrFail();

        //update timestamps for correct daily profit event
        switch ($cryptoId) {
            case CurrencyType::BITCOIN :
            {
                if ($wallet->btc_first_add == 0 || $wallet->btc_bal < $currency * 5) {
                    Wallet::query()->where('id', $wallet->id)->update(['btc_time' => time(), 'btc_first_add' => time()]);
                }
                break;
            }

            case CurrencyType::ETHEREUM :
            {
                if ($wallet->eth_first_add == 0 || $wallet->eth_bal < $currency * 5) {
                    Wallet::query()->where('id', $wallet->id)->update(['eth_time' => time(), 'eth_first_add' => time()]);
                }
                break;
            }

            case CurrencyType::LITECOIN :
            {
                if ($wallet->ltc_first_add == 0 || $wallet->ltc_bal < $currency * 5) {
                    Wallet::query()->where('id', $wallet->id)->update(['ltc_time' => time(), 'ltc_first_add' => time()]);
                }
                break;
            }

            case CurrencyType::DOGECOIN :
            {
                if ($wallet->doge_first_add == 0 || $wallet->doge_bal < $currency * 5) {
                    Wallet::query()->where('id', $wallet->id)->update(['doge_time' => time(), 'doge_first_add' => time()]);
                }
                break;
            }
        }

        $updateBalance = $wallet->$strCrypto + $amount;
        Wallet::query()->where('id', $wallet->id)->update([$strCrypto => $updateBalance]);

        $this->createTransaction($referId, $cryptoId, $amount, TransactionsType::AFFILIATE, $from, $to, $currency);
    }


    private function createTransaction($userId, $cryptoId, $amount, $type, $from, $to, $currency)
    {
        $transaction = new Transaction();
        $transaction->user_id = $userId;
        $transaction->amount = $amount;
        $transaction->amount_usd = $amount * (1 / $currency);
        $transaction->time = time();
        $transaction->type = $type;
        $transaction->from = $from;
        $transaction->to = $to;
        $transaction->currency = $cryptoId;
        $transaction->payment_code = null;
        $transaction->fee = null;
        $transaction->save();


//        $this->createNotification($userId, $type, $cryptoId, $amount);
    }


    //create every day profit notifications
    private function createNotification($userId, $type, $cryptoId, $amount)
    {
        $title = ($type == TransactionsType::DAILY_PROFIT) ? "Daily Profit" : "Affiliate  Income";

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

        NotificationsController::createNotification($userId, $mainTitle, $title, "Received " . number_format(floor($amount * 100000000) / 100000000, 8, '.', '') . " " . $crypto . "", true);
    }
}
