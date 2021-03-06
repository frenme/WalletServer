<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administration • Walletex</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>
    <link rel="stylesheet" href="/storage/dashboard/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/storage/enterprize/default-62cf2866e7172e5ec5d0.min.css">
    <link href="/storage/enterprize/005a668e11ef509f-components-f102420b2fc27896338f.min.css" rel="stylesheet">
    <link rel="icon" href="/storage/logo.svg" type="image/x-icon"/>

    <script defer="" src="/storage/enterprize/index-5997d458af078ba27727.min.js"></script>
    <script defer="" src="/storage/enterprize/default-d0a3252cecee280f6eeb.min.js"></script>
    <script type="application/json" id="enterprise-config">
        {"regions":{"world":{"label":"Global","title":"Global coverage, local expertise","center_country":"in","mobile_ecommerce":0.45,"banked_population":0.68,"cc_penetration":0.18,"payments_insight":"Accept payments from customers around the world and receive cardholder support in more than 135 countries. Take advantage of local Stripe acquiring in more than 30 markets to optimize acceptance rates, reduce costs, and eliminate FX/cross-border fees for customers.","credit_cards":[{"label":"American Express","icon_name":"amex","id":"amex"},{"label":"Visa","icon_name":"visa","id":"visa"},{"label":"Mastercard","icon_name":"mastercard","id":"mastercard"},{"label":"Discover Network","icon_name":"discover","id":"discover"},{"label":"Diners Club","icon_name":"diners","id":"diners"},{"label":"JCB","icon_name":"jcb","id":"jcb"},{"label":"China Union Pay","icon_name":"unionpay","id":"union-pay"}],"wallets":[{"label":"Alipay","icon_name":"alipay","id":"alipay"},{"label":"Apple Pay","icon_name":"applepay","id":"apple-pay"},{"label":"Google Pay","icon_name":"googlepay","id":"google-pay"},{"label":"WeChat Pay","icon_name":"wechat","id":"wechat-pay"}],"checkout_experience":[{"label":"ACH credit","icon_name":"ach","id":"ach-credit"},{"label":"ACH debit","icon_name":"ach","id":"ach-debit"},{"label":"SEPA Direct Debit","icon_name":"ach","id":"sepa-direct-debit"},{"label":"Visa Checkout","icon_name":"visacheckout","id":"visa-checkout"},{"label":"Masterpass by Mastercard","icon_name":"mastercard","id":"masterpass-by-mastercard"},{"label":"American Express Checkout","icon_name":"amex","id":"amex-checkout"}],"payment_methods":[{"label":"Bancontact","icon_name":"bancontact","id":"bancontact"},{"label":"EPS","icon_name":"eps","id":"eps"},{"label":"FPX","icon_name":"fpx","id":"fpx"},{"label":"giropay","icon_name":"giropay","id":"giropay"},{"label":"iDEAL","icon_name":"ideal","id":"ideal"},{"label":"Klarna","icon_name":"klarna","id":"klarna"},{"label":"Multibanco","icon_name":"multibanco","id":"multibanco"},{"label":"Przelewy24","icon_name":"p24","id":"p24"},{"label":"SOFORT","icon_name":"sofort","id":"sofort"}],"payment_split":[{"id":"card","value":0.41,"label":"Card"},{"id":"cash","value":0.09,"label":"Cash"},{"id":"bank-transfer","value":0.13,"label":"Bank transfer"},{"id":"e-wallet","value":0.3,"label":"E-wallet"},{"id":"other","value":0.07,"label":"Other"}]},"apac":{"label":"Asia-Pacific","title":"Asia-Pacific","center_country":"sg","payments_insight":"Approximately 50% of the world’s internet population lives in Asia. By 2023, retail e-commerce sales in APAC are projected to be greater than the rest of the world combined. Marketplaces are taking off in APAC too, with 58% of consumers saying they prefer using marketplaces for services like transportation, hospitality, and food delivery over booking these services directly. Stripe has a regional hub based out of Singapore and recently opened a private beta for Malaysian companies with more countries to follow later this year.","mobile_ecommerce":0.55,"banked_population":0.76,"cc_penetration":0.15,"payment_split":[{"id":"card","value":0.31,"label":"Card"},{"id":"cash","value":0.1,"label":"Cash"},{"id":"bank-transfer","value":0.13,"label":"Bank transfer"},{"id":"e-wallet","value":0.4,"label":"E-wallet"},{"id":"other","value":0.06,"label":"Other"}],"credit_card_split":[{"id":"visa","value":0.1,"label":"Visa"},{"id":"mastercard","value":0.06,"label":"Mastercard"},{"id":"amex","value":0.01,"label":"American Express"},{"id":"local","value":0.83,"label":"Local"},{"id":"other","value":0.01,"label":"Other"}]},"europe":{"label":"Europe","title":"Europe","center_country":"de","payments_insight":"There are 715,000 online businesses in Europe, and almost 300 million online shoppers. But only 16% of EU retail internet commerce is cross-border, presenting an opportunity for regional expansion. Earlier this year, Stripe launched in new countries across the region, seeing our first customers go live in Estonia, Greece, Lithuania, Latvia, Poland, Portugal, Slovakia, and Slovenia.","mobile_ecommerce":0.47,"banked_population":0.84,"cc_penetration":0.36,"payment_split":[{"id":"card","value":0.4,"label":"Card"},{"id":"cash","value":0.07,"label":"Cash"},{"id":"bank-transfer","value":0.22,"label":"Bank transfer"},{"id":"e-wallet","value":0.24,"label":"E-wallet"},{"id":"other","value":0.08,"label":"Other"}],"credit_card_split":[{"id":"visa","value":0.51,"label":"Visa"},{"id":"mastercard","value":0.27,"label":"Mastercard"},{"id":"amex","value":0.02,"label":"American Express"},{"id":"local","value":0.2,"label":"Local"}]},"north_america":{"label":"North America","title":"North America","center_country":"us","payments_insight":"Stripe has offices across the US and in Mexico, with more than 80% of Americans making a purchase from businesses on Stripe in the last year. The credit card is still the dominant payment method in North America, with \u003Ca href=\"https://www.shopify.com/enterprise/global-ecommerce-statistics\" class=\"common-Link\" target=\"_blank\"\u003E74% of consumers\u003C/a\u003E using cards as their preferred payment method. As North American businesses expand globally, localization is increasingly important, with \u003Ca href=\"https://www.shopify.com/enterprise/global-ecommerce-statistics\" class=\"common-Link\" target=\"_blank\"\u003E33% of online shoppers\u003C/a\u003E saying they will abandon a cart if the pricing is only in US dollars.","mobile_ecommerce":0.34,"banked_population":0.79,"cc_penetration":0.52,"payment_split":[{"id":"card","value":0.57,"label":"Card"},{"id":"cash","value":0.05,"label":"Cash"},{"id":"bank-transfer","value":0.08,"label":"Bank transfer"},{"id":"e-wallet","value":0.22,"label":"E-wallet"},{"id":"other","value":0.08,"label":"Other"}],"credit_card_split":[{"id":"visa","value":0.55,"label":"Visa"},{"id":"mastercard","value":0.24,"label":"Mastercard"},{"id":"amex","value":0.1,"label":"American Express"},{"id":"local","value":0.02,"label":"Local"},{"id":"other","value":0.09,"label":"Other"}]},"south_and_central_america":{"label":"South and Central America","title":"South and Central America","center_country":"pe","payments_insight":"E-commerce sales in South and Central America are projected to drastically increase in the coming years, with Colombia and Argentina being two of the three fastest-growing e-commerce markets in the world. Brazil is already a leader in e-commerce sales, with 66.4 million e-commerce users today, and it is expected to reach 95 million users by 2021.","mobile_ecommerce":0.27,"banked_population":0.62,"cc_penetration":0.24,"payment_split":[{"id":"card","value":0.62,"label":"Card"},{"id":"cash","value":0.21,"label":"Cash"},{"id":"bank-transfer","value":0.1,"label":"Bank transfer"},{"id":"e-wallet","value":0.06,"label":"E-wallet"},{"id":"other","value":0.01,"label":"Other"}],"credit_card_split":[{"id":"visa","value":0.42,"label":"Visa"},{"id":"mastercard","value":0.38,"label":"Mastercard"},{"id":"amex","value":0.02,"label":"American Express"},{"id":"local","value":0.17,"label":"Local"},{"id":"other","value":0.01,"label":"Other"}]}},"strings":{"mobile_ecommerce":"E-commerce completed on a mobile device","banked_population":"Banked population","cc_penetration":"Credit Card penetration"}}
    </script>
    <style>

    </style>

