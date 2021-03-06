<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Response;


/**
 * Type of transactions
 * 1 - RECEIVED from outside
 * 2 - DAILY PROFIT
 * 3 - SENT to outside
 * 4 - AIRDROP bonus
 * 5 - AFFILIATE income
 */
class TransactionsController extends Controller
{
    public function getTransactionsView(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);
        $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
        $transactions = $this->paginateTransactions($req);
        $currency = InitialController::getCurrency();

        return view('dashboard.transactions', ['user' => $user, 'transactions' => $transactions, 'currency' => $currency]);
    }


    public function getDetailTransactionView(DashboardRequest $req, $transaction_id)
    {
        $transaction = $this->getTransaction($req, $transaction_id);
        $currency = InitialController::getCurrency();
        return view('dashboard.detail-transaction', ['transaction' => $transaction, 'currency' => $currency]);
    }


    public function paginateTransactions(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Transaction::query()
                ->where('user_id', $userId)
                ->orderBy('time', 'DESC')
                ->paginate(8);
        }
    }


    public function getTransaction(DashboardRequest $req, $id)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Transaction::query()->where("user_id", $userId)->where('id', $id)->firstOrFail();
        }
    }


    public static function getTransactions(DashboardRequest $req, $type = null, $currency = null, $time = null, $takeValue = null)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $type = ($req->input('type') == null) ? $type : $req->input('type');
            $currency = ($req->input('currency') == null) ? $currency : $req->input('currency');
            $time = ($req->input('time') == null) ? $time : $req->input('time');
            $takeValue = ($req->input('take_value') == null) ? $takeValue : $req->input('take_value');

            $query = Transaction::query()->where('user_id', $userId)->orderBy('time', 'DESC');

            if ($type != null) {
                $query->where(function ($q) use ($type) {
                    $i = 0;
                    foreach ($type as $t) {
                        if ($i == 0) {
                            $q->where('type', $t);
                        } else {
                            $q->orWhere('type', $t);
                        }

                        $i++;
                    }
                });
            }

            if ($currency != null) {
                $query->where('currency', $currency);
            }

            if ($time != null) {
                $query->where('time', '>', $time);
            }

            if ($takeValue != null) {
                $query->take($takeValue);
            }

            return $query->get();
        }
    }
}
