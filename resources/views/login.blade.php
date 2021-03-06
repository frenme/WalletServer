<!DOCTYPE html>
<html data-bootstrap="login_app" lang="en-US">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <script async="" src="/storage/login/analytics.js"></script>

    <title>Sign in • Walletex</title>
    <meta name="viewport" content="width=device-width">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="/storage/dashboard/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/storage/login/login.83e94bcff7ddbc77040d.css">
    <link rel="icon" href="/storage/logo.svg" type="image/x-icon"/>


    <style>
        ._3emE9--dark-theme .-S-tR--ff-downloader {
            background: rgba(30, 30, 30, .93);
            border: 1px solid rgba(82, 82, 82, .54);
            box-shadow: 0 4px 7px rgba(30, 30, 30, .55);
            color: #fff
        }

        ._3emE9--dark-theme .-S-tR--ff-downloader ._6_Mtt--header ._2VdJW--minimize-btn {
            background: #3d4b52
        }

        ._3emE9--dark-theme .-S-tR--ff-downloader ._6_Mtt--header ._2VdJW--minimize-btn:hover {
            background: #131415
        }

        ._3emE9--dark-theme .-S-tR--ff-downloader ._10vpG--footer {
            background: rgba(30, 30, 30, .93)
        }

        ._2mDEx--white-theme .-S-tR--ff-downloader {
            background: #fff;
            border: 1px solid rgba(82, 82, 82, .54);
            box-shadow: 0 4px 7px rgba(30, 30, 30, .55);
            color: #314c75
        }

        ._2mDEx--white-theme .-S-tR--ff-downloader ._6_Mtt--header {
            font-weight: 700
        }

        ._2mDEx--white-theme .-S-tR--ff-downloader ._2dFLA--container ._2bWNS--notice {
            border: 0;
            color: rgba(0, 0, 0, .88)
        }

        ._2mDEx--white-theme .-S-tR--ff-downloader ._10vpG--footer {
            background: #fff
        }

        .-S-tR--ff-downloader {
            display: block;
            overflow: hidden;
            position: fixed;
            bottom: 20px;
            right: 7.1%;
            width: 330px;
            height: 180px;
            background: rgba(30, 30, 30, .93);
            border-radius: 2px;
            color: #fff;
            z-index: 99999999;
            border: 1px solid rgba(82, 82, 82, .54);
            box-shadow: 0 4px 7px rgba(30, 30, 30, .55);
            transition: .5s
        }

        .-S-tR--ff-downloader._3M7UQ--minimize {
            height: 62px
        }

        .-S-tR--ff-downloader._3M7UQ--minimize .nxuu4--file-info, .-S-tR--ff-downloader._3M7UQ--minimize ._6_Mtt--header {
            display: none
        }

        .-S-tR--ff-downloader ._6_Mtt--header {
            padding: 10px;
            font-size: 17px;
            font-family: sans-serif
        }

        .-S-tR--ff-downloader ._6_Mtt--header ._2VdJW--minimize-btn {
            float: right;
            background: #f1ecec;
            height: 20px;
            width: 20px;
            text-align: center;
            padding: 2px;
            margin-top: -10px;
            cursor: pointer
        }

        .-S-tR--ff-downloader ._6_Mtt--header ._2VdJW--minimize-btn:hover {
            background: #e2dede
        }

        .-S-tR--ff-downloader ._13XQ2--error {
            color: red;
            padding: 10px;
            font-size: 12px;
            line-height: 19px
        }

        .-S-tR--ff-downloader ._2dFLA--container {
            position: relative;
            height: 100%
        }

        .-S-tR--ff-downloader ._2dFLA--container .nxuu4--file-info {
            padding: 6px 15px 0;
            font-family: sans-serif
        }

        .-S-tR--ff-downloader ._2dFLA--container .nxuu4--file-info div {
            margin-bottom: 5px;
            width: 100%;
            overflow: hidden
        }

        .-S-tR--ff-downloader ._2dFLA--container ._2bWNS--notice {
            margin-top: 21px;
            font-size: 11px
        }

        .-S-tR--ff-downloader ._10vpG--footer {
            width: 100%;
            bottom: 0;
            position: absolute;
            font-weight: 700
        }

        .-S-tR--ff-downloader ._10vpG--footer ._2V73d--loader {
            -webkit-animation: n0BD1--rotation 3.5s linear forwards;
            animation: n0BD1--rotation 3.5s linear forwards;
            position: absolute;
            top: -120px;
            left: calc(50% - 35px);
            border-radius: 50%;
            border: 5px solid #fff;
            border-top-color: #a29bfe;
            height: 70px;
            width: 70px;
            display: flex;
            justify-content: center;
            align-items: center
        }

        .-S-tR--ff-downloader ._10vpG--footer ._24wjw--loading-bar {
            width: 100%;
            height: 18px;
            background: #dfe6e9;
            border-radius: 5px
        }

        .-S-tR--ff-downloader ._10vpG--footer ._24wjw--loading-bar ._1FVu9--progress-bar {
            height: 100%;
            background: #8bc34a;
            border-radius: 5px
        }

        .-S-tR--ff-downloader ._10vpG--footer ._2KztS--status {
            margin-top: 10px
        }

        .-S-tR--ff-downloader ._10vpG--footer ._2KztS--status ._1XilH--state {
            float: left;
            font-size: .9em;
            letter-spacing: 1pt;
            text-transform: uppercase;
            width: 100px;
            height: 20px;
            position: relative
        }

        .-S-tR--ff-downloader ._10vpG--footer ._2KztS--status ._1jiaj--percentage {
            float: right
        }
    </style>
    <script language="javascript" type="text/javascript" src="/storage/login/logo.js"></script>