</head>

<body style="font-size:16px !important;padding-left:10px;padding-right:10px;margin:0;font-family: Arial">
<div align="center" style="font-size:25px;line-height:100px;display: flex">
    <div onclick="getInfo()" id="info" style="cursor:pointer;background:#2B71F4;flex:1;">
        INFO
    </div>
    <div onclick="getManage()" id="manage" style="opacity:0.5;cursor:pointer;background:#2B71F4;flex:1;">
        MANAGE
    </div>
</div>
<br>


<div style="display:none;" class="alert alert-success" role="alert">
    Success!
</div>

<div style="display:none;" class="alert alert-danger" role="alert">
    Something went wrong. Try it again!
</div>

<div style="display:none;" class="alert alert-warning" role="alert">
    Not found!
</div>


<div id="info-container">

    <div style="margin-top: 50px;">
        <h1>General</h1>
        <div style="overflow:scroll;">
            <table style="min-width: 1200px" class="table">
                <thead style="background: #222529; color:white;">
                <tr>
                    <th scope="col">Dynamics</th>
                    <th scope="col">Balance</th>
                    <th scope="col">Users</th>
                    <th scope="col">Active Users</th>
                    <th scope="col">Currency</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <?php
                        $startNowWeek = strtotime('last monday', strtotime('tomorrow'));

                        $lastWeekIncome = $transactions->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time', '>', $startNowWeek - 604800)->where('time', '<', $startNowWeek)->sum('amount_usd');
                        $nowWeekIncome = $transactions->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time', '>', $startNowWeek)->sum('amount_usd');
                        if (1.2 * $lastWeekIncome < $nowWeekIncome)
                            $lastWeekIncome = 0.8 * $nowWeekIncome;

                        try {
                            $p_t = $nowWeekIncome / $lastWeekIncome;

                            $color = ($p_t > 1) ? "green" : "red";

                            echo '<strong style="color:' . $color . ';">' . number_format($p_t, 2) . '</strong>';
                        } catch (Exception $ex) {
                        }
                        ?>
                    </td>
                    <td>BTC
                        <?php
                        $balance = $transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->btc) -
                            $transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->btc);
                        echo number_format($balance, 2);
                        ?> $
                    </td>
                    <td>Day Signs
                        {{ $users->where('sign_in_time', '>', strtotime("today", time()))->count() }}
                    </td>
                    <td>{{ $users->where('is_active', 1)->count() }}</td>
                    <td>{{ number_format(1/$currency->btc, 2) }} $</td>
                </tr>
                <tr>
                    <td></td>
                    <td>ETH
                        <?php
                        $balance = $transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->eth) -
                            $transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->eth);
                        echo number_format($balance, 2);
                        ?> $
                    </td>
                    <td>Week Signs
                        {{ $users->where('sign_in_time', '>', strtotime('last monday', strtotime('tomorrow')))->count() }}
                    </td>
                    <td></td>
                    <td>{{ number_format(1/$currency->eth, 2) }} $</td>
                </tr>
                <tr>
                    <td></td>
                    <td>LTC
                        <?php
                        $balance = $transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->ltc) -
                            $transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->ltc);
                        echo number_format($balance, 2);
                        ?> $
                    </td>
                    <td>Month Signs
                        {{ $users->where('sign_in_time', '>', strtotime(date('Y-m-01 00:00:00')))->count() }}
                    </td>
                    <td></td>
                    <td>{{ number_format(1/$currency->ltc, 2) }} $</td>
                </tr>
                <tr>
                    <td></td>
                    <td>DOGE
                        <?php
                        $balance = $transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->doge) -
                            $transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->doge);
                        echo number_format($balance, 2);
                        ?> $
                    </td>
                    <td>All Signs
                        {{ $users->count() }}
                    </td>
                    <td></td>
                    <td>{{ number_format(1/$currency->doge, 4) }} $</td>
                </tr>

                </tbody>
            </table>
        </div>
    </div>


    <div style="margin-top: 50px;">
        <h1>Income</h1>
        <div style="overflow:scroll;">
            <table style="min-width: 1200px" class="table">
                <thead style="background: #222529; color:white;">
                <tr>
                    <th scope="col">Crypto ID</th>
                    <th scope="col">Today</th>
                    <th scope="col">Week</th>
                    <th scope="col">Month</th>
                    <th scope="col">All</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <th scope="row">BTC</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">ETH</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">LTC</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">DOGE</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>


    <div style="margin-top: 50px;">
        <h1>Payouts</h1>
        <div style="overflow:scroll;">
            <table style="min-width: 1200px" class="table">
                <thead style="background: #222529; color:white;">
                <tr>
                    <th scope="col">Crypto ID</th>
                    <th scope="col">Today</th>
                    <th scope="col">Week</th>
                    <th scope="col">Month</th>
                    <th scope="col">All</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <th scope="row">BTC</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount'), 8) }}
                        BTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::BITCOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->btc), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">ETH</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount'), 8) }}
                        ETH
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::ETHEREUM)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->eth), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">LTC</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount'), 8) }}
                        LTC
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::LITECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->ltc), 2) }}
                        $)
                    </td>
                </tr>
                <tr>
                    <th scope="row">DOGE</th>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime("today", time()))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime('last monday', strtotime('tomorrow')))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->where('time','>', strtotime(date('Y-m-01 00:00:00')))->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                    <td>
                        {{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount'), 2) }}
                        DOGE
                        ({{ number_format($transactions->where('currency', \App\Http\Utils\CurrencyType::DOGECOIN)->where('type', \App\Http\Utils\TransactionsType::SEND)->sum('amount') * (1 / $currency->doge), 2) }}
                        $)
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>


    <div style="overflow: scroll; margin-top: 50px">
        <?php
        $recTransactions = $transactions->where('type', \App\Http\Utils\TransactionsType::RECEIVED)->take(15);
        $sendTransactions = $transactions->where('type', \App\Http\Utils\TransactionsType::SEND)->take(15);
        ?>
        <div style="min-width:1200px;display:flex;">
            <div style="flex:1;">
                <h1>Last Incomes</h1>
                <div style="overflow:scroll;">
                    <table class="table  table-striped">
                        <thead style="background: #222529; color:white;">
                        <tr>
                            <th scope="col">User ID</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Date</th>
                        </tr>
                        </thead>

                        <tbody>

                        @foreach($recTransactions as $transaction)
                            <tr>
                                <td>
                                    <a href="{{ route('admin') }}/?user_id={{ $transaction->user_id }}">{{ $transaction->user_id }}</a>
                                </td>
                                <td>+ {{ number_format($transaction->amount, 8, '.', '') }}
                                    @switch($transaction->currency)
                                        @case(1) BTC @break
                                        @case(2) ETH @break
                                        @case(3) LTC @break
                                        @case(4) DOGE @break
                                    @endswitch
                                    ({{ number_format($transaction->amount_usd, 2) }} $)
                                </td>
                                <td>{{ date("F j @H:i", $transaction->time) }}</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <div style=" margin-left:50px;flex:1;">
                <h1>Last Payouts</h1>
                <div style="overflow:scroll;">
                    <table class="table  table-striped">
                        <thead style="background: #222529; color:white;">
                        <tr>
                            <th scope="col">User</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Date</th>
                        </tr>
                        </thead>
                        <tbody>


                        @foreach($sendTransactions as $transaction)
                            <tr>
                                <td>
                                    <a href="{{ route('admin') }}/?user_id={{ $transaction->user_id }}">{{ $transaction->user_id }}</a>
                                </td>
                                <td>- {{ number_format($transaction->amount, 8, '.', '') }}
                                    @switch($transaction->currency)
                                        @case(1) BTC @break
                                        @case(2) ETH @break
                                        @case(3) LTC @break
                                        @case(4) DOGE @break
                                    @endswitch
                                    ({{ number_format($transaction->amount_usd, 2) }} $)
                                </td>
                                <td>{{ date("F j @H:i", $transaction->time) }}</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>


</div>


<div style="display: none" id="manage-container">

    <div class="row" style="margin-top: 50px">
        <div class="col-md-3">
            <h3>Get User</h3>
            <div>
                <form id="get-user-form">
                    <div class="form-group">
                        <input class="form-control" placeholder="Phone or E-mail" name="phone_email">
                    </div>
                    <br>
                    <input type="submit" value="Get" class="btn btn-primary">
                </form>
            </div>

            <form style="display:none;" id="put-user-form">
                @csrf
                <div class="form-group">
                    <a id="check-wallet" href="#">Check Wallet</a>
                </div>
                <br>

                <div class="form-group">
                    <a onclick="" id="check-auth" href="#">Check Auth History</a>
                </div>
                <br>

                <div class="form-group">
                    <label for="user-id">User ID</label>
                    <input readonly class="form-control" id="user-id" name="user_id">
                </div>
                <br>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input class="form-control" id="phone" name="phone">
                </div>
                <br>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input class="form-control" id="email" name="email">
                </div>
                <br>

                <div class="form-group">
                    <label>Percent for Day</label>
                    <input class="form-control" id="percent" name="percent">
                </div>
                <br>

                <div class="form-group">
                    <label>Wallet Status</label>
                    <input class="form-control" id="wallet-status" name="wallet_status">
                </div>
                <br>

                <div class="form-group">
                    <label for="is-confirm-payment">Is confirm payment?</label>
                    <input class="form-control" id="is-confirm-payment" name="is_confirm_payment_email">
                </div>
                <br>

                <div class="form-group">
                    <label for="is-2fa">Is 2FA?</label>
                    <input class="form-control" id="is-2fa" name="is_2fa">
                </div>
                <br>

                <div class="form-group">
                    <label for="is-notifications">Is notifications?</label>
                    <input class="form-control" id="is-notifications" name="is_notifications">
                </div>
                <br>

                <div class="form-group">
                    <label for="first-name">First name</label>
                    <input class="form-control" id="first-name" name="first_name">
                </div>
                <br>

                <div class="form-group">
                    <label for="last-name">Last name</label>
                    <input class="form-control" id="last-name" name="last_name">
                </div>
                <br>


                <div class="form-group">
                    <label for="google">Google</label>
                    <input class="form-control" id="google" name="google">
                </div>
                <br>

                <div class="form-group">
                    <label for="facebook">Facebook</label>
                    <input class="form-control" id="facebook" name="facebook">
                </div>
                <br>

                <div class="form-group">
                    <label for="telegram">Telegram</label>
                    <input class="form-control" id="telegram" name="telegram">
                </div>
                <br>

                <div class="form-group">
                    <label for="is-ban">Is ban?</label>
                    <input class="form-control" id="is-ban" name="is_ban">
                </div>
                <br>

                <div class="form-group">
                    <a id="refer1-id-link" href="#" target="_blank">Refer ID L1</a>
                    <input class="form-control" id="refer1-id" name="refer1_id">
                </div>
                <br>

                <div class="form-group">
                    <a id="refer2-id-link" href="#" target="_blank">Refer ID L2</a>
                    <input class="form-control" id="refer2-id" name="refer2_id">
                </div>
                <br>

                <div class="form-group">
                    <a id="refer3-id-link" href="#" target="_blank">Refer ID L3</a>
                    <input class="form-control" id="refer3-id" name="refer3_id">
                </div>
                <br>


                <input type="submit" value="Update" class="btn btn-secondary">
            </form>

            <br><br>
        </div>


        <div class="col-md-3">
            <h3>Get Wallet</h3>
            <div>
                <form id="get-wallet-form">
                    <div class="form-group">
                        <input class="form-control" placeholder="Phone or E-mail" name="phone_email">
                    </div>
                    <br>
                    <input type="submit" value="Get" class="btn btn-primary">
                </form>
            </div>

            <form style="display:none;" id="put-wallet-form">
                @csrf
                <div class="form-group">
                    <a id="check-user" href="#">Check User</a>
                </div>
                <br>

                <div class="form-group">
                    <label>Wallet ID</label>
                    <input readonly class="form-control" id="wallet-id" name="wallet_id">
                </div>
                <br>

                <div class="form-group">
                    <label>BTC</label>
                    <input class="form-control" id="btc-bal" name="btc_bal">
                </div>
                <br>

                <div class="form-group">
                    <label>ETH</label>
                    <input class="form-control" id="eth-bal" name="eth_bal">
                </div>
                <br>

                <div class="form-group">
                    <labe>LTC</labe>
                    <input class="form-control" id="ltc-bal" name="ltc_bal">
                </div>
                <br>

                <div class="form-group">
                    <label>DOGE</label>
                    <input class="form-control" id="doge-bal" name="doge_bal">
                </div>
                <br>

                <div class="form-group">
                    <label>BTC Timestamp</label>
                    <input class="form-control" id="btc-time" name="btc_time">
                </div>
                <br>

                <div class="form-group">
                    <label>ETH Timestamp</label>
                    <input class="form-control" id="eth-time" name="eth_time">
                </div>
                <br>

                <div class="form-group">
                    <label>LTC Timestamp</label>
                    <input class="form-control" id="ltc-time" name="ltc_time">
                </div>
                <br>


                <div class="form-group">
                    <label>DOGE Timestamp</label>
                    <input class="form-control" id="doge-time" name="doge_time">
                </div>
                <br>

                <div class="form-group">
                    <label>BTC Wallet</label>
                    <input class="form-control" id="btc-wallet" name="btc_wallet">
                </div>
                <br>

                <div class="form-group">
                    <label>ETH Wallet</label>
                    <input class="form-control" id="eth-wallet" name="eth_wallet">
                </div>
                <br>

                <div class="form-group">
                    <label>LTC Wallet</label>
                    <input class="form-control" id="ltc-wallet" name="ltc_wallet">
                </div>
                <br>

                <div class="form-group">
                    <label>DOGE Wallet</label>
                    <input class="form-control" id="doge-wallet" name="doge_wallet">
                </div>
                <br>


                <input type="submit" value="Update" class="btn btn-secondary">
            </form>

            <br><br>
        </div>


        <div class="col-md-3">
            <h3>Create Transaction</h3>
            <div>
                <form id="create-transaction-form">
                    @csrf
                    <div class="form-group">
                        <input class="form-control" placeholder="User ID" name="user_id">
                    </div>
                    <br>

                    <div class="form-group">
                        <label>Select Type of Transaction</label>
                        <select class="form-control" name="type">
                            <option value="1">Received</option>
                            {{--                            <option value="3">Send</option>--}}
                            {{--                            <option value="4">Airdrop Bonus</option>--}}
                        </select>
                    </div>
                    <br>

                    <div class="form-group">
                        <label>Select Currency</label>
                        <select class="form-control" name="currency">
                            <option value="1">Bitcoin</option>
                            <option value="2">Ethereum</option>
                            <option value="3">Litecoin</option>
                            <option value="4">Dogecoin</option>
                        </select>
                    </div>
                    <br>


                    <div class="form-group">
                        <label>Amount in USD</label>
                        <input class="form-control" placeholder="100 USD" name="amount_usd">
                    </div>
                    <br>

                    <input type="submit" value="Create" class="btn btn-primary">
                </form>
            </div>

            <br><br>
        </div>


        <div class="col-md-3">
            <h3>Get User's transactions</h3>
            <div>
                <form id="get-transactions-form">
                    <div class="form-group">
                        <input class="form-control" placeholder="Phone or E-mail" name="phone_email">
                    </div>
                    <br>

                    <div class="form-group">
                        <label>Select Type of Transaction</label>
                        <select class="form-control" name="type">
                            <option value="1">Received</option>
                            <option value="2">Daily Profit</option>
                            <option value="3">Send</option>
                            <option value="4">Airdrop Bonus</option>
                            <option value="5">Affiliate Income</option>
                        </select>
                    </div>
                    <br>

                    <input type="submit" value="Get" class="btn btn-primary">
                </form>


                <table id="transactions-table" style="display:none;" class="table table-striped">
                    <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Hash</th>
                        <th scope="col">Action</th>
                    </tr>
                    </thead>

                    <tbody id="transactions-table-body">


                    </tbody>
                </table>

            </div>

            <br><br>
        </div>


    </div>

    <div class="row" style="margin-top: 50px">
        <div class="col-md-3">
            <h3>Create Notification</h3>
            <div>
                <form id="create-notification-form">
                    @csrf
                    <div class="form-group">
                        <small class="form-text text-muted">If empty then notification for all</small>
                        <input class="form-control" placeholder="Phone or E-mail" name="phone_email">
                    </div>
                    <br>

                    <div class="form-group">
                        <input class="form-control" placeholder="Title" name="title">
                    </div>
                    <br>

                    <div class="form-group">
                        <input class="form-control" placeholder="Content" name="content">
                    </div>
                    <br>

                    <input type="submit" value="Send" class="btn btn-primary">
                </form>
            </div>

            <br><br>
        </div>

        @if ($tickets->count() > 0)
            <div class="col-md-3">
                <h3>Support Tickets</h3>
                <div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col">Subject</th>
                            <th scope="col">Created Date</th>
                        </tr>
                        </thead>
                        <tbody>


                        @foreach($tickets as $ticket)
                            <tr style="cursor:pointer;" id="ticket_{{ $ticket->id }}"
                                onclick="getDetailSupportTicket(this)">
                                <td>{{ $ticket->subject }}</td>
                                <td>{{ date("F j @g:iA", $ticket->time) }}</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>

                <br><br>
            </div>
        @endif

        @if ($identifications->count() > 0)
            <div class="col-md-3">
                <h3>Identification Requests</h3>
                <div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col">User ID</th>
                            <th scope="col">For</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($identifications as $identification)
                            <tr style="cursor:pointer;" id="identification_{{ $identification->id }}"
                                onclick="getDetailIdentification(this)">
                                <td>
                                    <a href="{{ route('admin') }}/?user_id={{ $identification->user_id }}">{{ $identification->user_id }}</a>
                                </td>
                                <td>L{{ $identification->new_status }}</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>

                <br><br>
            </div>
        @endif


        @if ($callbacks->count() > 0)
            <div class="col-md-3">
                <h3>Error Systems</h3>
                <div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Content</th>
                            <th scope="col">Date</th>
                            <th scope="col"></th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($callbacks as $callback)
                            <tr>
                                <td>{{ $callback->name }}</td>
                                <td>{{ $callback->content }}</td>
                                <td>{{ $callback->created_at }}</td>
                                <td style="cursor:pointer;" onclick="deleteCallback({{ $callback->id }})">Delete</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>

                <br><br>
            </div>
        @endif

    </div>
</div>


<script>
    var type = window.location.hash.substr(1);

    if (type == "info") getInfo()
    else if (type == "manage") getManage()

    function getInfo() {
        location.replace("{{ route('admin') }}/#info");

        $("#info").css("opacity", 1);
        $("#manage").css("opacity", 0.5);

        $("#info-container").css("display", "block");
        $("#manage-container").css("display", "none");
    }


    function getManage() {
        location.replace("#manage");

        $("#info").css("opacity", 0.5);
        $("#manage").css("opacity", 1);

        $("#info-container").css("display", "none");
        $("#manage-container").css("display", "block");
    }

    //GET User
    $(function () {
        $('#get-user-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "GET",
                data: data,
                url: "{{ route('admin-get-user') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    printUserData(result);
                },
                error: function (data, statusText, xhr) {
                    if (xhr.status = 404) {
                        $(".alert-warning").css("display", "block");
                    }

                    location.replace("#manage");
                }
            });
        });
    });

    //Print User Data
    function printUserData(result) {
        resetAlerts();
        getManage();

        $("#get-user-form").css("display", "none");
        $("#put-user-form").css("display", "block");

        $("#check-wallet").attr("href", "{{ route('admin') }}/?wallet_id=" + result.wallet.id + "");
        $("#check-auth").attr("onclick", "getAuthHistory(" + result.id + ")");
        $("#user-id").val(result.id);
        $("#phone").val(result.phone);
        $("#email").val(result.email);
        $("#percent").val(result.percent);
        $("#wallet-status").val(result.wallet_status);
        $("#is-confirm-payment").val(result.is_confirm_payment_email);
        $("#is-2fa").val(result.is_2fa);
        $("#is-notifications").val(result.is_notifications);
        $("#first-name").val(result.first_name);
        $("#last-name").val(result.last_name);
        $("#google").val(result.google);
        $("#facebook").val(result.facebook);
        $("#telegram").val(result.telegram);
        $("#is-ban").val(result.is_ban);

        $("#refer1-id").val(result.refer1_id);
        $("#refer2-id").val(result.refer2_id);
        $("#refer3-id").val(result.refer3_id);
        $("#refer1-id-link").attr("href", "{{ route('admin') }}/?user_id=" + result.refer1_id);
        $("#refer2-id-link").attr("href", "{{ route('admin') }}?user_id=" + result.refer2_id);
        $("#refer3-id-link").attr("href", "{{ route('admin') }}/?user_id=" + result.refer3_id);
    }

    //PUT User
    $(function () {
        $('#put-user-form').submit(function (e) {
            resetAlerts();
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "PUT",
                data: data,
                url: "{{ route('admin-put-user') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    $("#get-user-form").css("display", "block");
                    $("#put-user-form").css("display", "none");

                    $(".alert-success").css("display", "block")

                    location.replace("#manage");
                },
                error: function (result) {
                    $("#get-user-form").css("display", "block");
                    $("#put-user-form").css("display", "none");

                    $(".alert-danger").css("display", "block")

                    location.replace("#manage");
                }
            });
        });
    });

    //GET Wallet
    $(function () {
        $('#get-wallet-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "GET",
                data: data,
                url: "{{ route('admin-get-wallet') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    printWalletData(result)
                },
                error: function (data, statusText, xhr) {
                    if (xhr.status = 404) {
                        $(".alert-warning").css("display", "block");
                    }

                    location.replace("#manage");
                }
            });
        });
    });

    //Print Wallet Data
    function printWalletData(result) {
        resetAlerts();
        getManage();

        $("#get-wallet-form").css("display", "none");
        $("#put-wallet-form").css("display", "block");

        $("#check-user").attr("href", "{{ route('admin') }}/?user_id=" + result.user_id + "");
        $("#wallet-id").val(result.id);
        $("#btc-bal").val(result.btc_bal);
        $("#eth-bal").val(result.eth_bal);
        $("#ltc-bal").val(result.ltc_bal);
        $("#doge-bal").val(result.doge_bal);
        $("#btc-time").val(result.btc_time);
        $("#eth-time").val(result.eth_time);
        $("#ltc-time").val(result.ltc_time);
        $("#doge-time").val(result.doge_time);
        $("#btc-wallet").val(result.btc_wallet);
        $("#doge-wallet").val(result.eth_wallet);
        $("#ltc-wallet").val(result.ltc_wallet);
        $("#doge-wallet").val(result.doge_wallet);
    }

    //PUT Wallet
    $(function () {
        $('#put-wallet-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "PUT",
                data: data,
                url: "{{ route('admin-put-wallet') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    $("#get-wallet-form").css("display", "block");
                    $("#put-wallet-form").css("display", "none");

                    $(".alert-success").css("display", "block")

                    location.replace("#manage");
                },
                error: function (result) {
                    $("#get-wallet-form").css("display", "block");
                    $("#put-wallet-form").css("display", "none");

                    $(".alert-danger").css("display", "block")

                    location.replace("#manage");
                }
            });
        });
    });

    //CREATE Transaction
    $(function () {
        $('#create-transaction-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "POST",
                data: data,
                url: "{{ route('admin-create-transaction') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    $(".alert-success").css("display", "block")
                    location.replace("#manage");
                },
                error: function (result) {
                    $(".alert-danger").css("display", "block")
                    location.replace("#manage");
                }
            });
        });
    });

    //GET Transactions
    $(function () {
        $('#get-transactions-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "GET",
                data: data,
                url: "{{ route('admin-get-transactions') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    if (result.length == 0) {
                        $(".alert-warning").css("display", "block")
                    } else {
                        $("#transactions-table").css("display", "table");
                        $("#get-transactions-form").css("display", "none");

                        result.forEach(
                            function event(transaction) {
                                var time = new Date(transaction.time * 1000).toISOString().replace(/T/, ' ').replace(/\..+/, '');
                                var currencyString = "";
                                switch (transaction.currency) {
                                    case 1 : {
                                        currencyString = "BTC";
                                        break;
                                    }

                                    case 2 : {
                                        currencyString = "ETH";
                                        break;
                                    }

                                    case 3 : {
                                        currencyString = "LTC";
                                        break;
                                    }

                                    case 4 : {
                                        currencyString = "DOGE";
                                        break;
                                    }
                                }


                                $("#transactions-table-body").append("<tr id='tr_" + transaction.id + "'>\n" +
                                    "                        <td>" + time + "</td>\n" +
                                    "                        <td>" + transaction.amount + " " + currencyString + "</td>\n" +
                                    "                        <td><a href='https://blockchair.com/search?q=" + transaction.payment_code + "' target='_blank'>Link</a></td>\n" +
                                    "                        <td>" +
                                    "<input onclick='deleteTransaction(this)' id='tb_" + transaction.id + "' type='submit' value='Delete' class='btn btn-warning'>" +
                                    "</td>\n" +
                                    "                    </tr>");

                            }
                        );
                    }

                },
                error: function (result) {
                    $(".alert-warning").css("display", "block")
                    location.replace("#manage");
                }
            });
        });
    });

    //DELETE Transaction
    function deleteTransaction(transaction) {
        var id = transaction.id.split('_')[1];
        resetAlerts();

        $.ajax({
            type: "DELETE",
            data: {
                "_token": "{{ csrf_token() }}",
                "transaction_id": id
            },
            url: "{{ route('admin-delete-transaction') }}",
            beforeSend: function (result) {

            },
            success: function (result) {
                $("#tr_" + id).css("display", "none");
            },
            error: function (result) {
                $(".alert-danger").css("display", "block")
                location.replace("#manage");
            }
        });
    }

    //CREATE Notification
    $(function () {
        $('#create-notification-form').submit(function (e) {
            resetAlerts()
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                type: "POST",
                data: data,
                url: "{{ route('admin-create-notification') }}",
                beforeSend: function (result) {

                },
                success: function (result) {
                    $(".alert-success").css("display", "block")
                    location.replace("#manage");
                },
                error: function (result) {
                    $(".alert-danger").css("display", "block")
                    location.replace("#manage");
                }
            });
        });
    });


    //DELETE Callbacks
    function deleteCallback(callbackId) {
        $.ajax({
            type: "DELETE",
            url: "{{ route('admin') }}/callbacks/" + callbackId,
            data: {
                "_token": "{{ csrf_token() }}"
            },
            success: function (result) {
                location.reload()
            },
            error: function (result) {
                $(".alert-danger").css("display", "block")
                location.replace("#manage");
            }
        });
    }


    function resetAlerts() {
        $(".alert-success").css("display", "none");
        $(".alert-warning").css("display", "none");
        $(".alert-danger").css("display", "none");
    }
