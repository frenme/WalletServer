<script defer="" src="/storage/dashboard/popup-controller.js"></script>

<style>
    @media (max-width: 1369px) {
        .from-to-box, .date-box-desktop{
            display: none !important;
        }

        .date-box-mobile {
            display: inline !important;
        }
    }
</style>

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
                                        class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Transactions</span></span></span></div>
                        </div>
                    </div>


                    <?php
                    if (count($transactions) != 0) {
                        echo '<div  style="margin-top:5px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>';
                    }
                    ?>

                    <div id="transactions-container">
                        @foreach($transactions as $transaction)
                            <div onclick="getDetailTransaction(this)" id="trans_{{ $transaction->id }}" style="cursor:pointer;line-height:25px; vertical-align:middle;display: flex">
                                <div style="flex:1;display:flex;font-size:15px;">

                                    @if ($transaction->type == 1 || $transaction->type == 2 || $transaction->type == 3)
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
                                    @endif

                                    @if ($transaction->type == 4)
                                        <?php echo '<i class="fa fa-dropbox" aria-hidden="true" style="color:#565959;font-size:30px;margin-top:8px;margin-right: 15px"></i>'; ?>
                                    @endif

                                    @if ($transaction->type == 5)
                                        <?php echo '<i class="fa fa-users" aria-hidden="true" style="color:#565959;font-size:26px;margin-top:10px;margin-right: 17px"></i>'; ?>
                                    @endif


                                    <div>
                                        @switch($transaction->type)
                                            @case(1)
                                                <?php echo '<span style="font-weight:500;color:#469958;">Received '; ?>
                                                @switch($transaction->currency)
                                                    @case(1) BTC @break
                                                    @case(2) ETH @break
                                                    @case(3) LTC @break
                                                    @case(4) DOGE @break
                                                @endswitch
                                                <?php echo ' </span><br>'; ?>
                                            @break

                                            @case(2)
                                                <?php echo '<span style="font-weight:500;color:#469958;">Daily Profit '; ?>
                                                @switch($transaction->currency)
                                                    @case(1) BTC @break
                                                    @case(2) ETH @break
                                                    @case(3) LTC @break
                                                    @case(4) DOGE @break
                                                @endswitch
                                                <?php echo ' </span><br>'; ?>
                                            @break

                                            @case(3)
                                                <?php echo '<span style="font-weight:500;color:#C9483A;">Sent '; ?>
                                                @switch($transaction->currency)
                                                    @case(1) BTC @break
                                                    @case(2) ETH @break
                                                    @case(3) LTC @break
                                                    @case(4) DOGE @break
                                                @endswitch
                                                <?php echo ' </span><br>'; ?>
                                            @break

                                            @case(4)
                                            <?php echo '<span style="font-weight:500;color:#469958;">Airdrop Bonus</span><br>'; ?>
                                            @break

                                            @case(5)
                                            <?php echo '<span style="font-weight:500;color:#469958;">Affiliate Income</span><br>'; ?>
                                            @break
                                        @endswitch

                                        <span class="date-box-mobile" style="display:none;position: absolute">{{ date("M j g:iA", $transaction->time) }}</span>
                                        <span class="date-box-desktop">{{ date("F j Y @g:iA", $transaction->time) }}</span>
                                    </div>
                                </div>
                                <div class="from-to-box" style="flex:1;font-size:15px;">
                                    <span>To: {{ $transaction->to }}</span><br>
                                    <span>From:
                                         {{$transaction->from}}
                                    </span>
                                </div>
                                <div style="flex:1;font-size:15px;">
                                    <span style="float:right;font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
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

                                    <span style="float:right;">
                                        {{ number_format($transaction->amount, 8) }}
                                        @switch($transaction->currency)
                                            @case(1) BTC @break
                                            @case(2) ETH @break
                                            @case(3) LTC @break
                                            @case(4) DOGE @break
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                            <div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>

                        @endforeach
                    </div>


                    @if ($transactions->lastPage() > 1)
                        <?php
                            echo '<div align="center">
                                <a align="center" style="width:120px;cursor: pointer;" id="get-more"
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
                        $(function(){
                            $('#get-more').click(function() {

                                page++;

                                $.ajax({
                                    type:'GET',
                                    url:'{{ route('transactions-view') }}?page=' + page,
                                    beforeSend:function(result) {
                                        $("#get-more-submit-icon").css("opacity", "1");
                                        $("#get-more-submit-text").css("display", "none");
                                    },
                                    success:function(result) {
                                        $("#get-more-submit-icon").css("opacity", "0");
                                        $("#get-more-submit-text").css("display", "inline");

                                        var success =  $($.parseHTML(result)).find("#transactions-container");

                                        if (page == lastPage) {
                                            $("#get-more").css('display', 'none');
                                        }

                                        $("#transactions-container").append(success);
                                    },
                                    error:function(result) {
                                        $("#get-more-submit-icon").css("opacity", "0");
                                        $("#get-more-submit-text").css("display", "inline");
                                    }
                                });
                            });
                        });
                    </script>

                    <script>
                        var activeTransactionsId = 0;
                        function getDetailTransaction(transaction) {
                            activeTransactionsId = transaction.id;

                            var id = transaction.id.split('_')[1];

                            requestDetailTransaction(id);
                        }


                        function requestDetailTransaction(idTransaction) {
                            $.ajax({
                                type:'GET',
                                url:'/wallet/transactions/' + idTransaction + '/view' ,
                                beforeSend:function(result) {
                                    $("#trans_" + idTransaction + "").animate({opacity: 0.5}, 200);
                                },
                                success:function(result) {

                                    $("#detail-transaction-container").html(result);


                                    setTimeout(function () {
                                        $("#open-detail-transaction").click();
                                    }, 0);

                                }
                            });
                        }

                        function resetOpacity() {
                            $("#" + activeTransactionsId).css("opacity", "1");
                        }
                    </script>


                </div>
            </div>
        </div>
    </div>
</div>
