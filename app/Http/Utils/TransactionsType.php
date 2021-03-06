<?php

namespace App\Http\Utils;

abstract class TransactionsType
{
    const RECEIVED = 1;
    const DAILY_PROFIT = 2;
    const SEND = 3;
    const AIRDROP = 4;
    const AFFILIATE = 5;
}
