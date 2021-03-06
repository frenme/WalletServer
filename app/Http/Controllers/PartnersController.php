<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Http\Utils\TransactionsType;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Response;

class PartnersController extends Controller
{
    public function getPartnersView(DashboardRequest $req)
    {
        $statistics = $this->getPartnerStatistics($req);
        $partnerProfit = $this->paginateTransactions($req);
        $currency = InitialController::getCurrency();
        $partnerTransactions = $this->getPartnerTransactions($req)->where('time', '>', strtotime(date('Y-m-01 00:00:00')));

        return view('dashboard.partners',
            ['statistics' => $statistics,
                'transactions' => $partnerProfit,
                'currency' => $currency,
                'partner_transactions' => $partnerTransactions]);
    }


    public function getPartnerStatistics(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $countPartners = User::query()->where('refer1_id', $userId)->orWhere('refer2_id', $userId)->orWhere('refer3_id', $userId)->get()->count();

            $totalProfit = $this->calcProfits($userId);

            $upline = $this->getUplineInfo($req);
            $upline = (count($upline) == 0) ? null : $upline[0];

            return response()->json(['count_partners' => $countPartners, 'total_profit' => $totalProfit, 'upline' => $upline])->getContent();
        }
    }


    private function calcProfits($userId)
    {
        return Transaction::query()
            ->where('user_id', $userId)
            ->where('type', TransactionsType::AFFILIATE)
            ->sum('amount_usd');
    }


    private function getUplineInfo(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);
        $uplineId = User::query()->where('id', $userId)->firstOrFail()->refer1_id;
        return User::query()->where('id', $uplineId)->get();
    }


    public function paginateTransactions(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Transaction::query()
                ->where('user_id', $userId)
                ->where('type', TransactionsType::AFFILIATE)
                ->orderBy('time', 'DESC')
                ->paginate(4);
        }
    }


    private function getPartnerTransactions(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Transaction::query()
                ->where('user_id', $userId)
                ->where('type', TransactionsType::AFFILIATE)
                ->get();
        }
    }
}