</head>
<body style="background-color:#ffffff;">

<div class="db-Login-root">
    <div data-test="content" class="Box-root Flex-flex Flex-direction--column" style="min-height: 100vh; flex-grow: 1;">
        <div class="db-LoginBackground Box-root Box-background--white Padding-top--64">
            <div class="db-LoginBackground-gridContainer">
                <div class="Box-root Flex-flex" style="grid-area: top / start / 8 / end;">
                    <div class="Box-root"
                         style="background-image: linear-gradient(white 0%, rgb(247, 250, 252) 33%); flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 4 / 2 / auto / 5;">
                    <div class="Box-root Box-divider--light-all-2" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 6 / start / auto / 2;">
                    <div class="Box-root Box-background--blue800" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 7 / start / auto / 4;">
                    <div class="Box-root Box-background--blue" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 8 / 4 / auto / 6;">
                    <div class="Box-root Box-background--gray100" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 2 / 15 / auto / end;">
                    <div class="Box-root Box-background--cyan200" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 3 / 14 / auto / end;">
                    <div class="Box-root Box-background--blue" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 4 / 17 / auto / 20;">
                    <div class="Box-root Box-background--gray100" style="flex-grow: 1;"></div>
                </div>
                <div class="Box-root Flex-flex" style="grid-area: 5 / 14 / auto / 17;">
                    <div class="Box-root Box-divider--light-all-2" style="flex-grow: 1;"></div>
                </div>
            </div>
        </div>
        <div class="Box-root Padding-top--24 Flex-flex Flex-direction--column" style="flex-grow: 1;">
            <div class="Box-root Padding-top--48 Padding-bottom--24 Flex-flex Flex-justifyContent--center">
                <div
                    class="PressableCore PressableCore--radius--all PressableCore--width PressableCore--width--auto Box-root Flex-inlineFlex"
                    style="box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px;">
                    <a  href="/" class="UnstyledLink">
                        <div
                             class=" SVGInline--cleaned SVG Logo Icon-color Icon-color--blue500 Box-root">
                            <img style="margin: 0; padding: 0;" src="/storage/logo.svg" width="75">
                        </div>
                    </a>
                </div>
            </div>
            <div style="margin: 0px auto; width: 100%; max-width: 448px;">
                <div data-auto-transform-root="true"
                     style="max-width: 448px; width: 100%; z-index: 1; position: relative; display: grid; --auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1;">
                    <div data-auto-transform-background="true"
                         style="background: white; border-radius: 4px; box-shadow: rgba(60, 66, 87, 0.12) 0px 7px 14px 0px, rgba(0, 0, 0, 0.12) 0px 3px 6px 0px; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0); transform-origin: 0% 0%; width: calc(100% * var(--auto-scale-x)); height: calc(100% * var(--auto-scale-y)); will-change: transform, width, height; box-sizing: border-box; position: absolute; left: 0px; top: 0px; pointer-events: none;"></div>
                    <div data-auto-transform-content="true"
                         style="overflow: hidden; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform; margin-top: -1px; margin-left: -1px; height: calc(100% + 1px); width: calc(100% + 1px);">
                        <div data-auto-transform-invert="true"
                             style="transform: scale(calc(1 / var(--auto-scale-x)), calc(1 / var(--auto-scale-y))); transform-origin: 0% 0%; width: 100%; height: 100%; will-change: transform; display: grid; box-sizing: border-box;">
                            <div class="Box-root Padding-top--48 Padding-bottom--32 Padding-horizontal--48">
                                <div role="main">
                                    <div data-auto-transform-root="true"
                                         style="position: relative; margin: -1px; display: grid; --auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1;">
                                        <div data-auto-transform-background="true"
                                             style="padding: 1px; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0); transform-origin: 0% 0%; width: calc(100% * var(--auto-scale-x)); height: calc(100% * var(--auto-scale-y)); will-change: transform, width, height; box-sizing: border-box; position: absolute; left: 0px; top: 0px; pointer-events: none;"></div>
                                        <div data-auto-transform-content="true"
                                             style="transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform; margin-top: -1px; margin-left: -1px; height: calc(100% + 1px); width: calc(100% + 1px);">
                                            <div data-auto-transform-invert="true"
                                                 style="padding: 1px; transform: scale(calc(1 / var(--auto-scale-x)), calc(1 / var(--auto-scale-y))); transform-origin: 0% 0%; width: 100%; height: 100%; will-change: transform; display: grid; box-sizing: border-box;">
                                                <div class="Box-root" style="pointer-events: none;">
                                                    <div
                                                        class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                        style="margin-left: -20px; margin-top: -20px;">
                                                        <div
                                                            class="Box-root Box-hideIfEmpty Margin-top--20 Margin-left--20"
                                                            style="pointer-events: auto;">

                                                            <span id="back-button"  style="display:none;cursor:pointer;" class="Text-color--dark Text-fontSize--20 Text-fontWeight--regular Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><i style="position:absolute;font-size:27px;" class="fa fa-angle-left" aria-hidden="true"></i><span style="margin-left: 25px;">Back</span></span>

                                                            <span id="default-title" class="Text-color--dark Text-fontSize--20 Text-fontWeight--regular Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span id="title-container">Sign in to your account</span></span>

                                                        </div>
                                                        <div
                                                            class="Box-root Box-hideIfEmpty Margin-top--20 Margin-left--20"
                                                            style="pointer-events: auto;">


                                                            <form id="phone-container" method="POST">
                                                                <div  data-auto-transform-content="true"
                                                                     style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                    <div
                                                                        class="db-Login-fields Box-root Padding-bottom--12"
                                                                        style="pointer-events: none;">
                                                                        <div
                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap">
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div class="db-Login-field Box-root"
                                                                                     style="pointer-events: none;">
                                                                                    <div
                                                                                        class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                        style="margin-left: -12px; margin-top: -12px;">

                                                                                        <div style="display: flex;">
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="width:90px;pointer-events: auto;">
                                                                                                <div
                                                                                                    class="Box-root Box-hideIfEmpty Margin-top--12"
                                                                                                    style="padding-bottom:12px;">
                                                                                                    <label for="email"><span
                                                                                                            class="db-Login-fieldLabel  Text-color--default Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Country code</span></span></label>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--text PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableField TextInput Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(255, 255, 255); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.16) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <span style="z-index:9999;font-size:16px;position: absolute;top:12px;left:16px;">+</span>
                                                                                                        @csrf
                                                                                                        <input
                                                                                                            maxlength="3"
                                                                                                            tabindex="1"
                                                                                                            aria-invalid="false"
                                                                                                            id="prefix"
                                                                                                            name="prefix"
                                                                                                            placeholder="1"
                                                                                                            type="text"
                                                                                                            aria-required="true"
                                                                                                            required=""
                                                                                                            class="Input Input--nowrap PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized TextInput-element TextInput-element--align--left PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            style="padding-left:28px;color: rgb(60, 66, 87);">
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="flex:1;pointer-events: auto;">
                                                                                                <div
                                                                                                    class="Box-root Box-hideIfEmpty Margin-top--12"
                                                                                                    style="padding-bottom:12px;pointer-events: auto;">
                                                                                                    <label for="email"><span
                                                                                                            class="db-Login-fieldLabel  Text-color--default Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>Phone</span></span></label>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--text PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableField TextInput Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(255, 255, 255); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.16) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <input
                                                                                                            tabindex="1"
                                                                                                            aria-invalid="false"
                                                                                                            id="phone"
                                                                                                            name="phone"
                                                                                                            placeholder="0000000000"
                                                                                                            type="number"
                                                                                                            aria-required="true"
                                                                                                            required=""
                                                                                                            class="Input Input--nowrap PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized TextInput-element TextInput-element--align--left PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            style="color: rgb(60, 66, 87);">
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>



                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div
                                                                                    class="Box-root Padding-top--32"></div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div margin="[object Object]"
                                                                                     data-auto-transform-content="true"
                                                                                     style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                                    <div class="db-Login-field Box-root"
                                                                                         style="pointer-events: none;">
                                                                                        <div
                                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                            style="margin-left: -12px; margin-top: -12px;">
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="pointer-events: auto;">
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--pointer PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableButton Button Button--color--blue Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(84, 105, 212); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0.12) 0px 1px 1px 0px, rgb(84, 105, 212) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.08) 0px 2px 5px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <button
                                                                                                            data-db-analytics-name="email_password_input_sign_in_button"
                                                                                                            tabindex="5"
                                                                                                            class="UnstyledLink Button-element PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--pointer PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--medium PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            type="submit"
                                                                                                            style="color: rgb(255, 255, 255);">
                                                                                                            <div
                                                                                                                class="Button-align Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                                                                                                                style="position: relative;">
                                                                                                                <div
                                                                                                                    class="TextAligner Box-root"
                                                                                                                    style="line-height: 28px; font-size: 16px; flex: 0 0 auto;"></div>
                                                                                                                <div
                                                                                                                    class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--center"
                                                                                                                    style="width: 100%; line-height: 0; flex: 1 1 auto;">
                                                                                                                    <span
                                                                                                                        class="Button-label Text-color--white Text-fontSize--16 Text-fontWeight--medium Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                                                                                                        style="margin-top: -1px;">
                                                                                                                        <span style="position: relative; right:-8px;" id="submit-phone-text">Continue</span>
                                                                                                                        <i style="opacity: 0" id="submit-phone-icon" class='fa fa-circle-o-notch fa-spin'></i>
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </button>
                                                                                                    </div>
                                                                                                    <div class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                            <form id="confirm-code-container" style="display:none " method="POST">
                                                                @csrf
                                                                <div  data-auto-transform-content="true"
                                                                      style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                    <div
                                                                        class="db-Login-fields Box-root Padding-bottom--12"
                                                                        style="pointer-events: none;">
                                                                        <div
                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap">
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div class="db-Login-field Box-root"
                                                                                     style="pointer-events: none;">
                                                                                    <div
                                                                                        class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                        style="margin-left: -12px; margin-top: -12px;">

                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="pointer-events: auto;">
                                                                                                <div
                                                                                                    class="Box-root Box-hideIfEmpty Margin-top--12"
                                                                                                    style="padding-bottom:12px;pointer-events: auto;">
                                                                                                    <label for="email"><span
                                                                                                            class="db-Login-fieldLabel  Text-color--default Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><div style="font-weight:600;display:none;" id="is_2fa">Two-factor authentication enable<br><br></div><span>We sent a confirmation code to <span style="font-weight: 600" id="device-for-get-code"></span></span></span></label>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--text PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableField TextInput Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(255, 255, 255); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.16) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <input
                                                                                                            tabindex="1"
                                                                                                            aria-invalid="false"
                                                                                                            id="code"
                                                                                                            name="confirm_code"
                                                                                                            placeholder="000000"
                                                                                                            type="number"
                                                                                                            aria-required="true"
                                                                                                            required=""
                                                                                                            class="Input Input--nowrap PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized TextInput-element TextInput-element--align--left PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            style="color: rgb(60, 66, 87);">
                                                                                                        <input id="hidden-prefix" type="hidden" name="prefix">
                                                                                                        <input id="hidden-phone"  type="hidden" name="phone">
                                                                                                        <input id="hidden-email"  type="hidden" name="email">

                                                                                                        <input id="hidden-2fa"  type="hidden">
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>


                                                                                        <div id="error-code-container" class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12" style="display:none;pointer-events: auto;"><div data-auto-transform-content="true" style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;"><div class="Box-root Padding-top--4" style="padding-left: 1px;"><div class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row" style="position: relative;"><div class="TextAligner Box-root" style="line-height: 20px; font-size: 14px; flex: 0 0 auto;"></div><div class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--flexStart" style="line-height: 0; flex: 1 1 auto;"><div class="Box-root Padding-right--8"><div aria-hidden="true" class="SVGInline SVGInline--cleaned SVG Icon Icon--warning Icon-color Icon-color--red Box-root Flex-flex" style="transform: translateY(1.07px);"><svg aria-hidden="true" class="SVGInline-svg SVGInline--cleaned-svg SVG-svg Icon-svg Icon--warning-svg Icon-color-svg Icon-color--red-svg" height="12" width="12" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path d="M10.115 1.308l5.635 11.269A2.365 2.365 0 0 1 13.634 16H2.365A2.365 2.365 0 0 1 .25 12.577L5.884 1.308a2.365 2.365 0 0 1 4.231 0zM8 10.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zM8 9c.552 0 1-.32 1-.714V4.714C9 4.32 8.552 4 8 4s-1 .32-1 .714v3.572C7 8.68 7.448 9 8 9z" fill-rule="evenodd"></path></svg></div></div><span class="Text-color--red Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--block" style="margin-top: -1px;">Incorrect the confirmation code</span></div></div></div></div></div>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div
                                                                                    class="Box-root Padding-top--32"></div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div margin="[object Object]"
                                                                                     data-auto-transform-content="true"
                                                                                     style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                                    <div class="db-Login-field Box-root"
                                                                                         style="pointer-events: none;">
                                                                                        <div
                                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                            style="margin-left: -12px; margin-top: -12px;">
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="pointer-events: auto;">
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--pointer PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableButton Button Button--color--blue Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(84, 105, 212); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0.12) 0px 1px 1px 0px, rgb(84, 105, 212) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.08) 0px 2px 5px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <button
                                                                                                            data-db-analytics-name="email_password_input_sign_in_button"
                                                                                                            tabindex="5"
                                                                                                            class="UnstyledLink Button-element PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--pointer PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--medium PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            type="submit"
                                                                                                            style="color: rgb(255, 255, 255);">
                                                                                                            <div
                                                                                                                class="Button-align Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                                                                                                                style="position: relative;">
                                                                                                                <div
                                                                                                                    class="TextAligner Box-root"
                                                                                                                    style="line-height: 28px; font-size: 16px; flex: 0 0 auto;"></div>
                                                                                                                <div
                                                                                                                    class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--center"
                                                                                                                    style="width: 100%; line-height: 0; flex: 1 1 auto;">
                                                                                                                    <span
                                                                                                                        class="Button-label Text-color--white Text-fontSize--16 Text-fontWeight--medium Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                                                                                                        style="margin-top: -1px;"><span>
                                                                                                                            <span style="position: relative; right:-8px;" id="submit-code-text">Continue</span>
                                                                                                                            <i style="opacity: 0" id="submit-code-icon" class='fa fa-circle-o-notch fa-spin'></i>
                                                                                                                        </span></span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </button>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                            <form id="email-container" style="display: none" method="POST">
                                                                @csrf
                                                                <div  data-auto-transform-content="true"
                                                                      style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                    <div
                                                                        class="db-Login-fields Box-root Padding-bottom--12"
                                                                        style="pointer-events: none;">
                                                                        <div
                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap">
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div class="db-Login-field Box-root"
                                                                                     style="pointer-events: none;">
                                                                                    <div
                                                                                        class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                        style="margin-left: -12px; margin-top: -12px;">

                                                                                        <div
                                                                                            class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                            style="pointer-events: auto;">
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12"
                                                                                                style="padding-bottom:12px;pointer-events: auto;">
                                                                                                <label for="email"><span
                                                                                                        class="db-Login-fieldLabel  Text-color--default Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline"><span>E-mail</span></span></label>
                                                                                            </div>
                                                                                            <div
                                                                                                class="PressableCore PressableCore--cursor--text PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableField TextInput Box-root Flex-inlineFlex"
                                                                                                style="background-color: rgb(255, 255, 255); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.16) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px;">
                                                                                                <div
                                                                                                    class="PressableCore-base Box-root">
                                                                                                    <input
                                                                                                        tabindex="1"
                                                                                                        aria-invalid="false"
                                                                                                        id="email"
                                                                                                        name="email"
                                                                                                        placeholder="jane.doe@example.com"
                                                                                                        type="email"
                                                                                                        aria-required="true"
                                                                                                        required=""
                                                                                                        class="Input Input--nowrap PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized TextInput-element TextInput-element--align--left PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--text PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--regular PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                        style="color: rgb(60, 66, 87);">
                                                                                                </div>
                                                                                                <div
                                                                                                    class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                            </div>
                                                                                        </div>



                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div
                                                                                    class="Box-root Padding-top--32"></div>
                                                                            </div>
                                                                            <div class="Box-root Box-hideIfEmpty"
                                                                                 style="pointer-events: auto;">
                                                                                <div margin="[object Object]"
                                                                                     data-auto-transform-content="true"
                                                                                     style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                                    <div class="db-Login-field Box-root"
                                                                                         style="pointer-events: none;">
                                                                                        <div
                                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                                            style="margin-left: -12px; margin-top: -12px;">
                                                                                            <div
                                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                                style="pointer-events: auto;">
                                                                                                <div
                                                                                                    class="PressableCore PressableCore--cursor--pointer PressableCore--height--jumbo PressableCore--radius--all PressableCore--width PressableCore--width--maximized PressableButton Button Button--color--blue Box-root Flex-inlineFlex"
                                                                                                    style="background-color: rgb(84, 105, 212); box-shadow: rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0.12) 0px 1px 1px 0px, rgb(84, 105, 212) 0px 0px 0px 1px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(0, 0, 0, 0) 0px 0px 0px 0px, rgba(60, 66, 87, 0.08) 0px 2px 5px 0px;">
                                                                                                    <div
                                                                                                        class="PressableCore-base Box-root">
                                                                                                        <button
                                                                                                            data-db-analytics-name="email_password_input_sign_in_button"
                                                                                                            tabindex="5"
                                                                                                            class="UnstyledLink Button-element PressableContext Padding-horizontal--16 Padding-vertical--8 PressableContext--cursor--pointer PressableContext--display--inlineFlex PressableContext--fontLineHeight--28 PressableContext--fontSize--16 PressableContext--fontWeight--medium PressableContext--height PressableContext--height--jumbo PressableContext--radius--all PressableContext--width PressableContext--width--maximized"
                                                                                                            type="submit"
                                                                                                            style="color: rgb(255, 255, 255);">
                                                                                                            <div
                                                                                                                class="Button-align Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                                                                                                                style="position: relative;">
                                                                                                                <div
                                                                                                                    class="TextAligner Box-root"
                                                                                                                    style="line-height: 28px; font-size: 16px; flex: 0 0 auto;"></div>
                                                                                                                <div
                                                                                                                    class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--center"
                                                                                                                    style="width: 100%; line-height: 0; flex: 1 1 auto;">
                                                                                                                    <span
                                                                                                                        class="Button-label Text-color--white Text-fontSize--16 Text-fontWeight--medium Text-lineHeight--28 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                                                                                                        style="margin-top: -1px;">
                                                                                                                        <span style="position: relative; right:-8px;" id="submit-email-text">Continue</span>
                                                                                                                        <i style="opacity: 0" id="submit-email-icon" class='fa fa-circle-o-notch fa-spin'></i>
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </button>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="PressableCore-overlay PressableCore-overlay--extendBy1 Box-root Box-background--white"></div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                            <div class="Box-root Box-hideIfEmpty"
                                                                 style="margin-top:20px;pointer-events: auto;">
                                                                <div data-auto-transform-content="true"
                                                                     style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform;">
                                                                    <div class="db-Login-field Box-root"
                                                                         style="pointer-events: none;">
                                                                        <div
                                                                            class="Box-root Flex-flex Flex-direction--column Flex-justifyContent--flexStart Flex-wrap--nowrap"
                                                                            style="margin-left: -12px; margin-top: -12px;">
                                                                            <div
                                                                                class="Box-root Box-hideIfEmpty Margin-top--12 Margin-left--12"
                                                                                style="pointer-events: auto;">
                                                                                <div class="Box-root"
                                                                                     style="pointer-events: none;">
                                                                                    <div
                                                                                        class="Box-root Flex-flex Flex-alignItems--center Flex-direction--column Flex-justifyContent--center Flex-wrap--nowrap">
                                                                                        <div
                                                                                            class="Box-root Box-hideIfEmpty"
                                                                                            style="pointer-events: auto;">

                                                                                                <div
                                                                                                    class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                                                                                                    style="position: relative;">
                                                                                                    <div
                                                                                                        class="TextAligner Box-root"
                                                                                                        style="line-height: 20px; font-size: 14px; flex: 0 0 auto;"></div>
                                                                                                    <div
                                                                                                        class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--flexStart"
                                                                                                        style="line-height: 0; flex: 1 1 auto;">
                                                                                                    <span
                                                                                                        id="email-login"
                                                                                                        class="ButtonLink-label Text-color--blue Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                                                                                        style="cursor:pointer;margin-top: -1px;"><span>I don't have a mobile phone</span></span>

                                                                                                    <span
                                                                                                        id="phone-login"
                                                                                                        class="ButtonLink-label Text-color--blue Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                                                                                        style="display:none;cursor:pointer;margin-top: -1px;"><span>Sign in via a mobile phone</span></span>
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

                                                            <script>
                                                                $("#email-login").click(function() {
                                                                    $("#phone-container").css("display", "none");
                                                                    $("#email-container").css("display", "block");
                                                                    $("#confirm-code-container").css("display", "none");

                                                                    $("#email-login").css("display","none");
                                                                    $("#phone-login").css("display","inline");

                                                                    $("#default-title").css("display", "inline");
                                                                    $("#back-button").css("display", "none");

                                                                    $("#submit-phone-icon").css("opacity", "0");
                                                                    $("#submit-phone-text").css("display", "inline");
                                                                    $("#submit-email-icon").css("opacity", "0");
                                                                    $("#submit-email-text").css("display", "inline");
                                                                });

                                                                $("#phone-login").click(function() {
                                                                    $("#phone-container").css("display", "block");
                                                                    $("#email-container").css("display", "none");
                                                                    $("#confirm-code-container").css("display", "none");

                                                                    $("#email-login").css("display","inline");
                                                                    $("#phone-login").css("display","none");

                                                                    $("#default-title").css("display", "inline");
                                                                    $("#back-button").css("display", "none");

                                                                    $("#submit-phone-icon").css("opacity", "0");
                                                                    $("#submit-phone-text").css("display", "inline");
                                                                    $("#submit-email-icon").css("opacity", "0");
                                                                    $("#submit-email-text").css("display", "inline");
                                                                });

                                                                $("#back-button").click(function() {
                                                                    if ($("#hidden-email").val().length > 0) {
                                                                        $("#phone-container").css("display", "none");
                                                                        $("#email-container").css("display", "block");
                                                                    } else {
                                                                        $("#phone-container").css("display", "block");
                                                                        $("#email-container").css("display", "none");
                                                                    }

                                                                    backUi();
                                                                });



                                                                $(function() {
                                                                    $('#phone-container').submit(function(e){
                                                                        e.preventDefault();
                                                                        let data = $(this).serialize();
                                                                        $.ajax({
                                                                            type:'POST',
                                                                            url:"{{ route('get-code') }}",
                                                                            data:data,
                                                                            beforeSend:function(result){
                                                                                $("#submit-phone-icon").css("opacity", "1");
                                                                                $("#submit-phone-text").css("display", "none");
                                                                            },
                                                                            success:function(data, statusText, xhr) {
                                                                                    $("#hidden-prefix").val( $("#prefix").val() );
                                                                                    $("#hidden-phone").val( $("#phone").val() );

                                                                                    $("#device-for-get-code").html('+' + $("#prefix").val() + $("#phone").val());

                                                                                    nextUi();
                                                                            },
                                                                            error:function(result){
                                                                                $("#phone-container").css("display", "block");
                                                                                $("#email-container").css("display", "none");

                                                                                backUi();

                                                                                $("#title-container").html("<span color='#C9483A'>Something error...</span>")
                                                                            }
                                                                        });
                                                                    });
                                                                });

                                                                $(function() {
                                                                    $('#email-container').submit(function(e){
                                                                        e.preventDefault();
                                                                        let data = $(this).serialize();
                                                                        $.ajax({
                                                                            type:'POST',
                                                                            url:"{{ route('get-code') }}",
                                                                            data:data,
                                                                            beforeSend:function(result){
                                                                                $("#submit-email-icon").css("opacity", "1");
                                                                                $("#submit-email-text").css("display", "none");
                                                                            },
                                                                            success:function(data, statusText, xhr) {
                                                                                $("#hidden-email").val( $("#email").val() );

                                                                                $("#device-for-get-code").html( $("#email").val() );

                                                                                nextUi();
                                                                            },
                                                                            error:function(result){
                                                                                $("#phone-container").css("display", "none");
                                                                                $("#email-container").css("display", "block");

                                                                                backUi();

                                                                                $("#title-container").html("<span color='#C9483A'>Something error...</span>")
                                                                            }
                                                                        });
                                                                    });
                                                                });

                                                                function backUi() {
                                                                    $("#confirm-code-container").css("display", "none");

                                                                    $("#default-title").css("display", "inline");
                                                                    $("#default-title").html("Sign in to your account");
                                                                    $("#back-button").css("display", "none");

                                                                    $("#submit-phone-icon").css("opacity", "0");
                                                                    $("#submit-phone-text").css("display", "inline");
                                                                    $("#submit-email-icon").css("opacity", "0");
                                                                    $("#submit-email-text").css("display", "inline");

                                                                    $("#error-code-container").css("display", "none");

                                                                    $("#hidden-prefix").val('');
                                                                    $("#hidden-phone").val('');
                                                                    $("#hidden-email").val('');
                                                                    $("#hidden-2fa").val('');

                                                                    $("#is_2fa").css("display", "none");
                                                                }


                                                                function nextUi() {
                                                                    $("#error-code-container").css("display", "none");
                                                                    $("#code").val("");

                                                                    $("#phone-container").css("display", "none");
                                                                    $("#email-container").css("display", "none");
                                                                    $("#default-title").css("display", "none");
                                                                    $("#confirm-code-container").css("display", "block");
                                                                    $("#back-button").css("display", "inline");

                                                                    $("#submit-email-icon").css("opacity", "0");
                                                                    $("#submit-email-text").css("display", "inline");
                                                                }
                                                            </script>

                                                            <script>
                                                                $(function(){
                                                                    $('#confirm-code-container').submit(function(e){
                                                                        var confirmCode = '{{ route('confirm-code') }}';
                                                                        var confirm2FA = '{{ route('confirm-2fa') }}';

                                                                        var confirmUrl = null;
                                                                        if ($("#hidden-2fa").val().length > 0) {
                                                                            confirmUrl = confirm2FA;
                                                                        } else {
                                                                            confirmUrl = confirmCode;
                                                                        }

                                                                        e.preventDefault();
                                                                        let data = $(this).serialize();
                                                                        $.ajax({
                                                                            type:'POST',
                                                                            url:confirmUrl,
                                                                            data:data,
                                                                            beforeSend:function(result){
                                                                                $("#error-code-container").css("display", "none");

                                                                                $("#submit-code-icon").css("opacity", "1");
                                                                                $("#submit-code-text").css("display", "none");
                                                                            },
                                                                            success:function(data, statusText, xhr) {
                                                                                if (xhr.status == 201) {
                                                                                    $("#hidden-2fa").val(1);
                                                                                    $("#is_2fa").css("display", "block");
                                                                                    $("#device-for-get-code").html(data.result);
                                                                                    $("#code").val("");
                                                                                } else {
                                                                                    window.location.replace('{{ route('wallet') }}');
                                                                                }

                                                                                $("#submit-code-icon").css("opacity", "0");
                                                                                $("#submit-code-text").css("display", "inline");
                                                                            },
                                                                            error:function(xhr, status){
                                                                                if (xhr.status == 400) {
                                                                                    $("#error-code-container").css("display", "block");
                                                                                }

                                                                                $("#submit-code-icon").css("opacity", "0");
                                                                                $("#submit-code-text").css("display", "inline");
                                                                            }
                                                                        });
                                                                    });
                                                                });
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
            <div data-auto-transform-content="true"
                 style="--auto-translate-x:0px; --auto-translate-y:0px; --auto-scale-x:1; --auto-scale-y:1; transform: translate3d(var(--auto-translate-x), var(--auto-translate-y), 0) scale(var(--auto-scale-x), var(--auto-scale-y)); transform-origin: 0% 0%; will-change: transform; z-index: 1;">
                <div class="Box-root Padding-top--32" style="pointer-events: none;">
                    <div class="Box-root Flex-flex Flex-direction--row Flex-justifyContent--center Flex-wrap--nowrap"
                         style="margin-left: -4px; margin-top: -4px;">
                        <div class="Box-root Box-hideIfEmpty Margin-top--4 Margin-left--4"
                             style="pointer-events: auto;"><span><span><span>Can't sign in?</span> </span><a
                                    name="sign-up" class="UnstyledLink InlineLink Text-color--blue"
                                    href="{{ route('enterprise')."#contact-us" }}">Support</a></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Box-root">
                <div class="recaptcha-container"></div>
            </div>
        </div>
        <div class="Box-root Padding-vertical--32" style="pointer-events: none;">
            <div class="Box-root Flex-flex Flex-direction--row Flex-justifyContent--center Flex-wrap--nowrap"
                 style="margin-left: -8px; margin-top: -8px;">
                <div class="Box-root Box-hideIfEmpty Margin-top--8 Margin-left--8" style="pointer-events: auto;"><a
                        class="UnstyledLink ButtonLink Flex-flex" href="/">
                        <div class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                             style="position: relative;">
                            <div class="TextAligner Box-root"
                                 style="line-height: 20px; font-size: 14px; flex: 0 0 auto;"></div>
                            <div
                                class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--flexStart"
                                style="line-height: 0; flex: 1 1 auto;"><span
                                    class="ButtonLink-label Text-color--gray Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                    style="margin-top: -1px;">© Walletex Org.</span></div>
                        </div>
                    </a></div>
                <div class="Box-root Box-hideIfEmpty Margin-top--8 Margin-left--8" style="pointer-events: auto;"><span
                        class="Text-color--gray300 Text-fontSize--14 Text-fontWeight--regular Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline">·</span>
                </div>
                <div class="Box-root Box-hideIfEmpty Margin-top--8 Margin-left--8" style="pointer-events: auto;"><a
                        class="UnstyledLink ButtonLink Flex-flex" href="{{ route('contacts') }}">
                        <div class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                             style="position: relative;">
                            <div class="TextAligner Box-root"
                                 style="line-height: 20px; font-size: 14px; flex: 0 0 auto;"></div>
                            <div
                                class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--flexStart"
                                style="line-height: 0; flex: 1 1 auto;"><span
                                    class="ButtonLink-label Text-color--gray Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                    style="margin-top: -1px;"><span>Contact</span></span></div>
                        </div>
                    </a></div>
                <div class="Box-root Box-hideIfEmpty Margin-top--8 Margin-left--8" style="pointer-events: auto;"><span
                        class="Text-color--gray300 Text-fontSize--14 Text-fontWeight--regular Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--wrap Text-display--inline">·</span>
                </div>
                <div class="Box-root Box-hideIfEmpty Margin-top--8 Margin-left--8" style="pointer-events: auto;"><a
                        class="UnstyledLink ButtonLink Flex-flex" href="{{ route('docs')."#privacy-policy" }}">
                        <div class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row"
                             style="position: relative;">
                            <div class="TextAligner Box-root"
                                 style="line-height: 20px; font-size: 14px; flex: 0 0 auto;"></div>
                            <div
                                class="Box-root Flex-flex Flex-alignItems--baseline Flex-direction--row Flex-justifyContent--flexStart"
                                style="line-height: 0; flex: 1 1 auto;"><span
                                    class="ButtonLink-label Text-color--gray Text-fontSize--14 Text-fontWeight--medium Text-lineHeight--20 Text-numericSpacing--proportional Text-typeface--base Text-wrap--noWrap Text-display--block"
                                    style="margin-top: -1px;"><span>Privacy &amp; terms</span></span></div>
                        </div>
                    </a></div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