</script>


<script>
    function getDetailSupportTicket(ticket) {
        var idTicket = ticket.id.split('_')[1];

        $.ajax({
            type: 'GET',
            url: "{{ route('admin') }}/support/tickets/" + idTicket + '/messages',
            beforeSend: function (result) {

            },
            success: function (result) {

                $("#detail-support-ticket-container").html(result);


                setTimeout(function () {
                    $("#open-detail-support-ticket").click();
                }, 0);

            },
            error: function (result) {
                $(".alert-danger").css("display", "block")
                location.replace("#manage");
            }
        });
    }

    function getDetailIdentification(identification) {
        var idIdentification = identification.id.split('_')[1];

        $.ajax({
            type: 'GET',
            url: "{{ route('admin') }}/identifications/" + idIdentification,
            beforeSend: function (result) {

            },
            success: function (result) {
                $("#detail-identification-container").html(result);


                setTimeout(function () {
                    $("#open-detail-identification").click();
                }, 0);

            },
            error: function (result) {
                $(".alert-danger").css("display", "block")
                location.replace("#manage");
            }
        });
    }


    function getAuthHistory(user_id) {
        resetAlerts();

        $.ajax({
            type: 'GET',
            url: "{{ route('admin') }}/auth-history/" + user_id,
            beforeSend: function (result) {

            },
            success: function (result) {
                $("#auth-history-container").html(result);

                setTimeout(function () {
                    $("#open-auth-history").click();
                }, 0);

            },
            error: function (result) {
                $(".alert-danger").css("display", "block")
                location.replace("#manage");
            }
        });
    }
</script>


<div id="auth-history-container"></div>

<div id="detail-support-ticket-container"></div>

<div id="detail-identification-container"></div>


<?php
if (isset($_GET['user_id'])) {
    $user = \App\Models\User::query()->where('id', $_GET['user_id'])->with('wallet')->first();

    echo "
        <script>
            var u = " . json_encode($user) . ";
            printUserData(u);
        </script>
        ";
}

if (isset($_GET['wallet_id'])) {
    $wallet = \App\Models\Wallet::query()->where('id', $_GET['wallet_id'])->first();

    echo "
        <script>
            var u = " . json_encode($wallet) . ";
            printWalletData(u);
        </script>
        ";
}
?>

</body>
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW"
        crossorigin="anonymous"></script>
</html>
