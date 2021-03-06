<!--Settings -->

<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

<style>
    @media (max-width: 1369px) {
        .subtitles{
            font-size: 13px !important;
        }

        #history-btn{
            display: none;
        }

        #history-arrow{
            display: block !important;
        }
    }
</style>


<style type="text/css">
    .checkbox1 {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .checkbox1 + label {
        position: relative;
        padding: 0 0 0 24px;
        cursor: pointer;
    }

    .checkbox1 + label:before {
        content: '';
        position: absolute;
        top: -9px;
        left: 0;
        width: 50px;
        height: 31px;
        border-radius: 15px;
        background: #CDD1DA;
        box-shadow: inset 0 2px 3px rgba(0, 0, 0, .2);
        transition: .2s;
    }

    .checkbox1 + label:after {
        content: '';
        position: absolute;
        top: -6px;
        left: 3px;
        width: 24px;
        height: 25px;
        border-radius: 20px;
        background: #FFF;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .3);
        transition: .2s;
    }

    .checkbox1:checked + label:before {
        background: rgb(84, 104, 212);
    }

    .checkbox1:checked + label:after {
        left: 23px;
    }
</style>

<style type="text/css">
    .checkbox2 {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .checkbox2 + label {
        position: relative;
        padding: 0 0 0 24px;
        cursor: pointer;
    }

    .checkbox2 + label:before {
        content: '';
        position: absolute;
        top: -9px;
        left: 0;
        width: 50px;
        height: 31px;
        border-radius: 15px;
        background: #CDD1DA;
        box-shadow: inset 0 2px 3px rgba(0, 0, 0, .2);
        transition: .2s;
    }

    .checkbox2 + label:after {
        content: '';
        position: absolute;
        top: -6px;
        left: 3px;
        width: 24px;
        height: 25px;
        border-radius: 20px;
        background: #FFF;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .3);
        transition: .2s;
    }

    .checkbox2:checked + label:before {
        background: rgb(84, 104, 212);
    }

    .checkbox2:checked + label:after {
        left: 23px;
    }
</style>

<style type="text/css">
    .checkbox3 {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .checkbox3 + label {
        position: relative;
        padding: 0 0 0 24px;
        cursor: pointer;
    }

    .checkbox3 + label:before {
        content: '';
        position: absolute;
        top: -9px;
        left: 0;
        width: 50px;
        height: 31px;
        border-radius: 15px;
        background: #CDD1DA;
        box-shadow: inset 0 2px 3px rgba(0, 0, 0, .2);
        transition: .2s;
    }

    .checkbox3 + label:after {
        content: '';
        position: absolute;
        top: -6px;
        left: 3px;
        width: 24px;
        height: 25px;
        border-radius: 20px;
        background: #FFF;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .3);
        transition: .2s;
    }

    .checkbox3:checked + label:before {
        background: rgb(84, 104, 212);
    }

    .checkbox3:checked + label:after {
        left: 23px;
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
                                        class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Security Settings</span></span></span></div>
                        </div>
                    </div>

                    <div style="max-width:550px;">

                        <form id="checkbox-form">
                            @csrf
                            <div style="display:flex;margin-top:30px;">
                                <div style="flex:1;">
                                    <div style="font-size:22px;">Notifications</div>
                                    <div class="subtitles" id="checkbox1-text" style="margin-top:1px;font-size:15px; opacity:0.5;"> Need your E-mail to send notifications</div>
                                </div>

                                <div id="checkbox1-div" style="top:10px;left:-25px;position:relative;">
                                    <input {{ ($user->email == null) ? ' disabled="disabled" ' : "" }}  onclick="onChangeCheckbox()" name='notifications' {{ ($user->is_notifications) ? 'checked' : '' }} type="checkbox" class="checkbox1"
                                           id="checkbox1"/>
                                    <label for="checkbox1"></label>
                                </div>

                            </div>


                            <div style="display:flex;margin-top:30px;">
                                <div style="flex:1;">
                                    <div style="font-size:22px;">2FA</div>
                                    <div class="subtitles"  id="checkbox2-text" style="margin-top:1px;font-size:15px; opacity:0.5;">Need your Phone and E-mail</div>
                                </div>

                                <div id="checkbox2-div" style="top:10px;left:-25px;position:relative;">
                                    <input {{ ($user->phone == null || $user->email == null) ? 'disabled="disabled"' : "" }} onclick="onChangeCheckbox()" name='2fa' {{ ($user->is_2fa) ? 'checked' : '' }} type="checkbox" class="checkbox2"
                                           id="checkbox2"/>
                                    <label for="checkbox2"></label>
                                </div>

                            </div>


                            <div style="display:flex;margin-top:30px;">
                                <div style="flex:1;">
                                    <div style="font-size:22px;">Payment confirmation</div>
                                    <div  class="subtitles" id="checkbox3-text" style="margin-top:1px;font-size:15px; opacity:0.5;"> Need your E-mail to send confirmations</div>
                                </div>

                                <div id="checkbox3-div" style="top:10px;left:-25px;position:relative;">
                                    <input {{ ($user->email == null) ? 'disabled="disabled"' : "" }} onclick="onChangeCheckbox()" name='payment_confirmation' {{ ($user->is_confirm_payment_email) ? 'checked' : '' }} type="checkbox" class="checkbox3"
                                           id="checkbox3"/>
                                    <label for="checkbox3"></label>
                                </div>

                            </div>
                        </form>


                        <div  style="height: 1px; width: auto; background: black; opacity: 0.1;margin-top: 30px;"></div>


                        <div onclick="getAuthHistory()" style="display:flex;margin-top:30px;">
                            <div style="flex:1;">
                                <div style="font-size:22px;">Authorization history</div>
                                <div class="subtitles" style="margin-top:1px;font-size:15px; opacity:0.5;">Check the history of wallet visits</div>
                            </div>

                            <img id="history-arrow" src="/storage/arrow.svg" style="display:none;float:right; width:7px;">

                            <a id="history-btn" align="center" style="width:100px;cursor:pointer;"
                               class="Button-href common-Button Helm-Button common-Button common-Button--default">
                                <span style="position: relative; left:9px;" id="auth-check-text">Check</span>

                                <i style="opacity: 0" id="auth-check-icon" class="fa fa-circle-o-notch fa-spin"></i>
                            </a>
                        </div>




                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    <?php
        if ($user->email == null) {
            echo '$("#checkbox1-div").click(function(){
                    $("#checkbox1-text").css("opacity", "1");
                    $("#checkbox1-text").css("fontWeight", "400");

                    setTimeout(function(){
                        $("#checkbox1-text").css("opacity", "0.5");
                        $("#checkbox1-text").css("fontWeight", "100");
                    }, 500);
                });';

            echo '$("#checkbox3-div").click(function(){
                    $("#checkbox3-text").css("opacity", "1");
                    $("#checkbox3-text").css("fontWeight", "400");

                    setTimeout(function(){
                        $("#checkbox3-text").css("opacity", "0.5");
                        $("#checkbox3-text").css("fontWeight", "100");
                    }, 500);
                });';
        }


        if ($user->email == null || $user->phone == null) {
            echo '$("#checkbox2-div").click(function(){
                    $("#checkbox2-text").css("opacity", "1");
                    $("#checkbox2-text").css("fontWeight", "400");

                    setTimeout(function(){
                        $("#checkbox2-text").css("opacity", "0.5");
                        $("#checkbox2-text").css("fontWeight", "100");
                    }, 500);
                });';
        }
    ?>



    function onChangeCheckbox() {
        let data = $("#checkbox-form").serializeArray();
        $.ajax({
            type:'PUT',
            url:'{{ route('update-settings') }}',
            data:data,
            beforeSend:function(result) {

            },
            success:function(result) {

            },
            error:function(result) {


            }
        });
    }
</script>

<script>
    function getAuthHistory() {
        $.ajax({
            type:'GET',
            url:'{{ route('auth-history-view') }}',
            beforeSend:function(result) {
                $("#auth-check-icon").css("opacity", "1");
                $("#auth-check-text").css("display", "none");
            },
            success:function(result) {
                $("#auth-check-icon").css("opacity", "0");
                $("#auth-check-text").css("display", "inline");

                $("#auth-history-container").html(result);

                setTimeout(function () {
                    $("#open-auth-history").click();
                }, 0);

            },
            error:function(result) {
                $("#auth-check-icon").css("opacity", "0");
                $("#auth-check-text").css("display", "inline");
            }
        });
    }

</script>
