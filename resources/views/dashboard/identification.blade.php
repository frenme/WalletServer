<script src="/storage/dashboard/005a668e11ef509f-components-6dda502212d949c00dec.min.js" defer=""></script>

<div
    data-auto-transform-content="true"
    style=" --auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
    <div>
        <div
            class="db-CardlessUIPageWrapper Box-root "
            style="overflow-x: auto;">
            <div
                class="Box-root Padding-bottom--20">
                <div
                    class="Card-root Card--radius--all Section Box-root Box-background--white"
                    style="overflow: visible;">
                    <div style="margin-left: 20px"
                        class="ContentHeader Box-root Box-background--white Box-divider--light-bottom-0 Padding-horizontal--0 Padding-vertical--16 Flex-flex Flex-direction--column">
                        <div
                            class="Box-root Flex-flex Flex-direction--row Flex-justifyContent--spaceBetween">
                            <div
                                class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--center"
                                style="flex: 1 1 auto;"><span
                                    class="ContentHeader-title Text-color--dark Text-fontSize--20 Text-fontWeight--regular Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span
                                        class="Text-color--dark Text-fontSize--28 Text-fontWeight--bold Text-lineHeight--32 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Identification</span></span></span></div>
                        </div>
                    </div>


                    <div style="margin-left:20px;margin-right:20px;margin-top:30px;">
                         <span style="font-size: 20px; "><i style="color:#6776DE; margin-right:4px;font-size:33px;position: relative; top:5px;" class="fa fa-info-circle" aria-hidden="true"></i>
                         Identification provides additional advantages of our wallet for you.
                         </span>
                    </div>


                    <div  style="overflow:auto;">

                        <div style="display:none;margin-left:20px;margin-right:20px;margin-top:30px;">
                         <span style="font-size: 20px; "><i style="color:#6776DE; margin-right:4px;font-size:33px;position: relative; top:5px;" class="fa fa-info-circle" aria-hidden="true"></i>
                         Identification provides additional advantages of our wallet for you.
                         </span>
                        </div>

                        <div>
                            <div style="display: flex">
                                <div style="margin-left:20px;flex:1;" class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div align="center" style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 30px;padding: 15px;padding-bottom: 40px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div>
                                                <div style="width:100px;opacity:0.15;background: black; border-radius: 500px;">
                                                    <img src="/storage/dashboard/user.png" width="100" height="100">
                                                </div>
                                                <img style="opacity: 0;top:-25px;left:35px;position: relative" src="/storage/dashboard/gray_star.png" width="40" height="35">
                                            </div>

                                            <div style="font-size: 22px">
                                                Anonymous
                                            </div>

                                            <?php
                                            if ($user->wallet_status > 1) {
                                                echo '<div style="margin-top:10px;width:120px;background:#F3F1ED;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Completed
                                                </div>';
                                            } else {
                                                echo '<div style="color:white;margin-top:10px;width:130px;background:#6776DE;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Your user status
                                                </div>';
                                            }
                                            ?>



                                            <div style="margin-top:30px;width:220px;background:#F3F1ED;font-size: 18px;padding: 3px;text-align: center; border-radius: 20px">
                                                Base daily profit is 0.4%
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 10%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Can be kept in your Wallet</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::KEPT_IN_WALLET_L1 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 10%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Single payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::SINGLE_PAYMENT_L1 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 10%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Monthly payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::MONTHLY_PAYMENTS_L1 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div align="left" style="opacity:0.5;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;position:relative;top: 3px;margin-right: 10px" class="fa fa-minus" aria-hidden="true"></i> Access to Airdrop-program
                                            </div>

                                            <div align="left" style="opacity:0.5;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;position:relative;top: 3px;margin-right: 10px" class="fa fa-minus" aria-hidden="true"></i> Dedicated support line
                                            </div>

                                            <div align="left" style="display: flex;opacity:0.5;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;position:relative;top: 3px;margin-right: 15px" class="fa fa-minus" aria-hidden="true"></i> <div>Individual offers for capital increase</div>
                                            </div>

                                            <div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                COMPLETED
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div style="flex:1;margin-right: 30px; margin-left: 30px" class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div align="center" style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 30px;padding: 15px;padding-bottom: 40px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div>
                                                <div style="width:100px;opacity:0.15;background: black; border-radius: 500px;">
                                                    <img src="/storage/dashboard/user.png" width="100" height="100">
                                                </div>
                                                <img style="top:-25px;left:35px;position: relative" src="/storage/dashboard/gray_star.png" width="40" height="35">
                                            </div>

                                            <div style="font-size: 22px">
                                                Reviewed
                                            </div>

                                            <?php

                                            if ($user->wallet_status == 3) {
                                                echo '<div style="margin-top:10px;width:120px;background:#F3F1ED;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Completed
                                                </div>';
                                            } else if ($user->wallet_status == 2) {
                                                echo '<div style="color:white;margin-top:10px;width:130px;background:#6776DE;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Your user status
                                                </div>';
                                            } else {
                                                echo '<div style="margin-top:10px;width:120px;background:#F3F1ED;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Not completed
                                                </div>';
                                            }
                                            ?>


                                            <div style="margin-top:30px;width:300px;background:#F3F1ED;font-size: 18px;padding: 3px;text-align: center; border-radius: 20px">
                                                <i style="font-size:22px; margin-right: 5px; position: relative; top:2px;" class="fa fa-plus" aria-hidden="true"></i> <span style="position:relative; top:-1px;">Increase to daily profit by 0.1%</span>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 35%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Can be kept in your Wallet</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::KEPT_IN_WALLET_L2 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 35%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Single payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::SINGLE_PAYMENT_L2 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 35%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Monthly payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::MONTHLY_PAYMENTS_L2 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div align="left" style="margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;color: #06b004;margin-right: 5px" class="fa fa-check" aria-hidden="true"></i> Access to Airdrop-program
                                            </div>

                                            <div align="left" style="opacity:0.5;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;position:relative;top: 3px;margin-right: 10px" class="fa fa-minus" aria-hidden="true"></i> Dedicated support line
                                            </div>

                                            <div align="left" style="display: flex;opacity:0.5;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;position:relative;top: 3px;margin-right: 15px" class="fa fa-minus" aria-hidden="true"></i> <div>Individual offers for capital increase</div>
                                            </div>



                                            <?php
                                            if ($check == 1) {
                                                echo '<div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                        PROCESSING...
                                                    </div>';
                                            } else {
                                                if ($user->wallet_status > 1) {
                                                    echo '<div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                        COMPLETED
                                                    </div>';
                                                } else {
                                                    $modalId = ($user->phone == null || $user->email == null) ? "error-notification" : "get-identification2";
                                                    echo '<a style="margin-top: 50px;cursor:pointer;"
                                           data-modal-open="'.$modalId.'"
                                           class="common-Button Helm-Button common-Button common-Button--default Button-href "> Complete identification</a>';
                                                }
                                            }

                                            ?>


                                        </div>
                                    </div>
                                </div>

                                <div style="padding-right:30px !important;flex:1;" class="ContentBlock Box-root Box-background--white">
                                    <div>
                                        <div align="center" style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);margin-top: 30px;padding: 15px; padding-bottom: 40px"
                                             class="Card-root Card--radius--all Box-root Box-hideIfEmpty Box-background--white Margin-bottom--12">
                                            <div>
                                                <div style="width:100px;opacity:0.15;background: black; border-radius: 500px;">
                                                    <img src="/storage/dashboard/user.png" width="100" height="100">
                                                </div>
                                                <img style="top:-25px;left:35px;position: relative" src="/storage/dashboard/color_star.png" width="40" height="35">
                                            </div>

                                            <div style="font-size: 22px">
                                                Identified
                                            </div>

                                            <?php
                                            if ($user->wallet_status == 1) {
                                                echo '<div style="margin-top:10px;width:120px;background:#F3F1ED;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Not available
                                                </div>';
                                            } else if ($user->wallet_status == 3) {
                                                echo '<div style="color:white;margin-top:10px;width:130px;background:#6776DE;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Your user status
                                                </div>';
                                            } else {
                                                echo '<div style="margin-top:10px;width:120px;background:#F3F1ED;font-size: 14px;padding: 3px;text-align: center; border-radius: 20px">
                                                    Not completed
                                                </div>';
                                            }
                                            ?>


                                            <div style="margin-top:30px;width:300px;background:#F3F1ED;font-size: 18px;padding: 3px;text-align: center; border-radius: 20px">
                                                <i style="font-size:22px; margin-right: 5px; position: relative; top:2px;" class="fa fa-plus" aria-hidden="true"></i> <span style="position:relative; top:-1px;">Increase to daily profit by 0.1%</span>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 90%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Can be kept in your Wallet</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::KEPT_IN_WALLET_L3 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 90%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Single payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::SINGLE_PAYMENT_L3 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>


                                            <div style="display:flex;width:250px;margin-top:30px;">
                                                <div style="position:relative;width:8px;height:60px;border-radius: 2px;overflow:hidden;background: #F5F5F5;">
                                                    <div style=" position: absolute;bottom: 0; left: 0;background: #06b004; width: 100%; height: 90%; "></div>
                                                </div>

                                                <div align="left" style="padding-left: 15px">
                                                    <div style="font-size: 17px; opacity: 0.5; font-weight: 500">Monthly payment limit</div>
                                                    <div style="margin-top:5px;font-size: 22px; font-weight: 600">
                                                        <i class="fa fa-usd" aria-hidden="true"></i> {{ \App\Http\Utils\Constants::MONTHLY_PAYMENTS_L3 }} <span style="opacity: 0.5; font-size:12px;position: relative;top:-4px;">(crypto equivalent)</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div align="left" style="margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;color: #06b004;margin-right: 5px" class="fa fa-check" aria-hidden="true"></i> Access to Airdrop-program
                                            </div>

                                            <div align="left" style="margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;color: #06b004;margin-right: 5px" class="fa fa-check" aria-hidden="true"></i> Dedicated support line
                                            </div>

                                            <div align="left" style="display:flex;margin-top:30px;width:280px;font-size: 18px;">
                                                <i style="font-size:22px;color: #06b004;margin-right: 10px" class="fa fa-check" aria-hidden="true"></i> <div>Individual offers for capital increase</div>
                                            </div>


                                            <?php

                                            if ($check == 1) {
                                                echo '<div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                        PROCESSING...
                                                    </div>';
                                            } else {
                                                if ($user->wallet_status == 1) {
                                                    echo '<div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                        NOT AVAILABLE
                                                    </div>';
                                                }else if ($user->wallet_status == 3) {
                                                    echo '<div style="font-weight:500;margin-top:50px;width:150px;background:#F3F1ED;font-size: 15px;padding: 10px;text-align: center; border-radius: 20px">
                                                        COMPLETED
                                                    </div>';
                                                } else {
                                                    echo '<a style="margin-top: 50px;cursor:pointer;"
                                           data-modal-open="get-identification3"
                                           class="common-Button Helm-Button common-Button common-Button--default Button-href "> Complete identification</a>';
                                                }
                                            }


                                            ?>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div id="swipe-right" style="display:none;margin:20px;margin-top:60px;font-size:14px; opacity: 0.5" align="center">
                            Swipe right
                        </div>

                    </div>

                    <div style="margin:20px;margin-top:60px;font-size:14px; opacity: 0.5" align="center">
                        We do not store or share your data with third parties. This is confidential.
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
