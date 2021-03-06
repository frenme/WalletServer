<img style="display: none" width="100px" src="/storage/logo.svg"/>
<style>
    .Request-button-icon{
        transition: 0.3s;
    }

    .Request-button-text{
        transition: 0.3s;
    }

    .Request-button-icon:hover{
        margin-top: 4px;
    }

    .Send-button-icon{
        transition: 0.3s;
    }

    .Send-button-text{
        transition: 0.3s;
    }

</style>

<style>
    .Selected-left-block {
        background: rgb(103, 118, 222) !important;
        color: white !important;
        box-shadow:0 0 20px rgba(103, 118, 222,0.8) !important;
    }

    .Unselected-left-block {
        background: white !important;
        color: black !important;
        box-shadow:0 0 20px rgba(0,0,0,0.1);
    }

</style>

<script defer="" src="/storage/dashboard/popup-controller.js"></script>
<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

@if($user->wallet_status != \App\Http\Utils\WalletStatusType::IDENTIFIED)

<div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.1);margin-left: 20px; margin-right: 20px; margin-bottom: 20px"
     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
    <div>
        <div
            class="db-StripeBackgroundHeader db-OnboardingTaskListHeader Box-root Padding-all--20 Flex-flex Flex-direction--row">
            <div id="stripes-hide"
                role="presentation"
                class="db-StripeGrid db-StripeBackgroundHeader-bg">
                <div
                    class="db-StripeGrid-stripeContainer">
                    <div
                        class="db-StripeGrid-grid">
                        <div
                            style="background-color: rgb(103, 118, 222); grid-area: 2 / 9 / auto / span 2;"></div>
                        <div
                            style="background-color: rgb(245, 251, 255); grid-area: 3 / 11 / auto / span 1;"></div>
                        <div
                            class="db-StripeBackgroundHeader-leftmostStripe"
                            style="box-shadow: rgb(227, 232, 238) 0px 0px 0px 2px inset; grid-area: 5 / 10 / auto / span 2;"></div>
                        <div
                            style="background-color: rgb(215, 236, 255); grid-area: 6 / 12 / auto / span 1;"></div>
                    </div>
                </div>
            </div>
            <div style="display : flex;align-items : center;">
                <div style="margin-right: 15px;font-size:30px;color:#f79316;">
                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                </div>
            </div>

            <span style="cursor:pointer;" onclick="getIdentificationView()" >
               <span
                   class="Text-color--dark Text-fontSize--20 Text-fontWeight--regular Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline">
                   <span>Finish Identification</span>
                   <div style="font-size:15px; opacity:0.5;">Once you finish and get approved, start full work with us.</div>
               </span>
            </span>
        </div>
    </div>
</div>
@endif

