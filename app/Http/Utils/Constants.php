<?php

namespace App\Http\Utils;

abstract class Constants
{
    const BASE_URL = "https://walletex.org";

    //for input crypto
    const BTC_WALLET = '1BvZpBUHDsJwcLdPoqQXhvzK2Vyc44b2LL';
    const ETH_WALLET = '0x0fa7c97e3561f47f8b09740981a824c039b40b2c';
    const LTC_WALLET = 'LREu8jKeaLy6REh7n15NkjWFCWEbwpYyUW';
    const DOGE_WALLET = 'DFecBX17Z2kxCg3wvNtuMCiVNpnGWNjBX3';

    //referral system
    const REF_L1 = 0.2;
    const REF_L2 = 0.15;
    const REF_L3 = 0.1;

    //FEE in usd
    const REGULAR_FEE = 3;
    const PRIORITY_FEE = 7;

    //for withdrawal
    const MIN_PAYOUT = 1;

    //LIMITS
    const KEPT_IN_WALLET_L1 = 2000;
    const KEPT_IN_WALLET_L2 = 30000;
    const KEPT_IN_WALLET_L3 = 250000;

    const SINGLE_PAYMENT_L1 = 1000;
    const SINGLE_PAYMENT_L2 = 5000;
    const SINGLE_PAYMENT_L3 = 25000;

    const MONTHLY_PAYMENTS_L1 = 5000;
    const MONTHLY_PAYMENTS_L2 = 50000;
    const MONTHLY_PAYMENTS_L3 = 100000;

    //Coinpayments API
    const COINPAY_URL = 'https://www.coinpayments.net/api.php';
    const MERCHANT_ID = '3ee2d7f50bfe23012f36f3de18cab978';
    const COINPAY_PUBLIC_KEY = '1dc41ab109675f2f4aa0427619f23c77068fa5aeeca274f1a182b747ee4c2311';
    const COINPAY_PRIVATE_KEY = '45131BdfE2A8A1e535bb64D8a6aFC9a7c2f431b8bd8861a2fb989A8b6C30b690';

    const ETHERAPI_KEY = "5b8cab9787-96199c102c-a5873d9cf5-8624f1be42";

    //Block.io API
    const BITCOIN_KEY = "c0af-979c-812e-65c3";
    const LITECOIN_KEY = "1db4-7ca2-4b14-e3fd";
    const DOGECOIN_KEY = "3a81-b0f2-662b-e130";
    const PIN_CODE = "498249824982";
}
