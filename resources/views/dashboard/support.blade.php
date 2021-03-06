<!--Support -->

<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>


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
                                        class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Support Tickets</span></span></span></div>
                        </div>
                    </div>

                    <div>


                        <a data-modal-open="create-ticket" style="margin-top:15px; margin-bottom:30px;cursor: pointer;"
                           class="Button-href common-Button Helm-Button common-Button common-Button--default">
                            <i style="font-size:20px;position:relative;top: 2px; right: 3px" class="fa fa-plus" aria-hidden="true"></i> Add Ticket
                        </a>

                        <div style="overflow-x: auto">
                            <div style="min-width:600px;">
                                <div style="font-size:14px;font-weight:600;line-height:25px; vertical-align:middle;display: flex">
                                    <span style="flex:1;">Subject</span>

                                    <span style="flex:1;">Ticket ID</span>

                                    <span style="flex:1;">Status</span>

                                    <span style="flex:1;">Created Date</span>
                                </div>

                                <div  style="margin-top:5px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>

                                @foreach($tickets as $ticket)
                                    <div
                                        @if ($ticket->status != 3)
                                        onclick="getDetailSupportTicket(this)"
                                        @endif

                                        id="trans_{{ $ticket->id }}"

                                        style="font-size:15px;
                                        @if ($ticket->status != 3)
                                            cursor:pointer;
                                        @endif line-height:25px; vertical-align:middle;display: flex">

                                        <span style="flex:1;">{{ $ticket->subject }}</span>
                                        <span style="flex:1;">#{{ $ticket->id*17+1000 }}</span>
                                        <span style="flex:1;">
                                    @switch($ticket->status)
                                                @case (1) Open @break
                                                @case (2) <strong style="color:forestgreen;">Answered</strong> @break
                                                @case (3) Close @break
                                            @endswitch
                                </span>
                                        <span style="flex:1;">{{ date("M j Y @g:iA", $ticket->time) }}</span>
                                    </div>
                                    <div  style="margin-top:15px;margin-bottom:15px;height: 1px; background: black; opacity: 0.03;"></div>
                                @endforeach
                            </div>
                        </div>





                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function getDetailSupportTicket(ticket) {
        var id = ticket.id.split('_')[1];

        requestDetailSupportTicket(id);
    }


    function requestDetailSupportTicket(idTicket) {
        $.ajax({
            type:'GET',
            url:'/wallet/support/tickets/' + idTicket + '/view',
            beforeSend:function(result) {

            },
            success:function(result) {

                $("#detail-support-ticket-container").html(result);


                setTimeout(function () {
                    $("#open-detail-support-ticket").click();
                }, 0);

            },
            error:function(result) {


            }
        });
    }
</script>
