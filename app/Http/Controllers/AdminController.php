<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\CurrencyType;
use App\Http\Utils\TicketsStatus;
use App\Http\Utils\TransactionsType;
use App\Http\Utils\WalletStatusType;
use App\Models\AuthLogIn;
use App\Models\Identification;
use App\Models\Message;
use App\Models\Callback;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    public function getAdminView(Request $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $transactions = Transaction::query()
            ->where('type', TransactionsType::RECEIVED)
            ->orWhere('type', TransactionsType::SEND)
            ->orderBy('time', 'DESC')
            ->get();

        $tickets = Ticket::query()->where("status", TicketsStatus::OPEN)->with('messages')->get();

        $identifications = Identification::query()->where('is_approve', null)->get();

        $callbacks = Callback::query()->get();

        return view('admin', [
            'currency' => InitialController::getCurrency(),
            'transactions' => $transactions,
            'users' => User::query()->get(),
            'tickets' => $tickets,
            'identifications' => $identifications,
            'callbacks' => $callbacks
        ]);
    }


    public function getUser(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $phoneEmail = $req->input('phone_email');
        if ($phoneEmail == "")
            abort(404);

        return User::query()->where('phone', $phoneEmail)->orWhere('email', $phoneEmail)->with('wallet')->firstOrFail();
    }


    public function updateUser(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        try {
            User::query()->where('id', $req->input('user_id'))->update([
                'phone' => $req->input('phone'),
                'email' => $req->input('email'),
                'is_confirm_payment_email' => $req->input('is_confirm_payment_email'),
                'is_2fa' => $req->input('is_2fa'),
                'is_notifications' => $req->input('is_notifications'),
                'first_name' => $req->input('first_name'),
                'last_name' => $req->input('last_name'),
                'google' => $req->input('google'),
                'facebook' => $req->input('facebook'),
                'telegram' => $req->input('telegram'),
                'is_ban' => $req->input('is_ban'),
                'refer1_id' => $req->input('refer1_id'),
                'refer2_id' => $req->input('refer2_id'),
                'refer3_id' => $req->input('refer3_id')
            ]);

            return new Response([], 200);
        } catch (\Exception $e) {
            return new Response([], 500);
        }
    }


    public function getWallet(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $userId = $this->getUser($req)->id;
        return Wallet::query()->where('user_id', $userId)->firstOrFail();
    }


    public function updateWallet(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        try {
            Wallet::query()->where('id', $req->input('wallet_id'))->update([
                'btc_bal' => $req->input('btc_bal'),
                'eth_bal' => $req->input('eth_bal'),
                'ltc_bal' => $req->input('ltc_bal'),
                'doge_bal' => $req->input('doge_bal'),
                'btc_time' => $req->input('btc_time'),
                'eth_time' => $req->input('eth_time'),
                'ltc_time' => $req->input('ltc_time'),
                'doge_time' => $req->input('doge_time'),
                'btc_wallet' => $req->input('btc_wallet'),
                'eth_wallet' => $req->input('eth_wallet'),
                'ltc_wallet' => $req->input('ltc_wallet'),
                'doge_wallet' => $req->input('doge_wallet')
            ]);

            return new Response([], 200);
        } catch (\Exception $e) {
            return new Response([], 500);
        }
    }


    public function createTransaction(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $userId = $req->input('user_id');
        $type = $req->input('type');
        $curr = $req->input('currency');
        $amountUsd = $req->input('amount_usd');
        $currency = InitialController::getCurrency();

        if ($type == TransactionsType::RECEIVED) {
            $user = User::query()->where('id', $userId)->with('wallet')->firstOrFail();
            $amount = 0;
            $to = "";

            switch ($curr) {
                case CurrencyType::BITCOIN :
                {
                    $to = "My Bitcoin Wallet";
                    $amount = $amountUsd * $currency->btc;
                    $updateBalance = $user->wallet->btc_bal + $amount;
                    Wallet::query()->where('user_id', $userId)->update(['btc_bal' => $updateBalance]);

                    NotificationsController::createNotification($user->id, "BITCOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " BTC", true);

                    break;
                }

                case CurrencyType::ETHEREUM :
                {
                    $to = "My Ethereum Wallet";
                    $amount = $amountUsd * $currency->eth;
                    $updateBalance = $user->wallet->eth_bal + $amount;
                    Wallet::query()->where('user_id', $userId)->update(['eth_bal' => $updateBalance]);

                    NotificationsController::createNotification($user->id, "ETHEREUM", "Received", "Income " . number_format($amount, 8, '.', '') . " ETH", true);

                    break;
                }

                case CurrencyType::LITECOIN :
                {
                    $to = "My Litecoin Wallet";
                    $amount = $amountUsd * $currency->ltc;
                    $updateBalance = $user->wallet->ltc_bal + $amount;
                    Wallet::query()->where('user_id', $userId)->update(['ltc_bal' => $updateBalance]);

                    NotificationsController::createNotification($user->id, "LITECOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " LTC", true);

                    break;
                }

                case CurrencyType::DOGECOIN :
                {
                    $to = "My Dogecoin Wallet";
                    $amount = $amountUsd * $currency->doge;
                    $updateBalance = $user->wallet->doge_bal + $amount;
                    Wallet::query()->where('user_id', $userId)->update(['doge_bal' => $updateBalance]);

                    NotificationsController::createNotification($user->id, "DOGECOIN", "Received", "Income " . number_format($amount, 8, '.', '') . " DOGE", true);

                    break;
                }
            }

            $transaction = new Transaction();
            $transaction->user_id = $userId;
            $transaction->amount = $amount;
            $transaction->amount_usd = $amountUsd;
            $transaction->time = time();
            $transaction->type = TransactionsType::RECEIVED;
            $transaction->from = "Wallet System";
            $transaction->to = $to;
            $transaction->currency = $curr;
            $transaction->payment_code = "Hidden";
            $transaction->fee = 0.01 * $amount;
            $transaction->save();
        }
    }


    public function getTransactions(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $userId = $this->getUser($req)->id;
        $type = $req->input('type');

        return Transaction::query()->where('user_id', $userId)->where('type', $type)->get();
    }


    public function deleteTransaction(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $transactionId = $req->input('transaction_id');

        Transaction::query()->where('id', $transactionId)->delete();

        return new Response([], 200);
    }


    public function createNotification(DashboardRequest $req)
    {
        if (Auth::id() != 1)
            abort(404);

        $title = $req->input('title');
        $content = $req->input('content');

        $phoneEmail = $req->input('phone_email');
        if ($phoneEmail != null) {
            $userId = $this->getUser($req)->id;

            NotificationsController::createNotification($userId, "Notification", $title, $content, null);
        } else {
            $users = User::query()->get();

            foreach ($users as $user) {
                NotificationsController::createNotification($user->id, "Notification", $title, $content, null);
            }
        }
    }


    public function getTicketView(DashboardRequest $req, $ticket_id)
    {
        $ticket = Ticket::query()->where('id', $ticket_id)->with('messages')->firstOrFail();
        return view('dashboard.support-ticket', ['ticket' => $ticket]);
    }


    public function createMessage(DashboardRequest $req, $ticket_id)
    {
        if (Auth::id() != 1)
            abort(404);

        $ticketUserId = Ticket::query()->where('id', $ticket_id)->firstOrFail()->user_id;

        $req->validate([
            'message' => 'required|string'
        ]);

        $message = new Message();
        $message->user_id = $ticketUserId;
        $message->ticket_id = $ticket_id;
        $message->message = $req->input('message');
        $message->time = time();
        $message->is_user = false;
        $message->save();

        Ticket::query()->where('id', $ticket_id)->update(['status' => TicketsStatus::ANSWERED]);

        NotificationsController::createNotification($ticketUserId, "Notification", "Support Ticket", "You have received a response to your request to the support service", null);

        return new Response(['message' => $message->id], 200);
    }


    public function getIdentification(DashboardRequest $req, $identificationId)
    {
        if (Auth::id() != 1)
            abort(404);

        $identification = Identification::query()->where('id', $identificationId)->firstOrFail();
        return view('dashboard.identification-detail', ['identification' => $identification]);
    }


    public function updateIdentification(DashboardRequest $req, $identificationId)
    {
        if (Auth::id() != 1)
            abort(404);

        $isApprove = $req->input("is_approve");
        $userId = Identification::query()->where('id', $identificationId)->firstOrFail()->user_id;
        $user = User::query()->where('id', $userId)->firstOrFail();

        if ($isApprove) {
            $newStatus = $user->wallet_status + 1;
            User::query()->where('id', $userId)->update(['wallet_status' => $newStatus, 'percent' => $user->percent + 0.1]);

            $stringStatus = "";
            if ($newStatus == WalletStatusType::REVIEWED) {
                $stringStatus = "Reviewed";
            }
            if ($newStatus == WalletStatusType::IDENTIFIED) {
                $stringStatus = "Identified";
            }

            NotificationsController::createNotification($userId, "Notification", "Identification request has approved!", "Your new wallet status is " . $stringStatus . ".", null);
        } else {
            $reason = $req->input("reason");

            NotificationsController::createNotification($userId, "Notification", "Identification request has rejected", "Reason: " . $reason, null);
        }

        Identification::query()->where('id', $identificationId)->update(['is_approve' => $isApprove]);

        return new Response([], 200);
    }


    public function getAuthHistoryView(DashboardRequest $req, $user_id)
    {
        if (Auth::id() != 1)
            abort(404);

        $authHistory = AuthLogIn::query()->where("user_id", $user_id)->orderBy('id', 'DESC')->take(5)->get();
        return view('dashboard.auth-history', ['auth_history' => $authHistory]);
    }


    public function closeTicket(DashboardRequest $req, $ticketId)
    {
        if (Auth::id() != 1)
            abort(404);

        Ticket::query()->where('id', $ticketId)->update(['status' => TicketsStatus::CLOSE]);

        return new Response([], 200);

    }


    public function deleteCallback(DashboardRequest $req, $callback_id)
    {
        if (Auth::id() != 1)
            abort(404);

        Callback::query()->where("id", $callback_id)->delete();

        return new Response([], 200);
    }

}
