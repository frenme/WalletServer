<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

<div id="open-detail-transaction" data-modal-open="detail-transaction" style="display: none"></div>

<div class="Helm-Modal" data-modal-id="detail-transaction" data-auto-open-from-url-fragment="true" aria-hidden="true"
     tabindex="-1">
    <a onclick="resetOpacityController()" style="display: block;" class="Helm-Modal__backdrop"
       data-modal-close="detail-transaction"></a>
    <div style="padding: 50px;" class="Helm-Modal__content">
        <button onclick="resetOpacityController()" class="Helm-Modal__closeButton" data-modal-close="detail-transaction"
                aria-label="Close modal">
            <span class="Helm-Modal__closeIcon"></span>
        </button>


        <div class="Helm-ContactForm__header">
            <h1 class="common-UppercaseTitle Helm__text--slate1">Detail Transaction</h1>


            <div class="Helm-ContactForm__subtitle">
                <p class="common-BodyText Helm__text--slate3">More information about the operation</p>

            </div>
        </div>

        <div id="tr-container" style="min-width: 600px">
            <div class="trans-block" style="display: flex">
                <div style="flex:1;">
                    <div style="opacity:0.5;font-weight:500;font-size: 12px;">Amount</div>
                    <div>
                        <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                            {{ number_format($transaction->amount, 8) }}
                            @switch($transaction->currency)
                                @case(1) BTC @break
                                @case(2) ETH @break
                                @case(3) LTC @break
                                @case(4) DOGE @break
                            @endswitch


                        ( $ @switch($transaction->currency)
                            @case(1)
                            {{ number_format($transaction->amount * (1 / $currency->btc), 2)}}
                            @break

                            @case(2)
                            {{ number_format($transaction->amount * (1 / $currency->eth), 2)}}
                            @break

                            @case(3)
                            {{ number_format($transaction->amount * (1 / $currency->ltc), 2)}}
                            @break

                            @case(4)
                            {{ number_format($transaction->amount * (1 / $currency->doge), 2)}}
                            @break
                        @endswitch)
                        </div>
                    </div>
                    <br>
                </div>


                <div class="trans-block-t" style="text-align: right;flex:1;">
                    <div style="opacity:0.5;font-weight:500;font-size: 12px;">Date</div>
                    <div>
                        <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                            {{ date("F j Y @g:iA", $transaction->time) }}
                        </div>
                    </div>
                    <br>
                </div>
            </div>
            <br>


            <div class="trans-block" style="display: flex">
                <div style="flex:1;">
                    <div style="opacity:0.5;font-weight:500;font-size: 12px;">From</div>
                    <div>
                        <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                            {{$transaction->from}}
                        </div>
                    </div>
                    <br>
                </div>


                <div class="trans-block-t"  style="text-align:right;flex:1;">
                    <div style="opacity:0.5;font-weight:500;font-size: 12px;">To</div>
                    <div>
                        <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                            {{ $transaction->to }}
                        </div>
                    </div>
                    <br>
                </div>
            </div>
            <br>

            @if($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
                <div class="trans-block" style="display: flex">
                    <div style="flex:1;">
                        <div style="opacity:0.5;font-weight:500;font-size: 12px;">Fee</div>
                        <div>
                            <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                                {{ number_format($transaction->fee, 8) }}
                                @switch($transaction->currency)
                                    @case(1) BTC @break
                                    @case(2) ETH @break
                                    @case(3) LTC @break
                                    @case(4) DOGE @break
                                @endswitch ($ 42.23)

                                ( $ @switch($transaction->currency)
                                    @case(1)
                                    {{ number_format($transaction->fee * (1 / $currency->btc), 2)}}
                                    @break

                                    @case(2)
                                    {{ number_format($transaction->fee * (1 / $currency->eth), 2)}}
                                    @break

                                    @case(3)
                                    {{ number_format($transaction->fee * (1 / $currency->ltc), 2)}}
                                    @break

                                    @case(4)
                                    {{ number_format($transaction->fee * (1 / $currency->doge), 2)}}
                                    @break
                                @endswitch)
                            </div>
                        </div>
                        <br>
                    </div>

                    <div class="trans-block-t" style="text-align:right;flex:1;">
                        <div style="opacity:0.5;font-weight:500;font-size: 12px;">Status</div>
                        <div>
                            <div style="font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                                <a target="_blank" style="text-decoration:none;outline:none;"
                                   href="https://blockchair.com/search?q={{ $transaction->payment_code }}">Check transaction
                                    <i
                                        class="fa fa-external-link" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
                <br>
            @endif

            @if($transaction->type == \App\Http\Utils\TransactionsType::RECEIVED || $transaction->type == \App\Http\Utils\TransactionsType::SEND)
                <div style="opacity:0.5;font-weight:500;font-size: 12px;">Hash</div>
                <div>
                    <div style="overflow:hidden;font-weight:500;font-size: 15px;" class="Helm-FormRow__input">
                        {{ $transaction->payment_code }}
                    </div>
                </div><br>
            @endif
        </div>


    </div>

</div>
</div>

<style>
    @media (max-width: 1369px) {
        #tr-container{
            min-width: 0 !important;
        }

        .trans-block {
            display: block !important;
        }

        .trans-block-t {
            text-align:left !important;
            margin-top: 10px;
        }
    }
</style>
