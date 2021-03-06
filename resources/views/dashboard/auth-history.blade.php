<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

<div id="open-auth-history" data-modal-open="auth-history" style="display: none"></div>

<div class="Helm-Modal" data-modal-id="auth-history" data-auto-open-from-url-fragment="true" aria-hidden="true"
     tabindex="-1">
    <a style="display: block;"  class="Helm-Modal__backdrop" data-modal-close="auth-history"></a>
    <div class="Helm-Modal__content">
        <button id="auth-history"  class="Helm-Modal__closeButton" data-modal-close="auth-history" aria-label="Close modal">
            <span class="Helm-Modal__closeIcon"></span>
        </button>

        <div style="padding-bottom: 30px">
            <div style="padding:0; margin: 0" class="Helm-ContactForm__header">
                <h1 class="common-UppercaseTitle Helm__text--slate">Authorization history</h1>

                <div align="center" class="Helm-ContactForm__subtitle">
                    <p  style="padding: 0; margin:0;" class="common-BodyText Helm__text--slate3">Check the history of wallet visits</p>
                    <p style="width:400px;" class="common-BodyText Helm__text--slate3"></p>
                </div>
            </div><br><br><br><br><br>



            @foreach($auth_history as $history)
            <div style="padding-left: 40px; padding-right: 40px">
                <div style="font-size:16px;">
                    {{$history->ip}} {{ ($history->city == null) ? "" : "• ".$history->city."," }} {{$history->country}}
                </div>
                <div style="opacity:0.5;font-size:14px;">
                    {{$history->device_info}}
                </div>
                <div style="opacity:0.5;font-size:14px;">
                    {{ date("F j Y @g:iA", $history->time) }}
                </div>
            </div><br><br><br>
            @endforeach

        </div>


    </div>
</div>
