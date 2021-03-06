<style>
    @media (max-width: 1369px) {
        #desktop-block-from-to {
            display: none !important;
        }

        #mobile-block-from-to {
            display: block !important;
        }
    }
</style>


<div>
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
                                            class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Partners</span></span></span></div>
                            </div>
                        </div>





                        <div style="margin-top: -10px;">

                            <div  style="padding-left: 0; padding-right: 0px" class="col-md-4">

                                <div class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 30px;padding: 15px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div style="text-align:center;font-size:22px; font-weight:500;">Partner Link</div>
                                            <div style="margin-top:3px;text-align:center;font-size:15px; opacity:0.5;"> Copy this link and send it to your friends.<br> You will receive up to 20% of their income every day.</div>
                                            <div style="margin-top: 15px">
                                                <div style="display:flex;" class="Helm-FormRow__input">
                                                    <input id="ref-link" style="padding-left:20px;text-align: center" disabled value="{{route('index')}}/?r={{\Illuminate\Support\Facades\Auth::id() * 17 + 1000 }}"
                                                           class="Helm-Input Helm-Input__text">
                                                    <a onclick="copyToClipRefLink()" style="cursor: pointer;margin-left: 10px"
                                                       class="Button-href common-Button Helm-Button common-Button common-Button--default">
                                                        <i class="fa fa-files-o" aria-hidden="true"></i>
                                                    </a>

                                                    <script>
                                                        function copyToClipRefLink() {
                                                            var $temp = $("<input>");
                                                            $("body").append($temp);
                                                            $temp.val($("#ref-link").val()).select();
                                                            document.execCommand("copy");
                                                            $temp.remove();
                                                        }
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 40px;padding: 15px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div style="text-align:center;font-size:22px; font-weight:500;">Partner Statistics</div>
                                            <div style="margin-top:3px;text-align:center;font-size:15px; opacity:0.5;"> Team and profits</div>
                                            <div style="margin-top: 15px">

                                                <div style="display:flex;">
                                                    <div style="flex:1;font-weight:500; opacity:0.6;font-size:17px;"><i style="margin-right: 5px" class="fa fa-users" aria-hidden="true"></i> Total partners</div>
                                                    <div style="font-weight:600;font-size:17px;">
                                                        <?php
                                                        $statistics = json_decode($statistics);
                                                        echo $statistics->count_partners;
                                                        ?>
                                                    </div>
                                                </div>

                                                <div style="margin-top:10px;display:flex;">
                                                    <div style="flex:1;font-weight:500; opacity:0.6;font-size:17px;"><i style="margin-right: 5px" class="fa fa-university" aria-hidden="true"></i> Profits</div>
                                                    <div style="font-weight:600;font-size:17px;">{{ number_format((float)$statistics->total_profit, 2) }} USD</div>
                                                </div>

                                                <div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.1;"></div>

                                                <div style="text-align:center;font-size:22px; font-weight:500;">Upline</div>

                                                <?php
                                                $upline = $statistics->upline;

                                                if ($upline == null) {
                                                    echo "<div style='margin-top:3px;text-align:center;font-size:15px; opacity:0.5;'>You don't have an upline</div>";
                                                } else {
                                                    echo '<div style="margin-top:3px;text-align:center;font-size:15px; opacity:0.5;">The person who invited you</div>';

                                                    if ($upline->phone != null) {
                                                        echo '<div style="margin-top:10px;display:flex;">
                                                                <div style="flex:1;font-weight:500; opacity:0.6;font-size:17px;"><i style="margin-right: 9px" class="fa fa-phone" aria-hidden="true"></i> Phone</div>
                                                                <div style="font-weight:600;font-size:17px;">+'.$upline->phone.'</div>
                                                            </div>';
                                                    }

                                                    if ($upline->email != null) {
                                                        echo '<div style="margin-top:10px;display:flex;">
                                                                <div style="flex:1;font-weight:500; opacity:0.6;font-size:17px;"><i style="margin-right: 5px" class="fa fa-envelope" aria-hidden="true"></i> E-mail</div>
                                                                <div style="font-weight:600;font-size:17px;">'.$upline->email.'</div>
                                                            </div>';
                                                    }

                                                    if ($upline->telegram != null) {
                                                        echo '<div style="margin-top:10px;display:flex;">
                                                                <div style="flex:1;font-weight:500; opacity:0.6;font-size:17px;"><i style="margin-right: 5px" class="fa fa-send" aria-hidden="true"></i> Telegram</div>
                                                                <div style="font-weight:600;font-size:17px;">'.$upline->telegram.'</div>
                                                            </div>';
                                                    }
                                                }
                                                ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 40px;padding: 15px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div style="text-align:center;font-size:22px; font-weight:500;">Partner Terms</div>
                                            <div style="margin-top:3px;text-align:center;font-size:15px; opacity:0.5;">A percentage of the partner's daily profits</div>
                                            <div style="margin-top: 15px">

                                                <div style="display:flex;">
                                                    <div style="line-height:45px;flex:1;font-weight:500; opacity:0.6;font-size:17px;"> First Level</div>
                                                    <div style="font-weight:600;font-size:17px;">
                                                        <div style="text-align:center;width:55px;border-radius:5px;color:white;background: rgb(103, 114, 230); padding:10px;">20%</div>
                                                    </div>
                                                </div>

                                                <div style="margin-top:15px;display:flex;">
                                                    <div style="line-height:45px;flex:1;font-weight:500; opacity:0.6;font-size:17px;"> Second Level</div>
                                                    <div style="font-weight:600;font-size:17px;">
                                                        <div style="text-align:center;width:55px;border-radius:5px;color:white;background: rgb(103, 114, 230); padding:10px;">15%</div>
                                                    </div>
                                                </div>

                                                <div style="margin-top:15px;display:flex;">
                                                    <div style="line-height:45px;flex:1;font-weight:500; opacity:0.6;font-size:17px;"> Third Level</div>
                                                    <div style="font-weight:600;font-size:17px;">
                                                        <div style="text-align:center;width:55px;border-radius:5px;color:white;background: rgb(103, 114, 230); padding:10px;">10%</div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div id="partners-right-block" style="padding-left: 25px" class="col-md-8">
                                <div class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 30px;padding: 15px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div style="text-align:center;font-size:22px; font-weight:500;">Partner Activity</div>

                                            <div style="padding:10px;">
                                                <canvas id="partnerChart"
                                                        style="height: 180px; width: 100%;"></canvas>
                                            </div>

                                        </div>
                                    </div>
                                </div>


                                <div class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 43px;padding: 15px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div style="text-align:center;font-size:22px; font-weight:500;">Partner Profit</div>
                                            <div style="margin-bottom: 5px;margin-top: 18px;">

                                                @if ($transactions->total() == 0)
                                                    <div style='margin-top:3px;text-align:center;font-size:15px; opacity:0.5;'>You have no income</div>
                                                @endif

                                                <div style="margin-top: 10px" id="transactions-container">
                                                    @foreach($transactions as $transaction)
                                                        <div style="line-height:25px; vertical-align:middle;display: flex">
                                                            <div style="flex:1.5;display:flex;font-size:15px;">
                                                                @switch($transaction->currency)
                                                                    @case(1)
                                                                    <?php echo '<img src="/storage/dashboard/btc-color.svg" width="30" height="30" style="margin-top:8px;margin-right: 15px">'; ?>
                                                                    @break

                                                                    @case(2)
                                                                    <?php echo '<img src="/storage/dashboard/eth-color.svg" width="30" height="30" style="margin-top:8px;margin-right: 15px">'; ?>
                                                                    @break

                                                                    @case(3)
                                                                    <?php echo '<img src="/storage/dashboard/ltc-color.svg" width="30" height="30" style="margin-top:8px;margin-right: 15px">'; ?>
                                                                    @break

                                                                    @case(4)
                                                                    <?php echo '<img src="/storage/dashboard/doge-color.svg" width="30" height="30" style="margin-top:8px;margin-right: 15px">'; ?>
                                                                    @break
                                                                @endswitch
                                                                <div>
                                                                    <span style="font-weight:500;color:#469958;">Received
                                                                        @switch($transaction->currency)
                                                                            @case(1) BTC @break
                                                                            @case(2) ETH @break
                                                                            @case(3) LTC @break
                                                                            @case(4) DOGE @break
                                                                        @endswitch
                                                                    </span><br>
                                                                    <span>{{ date("M j g:iA", $transaction->time) }}</span>
                                                                </div>
                                                            </div>
                                                            <div id="desktop-block-from-to" style="flex:1.5;font-size:15px;">
                                                                <span>To: My
                                                                    @switch($transaction->currency)
                                                                        @case(1) Bitcoin @break
                                                                        @case(2) Ethereum @break
                                                                        @case(3) Litecoin @break
                                                                        @case(4) Dogecoin @break
                                                                    @endswitch
                                                                    Wallet</span><br>
                                                                <span>From: <strong>{{ $transaction->from }}</strong></span>
                                                            </div>
                                                            <div style="text-align:right;flex:1;font-size:15px;">
                                                                <span style="font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
                                                                   @switch($transaction->currency)
                                                                        @case(1)
                                                                        {{ number_format($transaction->amount * (1 / $currency->btc) , 2, '.', '') }}
                                                                        @break

                                                                        @case(2)
                                                                        {{ number_format($transaction->amount * (1 / $currency->eth) , 2, '.', '') }}
                                                                        @break

                                                                        @case(3)
                                                                        {{ number_format($transaction->amount * (1 / $currency->ltc) , 2, '.', '') }}
                                                                        @break

                                                                        @case(4)
                                                                        {{ number_format($transaction->amount * (1 / $currency->doge) , 2, '.', '') }}
                                                                        @break
                                                                    @endswitch
                                                                </span><br>
                                                                <span>
                                                                    {{ number_format($transaction->amount, 8, '.', '') }}
                                                                    @switch($transaction->currency)
                                                                        @case(1) BTC @break
                                                                        @case(2) ETH @break
                                                                        @case(3) LTC @break
                                                                        @case(4) DOGE @break
                                                                    @endswitch
                                                                </span>
                                                            </div>
                                                        </div>


                                                        <div id="mobile-block-from-to" align="left" style="display:none;margin-left:45px;flex:1.5;font-size:15px;">
                                                            <br>
                                                                <span>To: My
                                                                    @switch($transaction->currency)
                                                                        @case(1) Bitcoin @break
                                                                        @case(2) Ethereum @break
                                                                        @case(3) Litecoin @break
                                                                        @case(4) Dogecoin @break
                                                                    @endswitch
                                                                    Wallet</span><br>
                                                            <span>From: <strong>{{ $transaction->from }}</strong></span>
                                                        </div>
                                                        <div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>
                                                    @endforeach
                                                </div>


                                                @if ($transactions->lastPage() > 1)
                                                    <?php
                                                    echo '<div style="margin-top: 20px;" align="center">
                                                                <a onclick="getMoreTransactions()" align="center" style="width:120px;cursor: pointer;" id="get-more"
                                                                   class="Button-href common-Button Helm-Button common-Button common-Button--default">

                                                                    <span style="position: relative; left:9px;" id="get-more-submit-text">MORE</span>

                                                                    <i style="opacity: 0" id="get-more-submit-icon" class="fa fa-circle-o-notch fa-spin"></i>
                                                                </a>
                                                            </div>';
                                                    ?>
                                                @endif

                                                <script>
                                                    var page = 1;
                                                    var lastPage = {{ $transactions->lastPage() }};

                                                    function getMoreTransactions(){
                                                        page++;

                                                        $.ajax({
                                                            type:'GET',
                                                            url:'{{ route('partners-view') }}?page=' + page,
                                                            beforeSend:function(result) {
                                                                $("#get-more-submit-icon").css("opacity", "1");
                                                                $("#get-more-submit-text").css("display", "none");
                                                            },
                                                            success:function(result) {
                                                                $("#get-more-submit-icon").css("opacity", "0");
                                                                $("#get-more-submit-text").css("display", "inline");

                                                                var success =  $($.parseHTML(result)).find("#transactions-container");
                                                                $("#transactions-container").append(success);


                                                                if(page == lastPage) $("#get-more").css('display', 'none');

                                                            },
                                                            error:function(result) {
                                                                $("#get-more-submit-icon").css("opacity", "0");
                                                                $("#get-more-submit-text").css("display", "inline");

                                                            }
                                                        });
                                                    }

                                                </script>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
$arrayData = [];

$time = -2;
for ($i = 0; $i < 10; $i++) {
    $time += 3;
    $amount = $partner_transactions
        ->where('time', '>', time() - 86400 * $time)
        ->where('time', '<=', time() - 86400 * ($time - 3))
        ->sum('amount_usd');
    $arrayData[$i] = round($amount, 2);
}

?>


<script>
    <?php
    echo "var arrayData = ". json_encode(array_reverse($arrayData)) . ";\n";
    ?>

    $(function () {
        // Get context with jQuery - using jQuery's .get() method.
        let areaChartCanvas = $('#partnerChart').get(0).getContext('2d');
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
                    fillColor: '#6776DE',
                    strokeColor: '#6776DE',
                    pointColor: '#6776DE',
                    pointStrokeColor: '#6776DE',
                    pointHighlightFill: '#6776DE',
                    pointHighlightStroke: '#6776DE',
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


    });
</script>