<div
    data-auto-transform-content="true"
    style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
    <div>
        <div
            class="db-CardlessUIPageWrapper Box-root Padding-horizontal--20"
            style="overflow-x: auto;">
            <div
                class="Box-root Padding-bottom--20">
                <div
                    class="Card-root Card--radius--all Section Box-root Box-background--white"
                    style="overflow: visible;">
                    <div
                        class="ContentHeader Box-root Box-background--white Box-divider--light-bottom-0 Padding-horizontal--0 Padding-vertical--16 Flex-flex Flex-direction--column">
                        <div
                            class="Box-root Flex-flex Flex-direction--row Flex-justifyContent--spaceBetween">
                            <div
                                class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--center"
                                style="flex: 1 1 auto;"><span
                                    class="ContentHeader-title Text-color--dark Text-fontSize--20 Text-fontWeight--regular Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span
                                        class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Balance overview</span></span></span></div>
                        </div>

                        <?php
                        $btc_bal = number_format(floor($user->wallet->btc_bal * 100000000) / 100000000, 8, '.', '');
                        $eth_bal = number_format(floor($user->wallet->eth_bal * 100000000) / 100000000, 8, '.', '');
                        $ltc_bal = number_format(floor($user->wallet->ltc_bal * 100000000) / 100000000, 8, '.', '');
                        $doge_bal = number_format(floor($user->wallet->doge_bal * 100000000) / 100000000, 8, '.', '');

                        $btc_currency = $currency->btc;
                        $eth_currency = $currency->eth;
                        $ltc_currency = $currency->ltc;
                        $doge_currency = $currency->doge;

                        $btc_usd_bal = ($btc_bal * (1/$btc_currency));
                        $eth_usd_bal = ($eth_bal * (1/$eth_currency));
                        $ltc_usd_bal = ($ltc_bal * (1/$ltc_currency));
                        $doge_usd_bal = ($doge_bal * (1/$doge_currency));

                        $total_capital = $btc_usd_bal + $eth_usd_bal + $ltc_usd_bal + $doge_usd_bal;
                        ?>

                        <script>
                            var btc_balance = {{ $btc_bal }};
                            var eth_balance = {{ $eth_bal }};
                            var ltc_balance = {{ $ltc_bal }};
                            var doge_balance = {{ $doge_bal }};

                            var percent = {{ $user->percent }};
                            var now_time = {{ time() }};

                            var btc_first_add = {{ $user->wallet->btc_first_add }};
                            var eth_first_add = {{ $user->wallet->eth_first_add }};
                            var ltc_first_add = {{ $user->wallet->ltc_first_add }};
                            var doge_first_add = {{ $user->wallet->doge_first_add }};

                            controlRightViewInfo(1);

                            function controlRightViewInfo(crypto_id) {
                                var amount_rise = null;
                                var crypto_string = null;
                                var calc_percent = null;

                                switch(crypto_id) {
                                    case 1 : {
                                        $("#active-crypto-balance-img").attr("src", "/storage/dashboard/btc-color.svg");
                                        $("#active-crypto-balance-title").html("Bitcoin (BTC)");
                                        $("#active-crypto-balance").html( "{{ number_format(floor($btc_bal * 100000000) / 100000000, 8, '.', '') }}" + " BTC" );

                                        crypto_string = "BTC";
                                        if (btc_balance > {{ $btc_currency }} && (now_time - btc_first_add) > 86400) {
                                            amount_rise = btc_balance * (percent / 100);
                                            calc_percent = percent;
                                        }

                                        break;
                                    }

                                    case 2 : {
                                        $("#active-crypto-balance-img").attr("src", "/storage/dashboard/eth-color.svg");
                                        $("#active-crypto-balance-title").html("Ethereum (ETH)");
                                        $("#active-crypto-balance").html( "{{ number_format(floor($eth_bal * 100000000) / 100000000, 8, '.', '') }}" + " ETH" );

                                        crypto_string = "ETH";
                                        if (eth_balance > {{ $eth_currency }} && (now_time - eth_first_add) > 86400) {
                                            amount_rise = eth_balance * (percent / 100);
                                            calc_percent = percent;
                                        }

                                        break;
                                    }

                                    case 3 : {
                                        $("#active-crypto-balance-img").attr("src", "/storage/dashboard/ltc-color.svg");
                                        $("#active-crypto-balance-title").html("Litcoin (LTC)");
                                        $("#active-crypto-balance").html( "{{ number_format(floor($ltc_bal * 100000000) / 100000000, 8, '.', '') }}" + " LTC" );

                                        crypto_string = "LTC";
                                        if (ltc_balance > {{ $ltc_currency }} && (now_time - ltc_first_add) > 86400) {
                                            amount_rise = ltc_balance * (percent / 100);
                                            calc_percent = percent;
                                        }

                                        break;
                                    }

                                    case 4 : {
                                        $("#active-crypto-balance-img").attr("src", "/storage/dashboard/doge-color.svg");
                                        $("#active-crypto-balance-title").html("Dogecoin (DOGE)");
                                        if ({{ number_format(floor($doge_bal * 100000000) / 100000000, 8, '.', '') }} > 0) {
                                            $("#active-crypto-balance").html( "{{ number_format(floor($doge_bal * 100000000) / 100000000, 4, '.', '') }}" + " DOGE" );
                                        } else {
                                            $("#active-crypto-balance").html( "{{ number_format(floor($doge_bal * 100000000) / 100000000, 8, '.', '') }}" + " DOGE" );
                                        }

                                        crypto_string = "DOGE";
                                        if (doge_balance > {{ $doge_currency }} && (now_time - doge_first_add) > 86400) {
                                            amount_rise = doge_balance * (percent / 100);
                                            calc_percent = percent;
                                        }

                                        break;
                                    }
                                }

                                if (amount_rise == null) {
                                    $("#active-crypto-balance-percent").html('<span style="opacity: 0.5">0.0% (0.0000000000 '+ crypto_string +')</span> <span style="opacity:0.5;color:black; font-weight:400;">for today</span>');
                                } else {
                                    $("#active-crypto-balance-percent").html('<span style="color:forestgreen;">'+ calc_percent +'% ('+ amount_rise.toFixed(10) +' '+ crypto_string +')</span> <span style="opacity:0.5;color:black; font-weight:400;">for today</span>');
                                }

                            }
                        </script>

                        <div style="margin-top:15px;">
                            <div style="line-height:40px;padding:0;display:flex;" class="col-md-4">
                                <span style="flex:1;font-weight:500;opacity:0.5;font-size: 20px; ">Total Balance</span>
                                <span style="font-weight:600;font-size: 25px; "><i class="fa fa-dollar" aria-hidden="true"></i> {{ number_format((float)$total_capital, 2) }}</span>
                            </div>
                        </div><br>

                    </div>




                    <div style="margin-bottom:20px;padding: 0" class="col-md-4">
                        <div style="" class="ContentBlock Box-root Box-background--white">
                            <div>
                                <div id="btc-left-block"
                                     style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);cursor:pointer; display: flex; margin-top: 0px;padding: 15px"
                                     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                    <div style="flex:2;">
                                        <div
                                            style="font-weight:500;font-size:17px; opacity:0.5;">BTC Balance</div>

                                        <div
                                            style="margin-top:10px;font-weight: 600; font-size:25px;"><i
                                                class="fa fa-usd" aria-hidden="true"></i> {{ number_format((float)$btc_usd_bal, 2) }}</div>

                                        <div
                                            style="font-weight:500;margin-top:2px;font-size:14px;opacity: 0.5">{{ number_format(floor($btc_bal * 100000000) / 100000000, 8, '.', '') }} BTC</div>

                                    </div>

                                    <img style="line-height:70;vertical-align: middle"
                                         src="/storage/dashboard/btc-color.svg"
                                         width="90"/>
                                </div>
                            </div>
                        </div>


                        <div class="ContentBlock Box-root Box-background--white">
                            <div>
                                <div id="eth-left-block"
                                     style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);cursor:pointer; display: flex; margin-top: 30px;padding: 15px"
                                     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                    <div style="flex:2;">
                                        <div
                                            style="font-weight:500;font-size:17px; opacity:0.5;">ETH Balance</div>

                                        <div
                                            style="margin-top:10px;font-weight: 600; font-size:25px;"><i
                                                class="fa fa-usd" aria-hidden="true"></i> {{ number_format((float)$eth_usd_bal, 2) }}</div>

                                        <div
                                            style="font-weight:500;margin-top:2px;font-size:14px;opacity: 0.5">{{ number_format(floor($eth_bal * 100000000) / 100000000, 8, '.', '') }} ETH</div>

                                    </div>

                                    <img style="line-height:70;vertical-align: middle"
                                         src="/storage/dashboard/eth-color.svg"
                                         width="90"/>
                                </div>
                            </div>
                        </div>


                        <div class="ContentBlock Box-root Box-background--white">
                            <div>
                                <div id="ltc-left-block"
                                    style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);cursor:pointer; display: flex; margin-top: 30px;padding: 15px"
                                     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                    <div style="flex:2;">
                                        <div
                                            style="font-weight:500;font-size:17px; opacity:0.5;">LTC Balance</div>

                                        <div
                                            style="margin-top:10px;font-weight: 600; font-size:25px;"><i
                                                class="fa fa-usd" aria-hidden="true"></i> {{ number_format((float)$ltc_usd_bal, 2) }}</div>

                                        <div
                                            style="font-weight:500;margin-top:2px;font-size:14px;opacity: 0.5">{{ number_format(floor($ltc_bal * 100000000) / 100000000, 8, '.', '') }} LTC</div>

                                    </div>

                                    <img
                                        style="line-height:70;vertical-align: middle"
                                        src="/storage/dashboard/ltc-color.svg"
                                        width="90"/>
                                </div>
                            </div>
                        </div>


                        <div class="ContentBlock Box-root Box-background--white">
                            <div>
                                <div id="doge-left-block"
                                    style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);cursor:pointer; display: flex; margin-top: 30px;padding: 15px"
                                     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                    <div style="flex:2;">
                                        <div
                                            style="font-weight:500;font-size:17px; opacity:0.5;">DOGE Balance</div>

                                        <div
                                            style="margin-top:10px;font-weight: 600; font-size:25px;"><i
                                                class="fa fa-usd" aria-hidden="true"></i> {{ number_format((float)$doge_usd_bal, 2) }}</div>

                                        <div
                                            style="font-weight:500;margin-top:2px;font-size:14px;opacity: 0.5">{{ number_format(floor($doge_bal * 100000000) / 100000000, 8, '.', '') }} DOGE</div>

                                    </div>

                                    <img
                                        style="line-height:70;vertical-align: middle"
                                        src="/storage/dashboard/doge-color.svg"
                                        width="90"/>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div id="home-right-block" align="center"
                         style="margin-top:-5px; padding-right: 0; padding-left: 40px"
                         class="col-md-8">
                        <div class="ContentBlock Box-root Box-background--white">
                            <div>
                                <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07); margin-top: 5px;"
                                     class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                    <div style="padding: 15px">
                                        <div style="display: flex">
                                            <div class="Desktop-control-money" style="flex:1;opacity:0.3;">
                                                <div class="Request-button" style="padding-top:10px;width:80px;cursor:pointer;">
                                                    <p  data-modal-open="get-money" class="Request-button-text" style="position:relative;top:50px;font-weight:600;font-size:15px;">Request</p>
                                                    <i data-modal-open="get-money"  style="position:relative;top:-25px;font-size:50px;" class="fa fa-arrow-down Request-button-icon"  aria-hidden="true"></i>
                                                </div>
                                            </div>

                                            <div style="flex:2;">
                                                <img id="active-crypto-balance-img"
                                                    style="margin-right: 7px"
                                                    src="/storage/dashboard/btc-color.svg"
                                                    width="30" height="30"/>
                                                <span id="active-crypto-balance-title"
                                                    style="font-weight: 500; font-size:22px;line-height:40px;vertical-align: middle;">Bitcoin (BTC)</span><br>
                                                <div
                                                    style="font-size:14px;margin-top:20px;opacity:0.5;">Your Balance</div>
                                                <div id="active-crypto-balance"
                                                    style="margin-top:5px;font-weight:500;font-size:35px;">0.00000000 BTC</div>
                                                <div id="active-crypto-balance-percent" style="font-size:14px;margin-top:5px;font-weight:500;">
                                                    <span style="opacity: 0.5">0.0% (0.0000000000 BTC)</span>
                                                    <span style="opacity:0.5;color:black; font-weight:400;">for today</span>
                                                </div>

                                                <div class="Mobile-control-money" style="margin-top:10px;display: none">
                                                    <div style="flex:1;opacity:0.3;">
                                                        <div class="Request-button" style="padding-top:10px;cursor:pointer;">
                                                            <p  data-modal-open="get-money" class="Request-button-text" style="position:relative;top:40px;font-weight:600;font-size:13px;">Request</p>
                                                            <i data-modal-open="get-money"  style="position:relative;top:-20px;font-size:40px;" class="fa fa-arrow-down Request-button-icon"  aria-hidden="true"></i>
                                                        </div>
                                                    </div>

                                                    <div style="flex:1;opacity:0.3;">
                                                        <div style="padding-top:10px;cursor:pointer;">
                                                            <i onclick="clearSendMoneyWindow()" data-modal-open="send-money" style="font-size:36px;" class="fa fa-paper-plane Send-button Send-button-icon"  aria-hidden="true"></i>
                                                            <p onclick="clearSendMoneyWindow()" data-modal-open="send-money" class="Send-button-text" style="position:relative;margin-top:5px;font-weight:600;font-size:13px;">Send</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="Desktop-control-money" style="flex:1;opacity:0.3;">
                                                <div style="padding-top:10px;width:80px;cursor:pointer;">
                                                    <i onclick="clearSendMoneyWindow()" data-modal-open="send-money" style="font-size:45px;" class="fa fa-paper-plane Send-button Send-button-icon"  aria-hidden="true"></i>
                                                    <p onclick="clearSendMoneyWindow()" data-modal-open="send-money" class="Send-button-text" style="position:relative;margin-top:5px;font-weight:600;font-size:15px;">Send</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="areaChart-container" style="padding:26px;">
                                            <canvas id="areaChart"
                                                    style="height: 180px; width: 100%;"></canvas>
                                        </div>


                                        <div id="last-transactions-container" style="height:150px;width:70%;">
                                            <?php
                                            $detail_currency_info = json_decode($detail_currency_info);
                                            ?>

                                            @include('dashboard.last-transactions',
                                                    ['btc_transactions' => $detail_currency_info->btc_last_transactions,
                                                    'eth_transactions' => $detail_currency_info->eth_last_transactions,
                                                    'ltc_transactions' => $detail_currency_info->ltc_last_transactions,
                                                    'doge_transactions' => $detail_currency_info->doge_last_transactions])

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>

                        $(".Send-button").hover(function(){
                            $(".Send-button-icon").css("marginTop", "-4px");
                            $(".Send-button-icon").css("marginLeft", "4px");
                            $(".Send-button-text").css("marginTop", "9px");
                        });
                        $(".Send-button").mouseout(function(){
                            $(".Send-button-icon").css("marginTop", "0px");
                            $(".Send-button-icon").css("marginLeft", "0px");
                            $(".Send-button-text").css("marginTop", "5px");
                        });
                    </script>


