<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>


<style>
    @media (max-width: 1369px) {
        #messages-container {
            padding: 0 !important;
            max-height: 280px !important;
        }

        #create-message {
            min-height: 50px !important;
        }
    }
</style>


<div id="open-detail-support-ticket" data-modal-open="detail-support-ticket" style="display: none"></div>

<div class="Helm-Modal" data-modal-id="detail-support-ticket" data-auto-open-from-url-fragment="true" aria-hidden="true"
     tabindex="-1">
    <a style="display: block;"  class="Helm-Modal__backdrop" data-modal-close="detail-support-ticket"></a>
    <div style="padding: 20px;" class="Helm-Modal__content">
        <button class="Helm-Modal__closeButton" data-modal-close="detail-support-ticket" aria-label="Close modal">
            <span class="Helm-Modal__closeIcon"></span>
        </button>


        <div class="Helm-ContactForm__header">
            <h1 class="common-UppercaseTitle Helm__text--slate1">Detail Ticket</h1>
            <h1 style="width: 500px" class="common-UppercaseTitle Helm__text--slate1"></h1>


            <div class="Helm-ContactForm__subtitle">
                @if(\Illuminate\Support\Facades\Auth::id() == 1)
                    <p  class="common-BodyText Helm__text--slate3">#{{ $ticket->id }} - {{ $ticket->subject }}</p>
                @endif

                @if(\Illuminate\Support\Facades\Auth::id() != 1)
                    <p  class="common-BodyText Helm__text--slate3">#{{ $ticket->id*17+1000 }} - {{ $ticket->subject }}</p>
                @endif
            </div>
        </div>


        <div id="messages-container" style="min-height: 100%; -webkit-overflow-scrolling: touch !important;position:relative;border-bottom:1px solid #F3F6FA;padding:20px;border-top:1px solid #F3F6FA;overflow-y:scroll;max-height:350px;">
            @if (\Illuminate\Support\Facades\Auth::id() == 1)
                @foreach($ticket->messages as $message)
                    @if($message->is_user)
                        <div style="margin-top:15px;padding:12px;border-radius:0 25px 25px 25px;background:#F2F2F2;max-width:40%;font-size:16px;min-width: 200px">{{ $message->message }}  <br> <span style="opacity:0.5;font-size:12px;">{{ date("F j @g:iA", $message->time) }}</span></div>
                    @endif

                    @if(!$message->is_user)
                        <div align="right">
                            <div style="margin-top:15px;color:white;padding:12px;border-radius:25px 25px 0px 25px;background:#6776DE;max-width:40%;font-size:16px;min-width: 200px">{{ $message->message }} <br> <span style="opacity:0.5;font-size:12px;">{{ date("F j @g:iA", $message->time) }}</span></div>
                        </div>
                    @endif
                @endforeach
            @endif

            @if (\Illuminate\Support\Facades\Auth::id() != 1)
                @foreach($ticket->messages as $message)
                    @if($message->is_user)
                        <div align="right">
                            <div style="margin-top:15px;color:white;padding:12px;border-radius:25px 25px 0px 25px;background:#6776DE;max-width:40%;font-size:16px;min-width: 200px">{{ $message->message }} <br> <span style="opacity:0.5;font-size:12px;">{{ date("F j @g:iA", $message->time) }}</span></div>
                        </div>
                    @endif

                    @if(!$message->is_user)
                        <div style="margin-top:15px;padding:12px;border-radius:0 25px 25px 25px;background:#F2F2F2;max-width:40%;font-size:16px;min-width: 200px">{{ $message->message }}  <br> <span style="opacity:0.5;font-size:12px;">{{ date("F j @g:iA", $message->time) }}</span></div>
                    @endif
                @endforeach
            @endif
        </div>


        <form style="padding-left: 10px; padding-right: 10px" method="post" id="create-message-form" class="Helm-ContactForm js-contact-form">
            @csrf

            <div>
                <div class="Helm-FormRow__input">
                    <textarea style="padding-left:10px;resize: none;min-height:100px;padding-bottom: 5px" id="create-message" placeholder="Message" name="message"
                              class="Helm-Input Helm-Input__text"></textarea>
                </div>
            </div>


            <div style="display:flex;margin-top:20px;">
                <a align="center" style="margin-right:20px;flex:1;background:#C9483A;width:140px;cursor: pointer;" id="close-ticket"
                   class="Button-href common-Button Helm-Button common-Button common-Button--default">
                    <span id="create-message-submit-text">Close Ticket</span>
                </a>

                <a align="center" style="margin-left:20px;flex:1;float:right;width:120px;cursor: pointer;" id="create-message-submit" type="submit"
                   class="Button-href common-Button Helm-Button common-Button common-Button--default">
                    <span id="create-message-submit-text">Send</span>
                </a>
            </div>
        </form>

        @if (\Illuminate\Support\Facades\Auth::id() == 1)
            <div align="center">
                <small style="font-size:16px;opacity:0.5;">Write all of information in ONE message</small>
            </div>
        @endif

    </div>
</div>
<form id="close-ticket-form" method="put">
  @csrf
</form>

<script>
    $(function(){
        $('#close-ticket').click(function() {
            let data = $("#close-ticket-form").serializeArray();
            $.ajax({
                type:'PUT',

                @if (\Illuminate\Support\Facades\Auth::id() == 1)
                url:'/admin/support/tickets/' + {{ $ticket->id }} + '',
                @endif

                @if (\Illuminate\Support\Facades\Auth::id() != 1)
                url:'/wallet/support/tickets/' + {{ $ticket->id }} + '',
                @endif

                data:data,
                beforeSend:function(result) {

                },
                success:function(result) {
                    location.reload();
                },
                error:function(result) {

                }
            });
        });
    });

    $(function(){
        $('#create-message-submit').click(function() {
            let data = $("#create-message-form").serializeArray();
            let message = $("#create-message").val();
            $.ajax({
                type:'POST',

                @if (\Illuminate\Support\Facades\Auth::id() == 1)
                url:'/admin/support/tickets/' + {{ $ticket->id }} + '/messages',
                @endif

                @if (\Illuminate\Support\Facades\Auth::id() != 1)
                url:'/wallet/support/tickets/' + {{ $ticket->id }} + '/messages',
                @endif

                data:data,
                beforeSend:function(result) {
                    if($.trim(message) != "") {
                        $("#messages-container").append('<div align="right">' +
                            '                <div style="margin-top:15px;color:white;padding:12px;border-radius:25px 25px 0px 25px;background:#6776DE;max-width:40%;font-size:16px;min-width: 200px">'+message+'</div>' +
                            '            </div>');

                        var objDiv = document.getElementById("messages-container");
                        objDiv.scrollTop = objDiv.scrollHeight;

                        $("#create-message").val('');

                        $("#messages-container").focus();
                    }
                },
                success:function(result) {

                },
                error:function(result) {
                    let r = result.responseJSON.errors;
                    if (r.message !== undefined) {
                        $("#create-create-message").addClass("Helm-Input--invalid");
                    }
                }
            });
        });
    });

    var objDiv = document.getElementById("messages-container");
    objDiv.scrollTop = objDiv.scrollHeight;
</script>
