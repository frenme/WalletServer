<div id="btc-last-transactions">

<?php
    if (count($btc_transactions) == 0) {
        echo '<div style="position: relative; top:60px; opacity:0.5; font-size:16px;">No transactions</div>';
    }
?>

@foreach($btc_transactions as $transaction)
    <div onclick="getDetailTransaction(this)" id="trans_{{ $transaction->id }}" style="{{ (count($btc_transactions) == 2) ? "" : "position:relative;top:50px;" }} cursor:pointer;line-height:25px; vertical-align:middle;display: flex">
        <div align="left" style="flex:1;display:flex;font-size:15px;">

            @if ($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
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
                @endswitch
                <span style="position: absolute">{{ date("M j g:iA", $transaction->time) }}</span>
            </div>
        </div>
        <div style="flex:1;font-size:15px;">
        <span style="float:right;font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
            @switch($transaction->currency)
                @case(1)
                {{ number_format($transaction->amount * (1 / $currency->btc) , 2) }}
                @break

                @case(2)
                {{ number_format($transaction->amount * (1 / $currency->eth) , 2) }}
                @break

                @case(3)
                {{ number_format($transaction->amount * (1 / $currency->ltc) , 2) }}
                @break

                @case(4)
                {{ number_format($transaction->amount * (1 / $currency->doge) , 2) }}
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

        <?php
        if ($loop->index == 0 && count($btc_transactions) == 2) {
            echo '<div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>';
        }
        ?>

@endforeach


</div>

<div style="display: none" id="eth-last-transactions">

    <?php
    if (count($eth_transactions) == 0) {
        echo '<div style="position: relative; top:60px; opacity:0.5; font-size:16px;">No transactions</div>';
    }
    ?>

    @foreach($eth_transactions as $transaction)
        <div onclick="getDetailTransaction(this)" id="trans_{{ $transaction->id }}" style="{{ (count($eth_transactions) == 2) ? "" : "position:relative;top:50px;" }} cursor:pointer;line-height:25px; vertical-align:middle;display: flex">
            <div align="left" style="flex:1;display:flex;font-size:15px;">

                @if ($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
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
                    @endswitch
                    <span style="position: absolute">{{ date("M j g:iA", $transaction->time) }}</span>
                </div>
            </div>
            <div style="flex:1;font-size:15px;">
        <span style="float:right;font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
            @switch($transaction->currency)
                @case(1)
                {{ number_format($transaction->amount * (1 / $currency->btc) , 2) }}
                @break

                @case(2)
                {{ number_format($transaction->amount * (1 / $currency->eth) , 2) }}
                @break

                @case(3)
                {{ number_format($transaction->amount * (1 / $currency->ltc) , 2) }}
                @break

                @case(4)
                {{ number_format($transaction->amount * (1 / $currency->doge) , 2) }}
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

        <?php
        if ($loop->index == 0 && count($eth_transactions) == 2) {
            echo '<div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>';
        }
        ?>

    @endforeach


</div>

<div style="display: none" id="ltc-last-transactions">

    <?php
    if (count($ltc_transactions) == 0) {
        echo '<div style="position: relative; top:60px; opacity:0.5; font-size:16px;">No transactions</div>';
    }
    ?>

    @foreach($ltc_transactions as $transaction)
        <div onclick="getDetailTransaction(this)" id="trans_{{ $transaction->id }}" style="{{ (count($ltc_transactions) == 2) ? "" : "position:relative;top:50px;" }} cursor:pointer;line-height:25px; vertical-align:middle;display: flex">
            <div align="left" style="flex:1;display:flex;font-size:15px;">

                @if ($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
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
                    @endswitch
                    <span style="position: absolute">{{ date("M j g:iA", $transaction->time) }}</span>
                </div>
            </div>
            <div style="flex:1;font-size:15px;">
        <span style="float:right;font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
            @switch($transaction->currency)
                @case(1)
                {{ number_format($transaction->amount * (1 / $currency->btc) , 2) }}
                @break

                @case(2)
                {{ number_format($transaction->amount * (1 / $currency->eth) , 2) }}
                @break

                @case(3)
                {{ number_format($transaction->amount * (1 / $currency->ltc) , 2) }}
                @break

                @case(4)
                {{ number_format($transaction->amount * (1 / $currency->doge) , 2) }}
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

        <?php
        if ($loop->index == 0 && count($ltc_transactions) == 2) {
            echo '<div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>';
        }
        ?>

    @endforeach


</div>

<div style="display: none" id="doge-last-transactions">

    <?php
    if (count($doge_transactions) == 0) {
        echo '<div style="position: relative; top:60px; opacity:0.5; font-size:16px;">No transactions</div>';
    }
    ?>

    @foreach($doge_transactions as $transaction)
        <div onclick="getDetailTransaction(this)" id="trans_{{ $transaction->id }}" style="{{ (count($doge_transactions) == 2) ? "" : "position:relative;top:50px;" }} cursor:pointer;line-height:25px; vertical-align:middle;display: flex">
            <div align="left" style="flex:1;display:flex;font-size:15px;">

                @if ($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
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
                    @endswitch
                    <span style="position: absolute">{{ date("M j g:iA", $transaction->time) }}</span>
                </div>
            </div>
            <div style="flex:1;font-size:15px;">
        <span style="float:right;font-weight: 600;"> <i class="fa fa-usd" aria-hidden="true"></i>
            @switch($transaction->currency)
                @case(1)
                {{ number_format($transaction->amount * (1 / $currency->btc) , 2) }}
                @break

                @case(2)
                {{ number_format($transaction->amount * (1 / $currency->eth) , 2) }}
                @break

                @case(3)
                {{ number_format($transaction->amount * (1 / $currency->ltc) , 2) }}
                @break

                @case(4)
                {{ number_format($transaction->amount * (1 / $currency->doge) , 2) }}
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

        <?php
        if ($loop->index == 0 && count($doge_transactions) == 2) {
            echo '<div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>';
        }
        ?>

    @endforeach

</div>




<script>
    function getDetailTransaction(transaction) {
        var id = transaction.id.split('_')[1];

        requestDetailTransaction(id);
    }


    function requestDetailTransaction(idTransaction) {
        $.ajax({
            type:'GET',
            url:'/wallet/transactions/' + idTransaction + '/view' ,
            beforeSend:function(result) {

            },
            success:function(result) {

                $("#detail-transaction-container").html(result);


                setTimeout(function () {
                    $("#open-detail-transaction").click();
                }, 0);

            },
            error:function(result) {


            }
        });
    }
</script>