<?php
$btcArrayData = [];
$time = -2;
for ($i = 0; $i < 10; $i++) {
    $time += 3;

    $amount = 0;
    foreach ($detail_currency_info->btc_chart_transactions as $transaction) {
        if (($transaction->time > time() - 86400 * $time) && ($transaction->time <= time() - 86400 * ($time - 3))) {
            $amount += $transaction->amount_usd;
        }
    }
    $btcArrayData[$i] = round($amount, 2);
}


$ethArrayData = [];
$time = -2;
for ($i = 0; $i < 10; $i++) {
    $time += 3;

    $amount = 0;
    foreach ($detail_currency_info->eth_chart_transactions as $transaction) {
        if (($transaction->time > time() - 86400 * $time) && ($transaction->time <= time() - 86400 * ($time - 3))) {
            $amount += $transaction->amount_usd;
        }
    }
    $ethArrayData[$i] = round($amount, 2);
}


$ltcArrayData = [];
$time = -2;
for ($i = 0; $i < 10; $i++) {
    $time += 3;

    $amount = 0;
    foreach ($detail_currency_info->ltc_chart_transactions as $transaction) {
        if (($transaction->time > time() - 86400 * $time) && ($transaction->time <= time() - 86400 * ($time - 3))) {
            $amount += $transaction->amount_usd;
        }
    }
    $ltcArrayData[$i] = round($amount, 2);
}


