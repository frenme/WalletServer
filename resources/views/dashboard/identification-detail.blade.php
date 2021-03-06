<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

<div id="open-detail-identification" data-modal-open="detail-identification" style="display: none"></div>

<div class="Helm-Modal" data-modal-id="detail-identification" data-auto-open-from-url-fragment="true" aria-hidden="true"
     tabindex="-1">
    <a style="display: block;"  class="Helm-Modal__backdrop" data-modal-close="detail-identification"></a>
    <div style="padding: 20px;" class="Helm-Modal__content">
        <button id="close" class="Helm-Modal__closeButton" data-modal-close="detail-identification" aria-label="Close modal">
            <span class="Helm-Modal__closeIcon"></span>
        </button>


        <div class="Helm-ContactForm__header">
            <h1 class="common-UppercaseTitle Helm__text--slate1">Identification #{{ $identification->id }}</h1>


            <div class="Helm-ContactForm__subtitle">
                <p  class="common-BodyText Helm__text--slate3">For L{{ $identification->new_status }}</p>
            </div>
        </div>


        <div style="min-width: 500px">
            <div>Old status: <strong>{{ $identification->old_status }}</strong></div><br>
            <div>New status: <strong>{{ $identification->new_status }}</strong></div><br>
            <div>First name: <strong>{{ $identification->first_name }}</strong></div><br>
            <div>Last name: <strong>{{ $identification->last_name }}</strong></div><br>
            <div>Birth date: <strong>{{ $identification->birth_date }}</strong></div><br>
            <div>State: <strong>{{ $identification->state }}</strong></div><br>
            <div>City: <strong>{{ $identification->city }}</strong></div><br>
            <div>Passport: <strong>{{ $identification->passport_number }}</strong></div><br>
            <div>Passport date: <strong>{{ $identification->passport_issue_date }}</strong></div><br><br>
            <div><a target="_blank" href="{{ $identification->first_passport_photo }}">Passport first page</a></div><br>
            <div><a target="_blank" href="{{ $identification->second_passport_photo }}">Passport second page</a></div><br>
            <div><a target="_blank" href="{{ $identification->selfie_with_dashboard_photo }}">Selfie</a></div><br>
        </div>



        <form method="post" id="answer-form" class="Helm-ContactForm js-contact-form">
            @csrf
            <input id="is-approve" name="is_approve" type="hidden">

            <div class="Helm-FormRow">
                <div class="Helm-FormRow__input">
                    <input id="create-message" placeholder="Reason for rejection" name="reason"
                              class="Helm-Input Helm-Input__text"/>
                </div>
            </div>


            <div class="Helm-ContactForm__footer">
                <a align="center" style="background:#C9483A;width:140px;cursor: pointer;" id="reject"
                   class="Button-href common-Button Helm-Button common-Button common-Button--default">
                    <span id="create-message-submit-text">Reject</span>
                </a>

                <a align="center" style="float:right;width:120px;cursor: pointer;" id="approve" type="submit"
                   class="Button-href common-Button Helm-Button common-Button common-Button--default">
                    <span id="create-message-submit-text">Approve</span>
                </a>
            </div>
        </form>

    </div>
</div>


<script>
    $(function(){
        $('#approve').click(function() {
            $("#is-approve").val(1);
            let data = $("#answer-form").serializeArray();
            $.ajax({
                type:'PUT',
                url:'/admin/identifications/' + {{ $identification->id }} + '',
                data:data,
                success:function(result) {
                    location.reload()
                }
            });
        });
    });


    $(function(){
        $('#reject').click(function() {
            $("#is-approve").val(0);
            let data = $("#answer-form").serializeArray();
            $.ajax({
                type:'PUT',
                url:'/admin/identifications/' + {{ $identification->id }} + '',
                data:data,
                success:function(result) {
                    location.reload()
                }
            });
        });
    });

</script>
