<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use Illuminate\Http\Request;

class AirdropController extends Controller
{

    public function getAirdropView(DashboardRequest $req)
    {
        return view('dashboard.airdrop');
    }


}