$dogeArrayData = [];
$time = -2;
for ($i = 0; $i < 10; $i++) {
    $time += 3;

    $amount = 0;
    foreach ($detail_currency_info->doge_chart_transactions as $transaction) {
        if (($transaction->time > time() - 86400 * $time) && ($transaction->time <= time() - 86400 * ($time - 3))) {
            $amount += $transaction->amount_usd;
        }
    }
    $dogeArrayData[$i] = round($amount, 2);
}
?>



                    <script>
                        <?php
                        echo "var btcArrayData = ". json_encode(array_reverse($btcArrayData)) . ";\n";
                        echo "var ethArrayData = ". json_encode(array_reverse($ethArrayData)) . ";\n";
                        echo "var ltcArrayData = ". json_encode(array_reverse($ltcArrayData)) . ";\n";
                        echo "var dogeArrayData = ". json_encode(array_reverse($dogeArrayData)) . ";\n";
                        ?>

                        createChart(btcArrayData, '#f7c98f', '#f79316');

                        function createChart(arrayData, fillColor, strokeColor) {
                            // Get context with jQuery - using jQuery's .get() method.
                            let areaChartCanvas = $('#areaChart').get(0).getContext('2d');
                            // This will get the first returned node in the jQuery collection.
                            let areaChart = new Chart(areaChartCanvas);

                            let mas = [];
                            for (let i = 0; i < 10; i++) {
                                mas[i] = "";
                            }

                            let areaChartData = {
                                labels: mas,
                                datasets: [

                                    {
                                        label: '',
                                        fillColor: fillColor,
                                        strokeColor: strokeColor,
                                        pointColor: strokeColor,
                                        pointStrokeColor: strokeColor,
                                        pointHighlightFill: strokeColor,
                                        pointHighlightStroke: strokeColor,
                                        data: arrayData
                                    }
                                ]
                            };

                            let areaChartOptions = {
                                //Boolean - If we should show the scale at all
                                showScale: false,
                                //Boolean - Whether grid lines are shown across the chart
                                scaleShowGridLines: true,
                                //String - Colour of the grid lines
                                scaleGridLineColor: 'rgba(0,0,0,.05)',
                                //Number - Width of the grid lines
                                scaleGridLineWidth: 1,
                                //Boolean - Whether to show horizontal lines (except X axis)
                                scaleShowHorizontalLines: false,
                                //Boolean - Whether to show vertical lines (except Y axis)
                                scaleShowVerticalLines: false,
                                //Boolean - Whether the line is curved between points
                                bezierCurve: true,
                                //Number - Tension of the bezier curve between points
                                bezierCurveTension: 0.3,
                                //Boolean - Whether to show a dot for each point
                                pointDot: false,
                                //Number - Radius of each point dot in pixels
                                pointDotRadius: 0,
                                //Number - Pixel width of point dot stroke
                                pointDotStrokeWidth: 0,
                                //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
                                pointHitDetectionRadius: 20,
                                //Boolean - Whether to show a stroke for datasets
                                datasetStroke: true,
                                //Number - Pixel width of dataset stroke
                                datasetStrokeWidth: 3,
                                //Boolean - Whether to fill the dataset with a color
                                datasetFill: true,
                                //String - A legend template
                                legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].lineColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
                                //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
                                maintainAspectRatio: true,
                                //Boolean - whether to make the chart responsive to window resizing
                                responsive: true
                            };

                            //Create the line chart
                            areaChart.Line(areaChartData, areaChartOptions);


                        }
                    </script>



                </div>
            </div>
        </div>
    </div>
</div>

