<?php
use App\Models\User;
use Illuminate\Support\Facades\Session;

try {
    $refer1_id = ($_GET['r'] - 1000) / 17;
    $exists = User::query()->where('id', $refer1_id)->exists();
    if ($exists) {
        Session::put('refer1_id', $refer1_id);
        echo "
               <script>
                   location.replace('/');
               </script>
               ";
    }
} catch (Exception $ex) {
}
?>
    <!DOCTYPE html>
<html class="MktRoot" lang="en-us" style="--scrollbarWidth:0px;">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <script type="text/javascript" async="" src="/storage/js"></script>
    <link rel="icon" href="/storage/logo.svg" type="image/x-icon"/>
    <script>
        window.__capturedErrors = [];
        window.onerror = function (message, url, line, column, error) {
            __capturedErrors.push(error);
        };
        window.onunhandledrejection = function (evt) {
            __capturedErrors.push(evt.reason);
        }
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
          content="Online keeping crypto for you. Use Walletex's system platform to accept and sending payments online for easy-to-use.">
    <title>Online keeping cryptocurrency for you • Walletex</title>
    <meta name="format-detection" content="telephone=no">
    <meta property="og:title" content="Online keeping cryptocurrency for you • Walletex">
    <meta property="og:description"
          content="Online keeping crypto for you. Use Walletex's system platform to accept and sending payments online for easy-to-use.">
    <meta name="og:url" content="https://walletex.org/">
    <script>
        new MutationObserver(e => {
            for (const d of e) if (d.addedNodes) for (const e of d.addedNodes) e instanceof HTMLLinkElement && void 0 !== e.dataset.jsLazyStyle && e.addEventListener("load", function () {
                this.media = "all"
            })
        }).observe(document.head, {childList: !0});
    </script>
    <link rel="preload" href="/storage/d5dd9f5d.woff2" as="font" crossorigin="">
    <link rel="stylesheet" href="/storage/style.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/GradientLegend-d242679f28f68054c843.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/InfraGraphic-d8d31e12f2b12118404f.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/CardGraphic-9ac50bbd1324863addfc.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/PostmatesCardDesign-17a0d58fe5b5124b4149.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/CommutifyCardDesign-7c648acee504961519c0.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/ZestfulCardDesign-e06883df4fe54f458825.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/DomGraphic-5bfeb2780ff6c49961ef.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/TerminalGraphic-8c09a522f7c60ba2bfa8.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/WarbyParkerCheckoutGraphic-5e13a699b0e8079c57ed.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/Image-e350df85e16897af0be6.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/FaceIdAnimation-0a2ed564ab8a8bef914e.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/AwayCheckoutGraphic-963d6c4625449e4f4da6.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/GlossierCheckoutCartGraphic-296040b736f5114bc65d.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/RadarDashboardGraphic-3b03a824f5470b2c2972.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/RowLayout-bd3eaf57b0df94f958ae.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/Icon-646136cd9e336d8c18d7.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/AnimatedIcon-8998c170e0548437e6f7.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/HorizontalOverflowContainer-d91eaa1ae0a820e77378.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/NodesIcon-2d0a2feef946c81e7609.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/HealthIcon-afb0070707879516219b.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/GearsIcon-9e77cfa9f49cc26cd77e.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/Global-40fb2b09d79770cfe2c7.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/BackgroundGlobe-64953aedea5f231d07b7.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/Globe-f1929ac83de4b95f9842.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/SiteFooterSection-a2dd38c5658fdbda2165.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/CountryPicker-5271d3c4d2d59d7b1060.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/Flag-1dbb795201a8dc6c5987.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/LocaleControl-87098197de1539662692.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/LanguagePicker-fb0905efc252136ac9d2.css" media="all"
          data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/List-c3faf1047ac9faf683e7.css" media="all" data-js-lazy-style="">
    <link rel="stylesheet" href="/storage/CopyTitle-f06916b5de6ff83c57d4.css" media="all" data-js-lazy-style="">



    <link rel="stylesheet" href="/storage/about/default-6e0b8b9e24cc1244b409.min.css">
    <link rel="stylesheet" href="/storage/about/about-935ecb5daf68cf0cff57.min.css">


    <noscript>
        <link rel="stylesheet" href="/storage/GradientLegend-d242679f28f68054c843.css">
        <link rel="stylesheet" href="/storage/InfraGraphic-d8d31e12f2b12118404f.css">
        <link rel="stylesheet" href="/storage/CardGraphic-9ac50bbd1324863addfc.css">
        <link rel="stylesheet" href="/storage/PostmatesCardDesign-17a0d58fe5b5124b4149.css">
        <link rel="stylesheet" href="/storage/CommutifyCardDesign-7c648acee504961519c0.css">
        <link rel="stylesheet" href="/storage/ZestfulCardDesign-e06883df4fe54f458825.css">
        <link rel="stylesheet" href="/storage/DomGraphic-5bfeb2780ff6c49961ef.css">
        <link rel="stylesheet" href="/storage/TerminalGraphic-8c09a522f7c60ba2bfa8.css">
        <link rel="stylesheet"
              href="/storage/WarbyParkerCheckoutGraphic-5e13a699b0e8079c57ed.css">
        <link rel="stylesheet" href="/storage/Image-e350df85e16897af0be6.css">
        <link rel="stylesheet" href="/storage/FaceIdAnimation-0a2ed564ab8a8bef914e.css">
        <link rel="stylesheet" href="/storage/AwayCheckoutGraphic-963d6c4625449e4f4da6.css">
        <link rel="stylesheet"
              href="/storage/GlossierCheckoutCartGraphic-296040b736f5114bc65d.css">
        <link rel="stylesheet" href="/storage/RadarDashboardGraphic-3b03a824f5470b2c2972.css">
        <link rel="stylesheet" href="/storage/RowLayout-bd3eaf57b0df94f958ae.css">
        <link rel="stylesheet" href="/storage/Icon-646136cd9e336d8c18d7.css">
        <link rel="stylesheet" href="/storage/AnimatedIcon-8998c170e0548437e6f7.css">
        <link rel="stylesheet"
              href="/storage/HorizontalOverflowContainer-d91eaa1ae0a820e77378.css">
        <link rel="stylesheet" href="/storage/NodesIcon-2d0a2feef946c81e7609.css">
        <link rel="stylesheet" href="/storage/HealthIcon-afb0070707879516219b.css">
        <link rel="stylesheet" href="/storage/GearsIcon-9e77cfa9f49cc26cd77e.css">
        <link rel="stylesheet" href="/storage/Global-40fb2b09d79770cfe2c7.css">
        <link rel="stylesheet" href="/storage/BackgroundGlobe-64953aedea5f231d07b7.css">
        <link rel="stylesheet" href="/storage/Globe-f1929ac83de4b95f9842.css">
        <link rel="stylesheet" href="/storage/SiteFooterSection-a2dd38c5658fdbda2165.css">
        <link rel="stylesheet" href="/storage/CountryPicker-5271d3c4d2d59d7b1060.css">
        <link rel="stylesheet" href="/storage/Flag-1dbb795201a8dc6c5987.css">
        <link rel="stylesheet" href="/storage/LocaleControl-87098197de1539662692.css">
        <link rel="stylesheet" href="/storage/LanguagePicker-fb0905efc252136ac9d2.css">
        <link rel="stylesheet" href="/storage/List-c3faf1047ac9faf683e7.css">
        <link rel="stylesheet" href="/storage/CopyTitle-f06916b5de6ff83c57d4.css">
    </noscript>

    <script type="application/json" data-js-script-registry="">
         [{"critical":true,"path":"/storage/SiteHeader-28eda7e8.js"},{"critical":true,"path":"/storage/HomepageHeroHeader-0432247d.js"},{"critical":true,"path":"/storage/Gradient-bd5e2d64.js"},{"critical":false,"path":"/storage/CardGraphic-c24432f4.js"},{"critical":false,"path":"/storage/PostmatesCardDesign-a2f4b4c6.js"},{"critical":false,"path":"/storage/CommutifyCardDesign-60ed181e.js"},{"critical":false,"path":"/storage/ZestfulCardDesign-b82871ae.js"},{"critical":false,"path":"/storage/DomGraphic-1323a95b.js"},{"critical":false,"path":"/storage/TerminalGraphic-6892f0cd.js"},{"critical":false,"path":"/storage/FaceIdAnimation-8b5fd038.js"},{"critical":false,"path":"/storage/AnimationSequence-e82c0123.js"},{"critical":false,"path":"/storage/TerminalIcon-d1d60776.js"},{"critical":false,"path":"/storage/BlocksIcon-46788073.js"},{"critical":false,"path":"/storage/HorizontalOverflowContainer-699e3c35.js"},{"critical":false,"path":""},{"critical":false,"path":"/storage/NodesIcon-490b40fd.js"},{"critical":false,"path":"/storage/FastForwardIcon-ca61d0e0.js"},{"critical":false,"path":"/storage/HealthIcon-d09ff6d4.js"},{"critical":false,"path":"/storage/GearsIcon-805179e6.js"},{"critical":false,"path":"/storage/BackgroundGlobe-54007a78.js"},{"critical":false,"path":"/storage/PricingIcon-0cdb9d21.js"},{"critical":false,"path":"/storage/LocaleControl-9c305377.js"},{"critical":true,"path":"/storage/Page-5333286b.js"},{"critical":true,"path":"/storage/EnforceSameSiteLaxOnCookies-f1aae24a.js"},{"critical":true,"path":"/storage/Loader-e0fd99cc.js"}]
      </script>
    <script type="module" src="/storage/Bootstrapper-0e8e093e.js"></script>
</head>
<body class="MktBody" data-js-controller="Page" data-page-id="Home">
<?php $data = ['color' => "white"];  ?>
@include('main.header', $data)
<script>(() => {
        function displayContentFoState(state) {
            document
                .querySelectorAll(`template[data-mount-on-state="${state}"]`)
                .forEach((template) => document
                    .querySelectorAll(template.dataset.mountTarget)
                    .forEach((target) => {
                        while (target.firstChild) target.removeChild(target.firstChild);
                        target.appendChild(template.content.cloneNode(true));
                    }));
        }

        displayContentFoState(
            document.cookie.match(/(^|;) *site-auth=[^;]+;/) ? 'logged-in' : 'logged-out'
        );
    })();
</script>
<section class="
         Section
         HomepageHero
         theme--White
         accent--Slate
         Section--bleed1
         Section--bleed2
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">
                    <div class="
                        ColumnLayout
                        " data-columns="2,2">
                        <section class="
                           Copy
                           HomepageHero__title
                           variant--Superhero
                           ">
                            <header style="margin-top:-200px;height: 900px !important;" class="HomepageHeroHeader "
                                    data-js-controller="HomepageHeroHeader">
                                <div style="height: 900px !important;"
                                     class="HomepageHeroGradient Gradient isLoaded">
                                    <canvas style="height: 900px !important;" class="Gradient__canvas isLoaded"
                                            data-js-controller="Gradient"
                                            data-js-darken-top="" data-transition-in="" width="707"
                                            height="600"></canvas>
                                </div>
                                <div style="margin-top: 300px;" aria-hidden="true"
                                     class="MainTitle HomepageHeroHeader__title HomepageHeroHeader__title--overlay HomepageHeroHeader__title--burn"
                                     data-js-target-list="HomepageHeroHeader.title">Walletex <br/>Org.
                                </div>
                                <div style="margin-top: 300px;" aria-hidden="true"
                                     class="MainTitle HomepageHeroHeader__title HomepageHeroHeader__title--overlay"
                                     data-js-target-list="HomepageHeroHeader.title">Walletex <br/>Org.
                                </div>
                            </header>
                            <div style="z-index:9999;margin-top: -380px;">
                                <div class="Copy__body">
                                    Millions of people use our wallet to store money, send payouts, and manage their money,
                                    and receiving some profit on your balance in the wallet.
                                </div>
                                <footer style="margin-top: 30px;" class="Copy__footer">
                                    <div class="Copy__ctaContainer">
                                        <a class="
                                       CtaButton
                                       variant--Button
                                       CtaButton--arrow
                                       HomepageHero__cta
                                       " href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}" data-js-controller="AnalyticsButton LegacyAnalyticsButton "
                                           data-analytics-category="Buttons"
                                           data-analytics-action="Clicked"
                                           data-analytics-label="Start Now CTA"
                                           data-legacy-analytics-action="create_account"
                                           data-legacy-analytics-source="header_cta">
                                            {{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Start now' }}﻿
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>

                                        <a class="
                                       CtaButton
                                       variant--Link
                                       CtaButton--arrow
                                       HomepageHero__cta
                                       " href="{{ route('contacts') }}" data-js-controller="AnalyticsButton LegacyAnalyticsButton "
                                           data-analytics-category="Buttons" data-analytics-action="Clicked"
                                           data-analytics-label="Contact Sales CTA"
                                           data-legacy-analytics-action="contact_sales"
                                           data-legacy-analytics-source="header_cta">
                                            Contact support
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </footer>
                            </div>
                        </section>
                        <div class="
                           HomepageHeroGraphic
                           HomepageHero__graphic
                           ">
                            <div class="DashboardGraphic HomepageHeroGraphic__dashboard" aria-hidden="true">
                                <img style="border-radius: 5px" src="/storage/desktop-screen.png" height="500px" width="880px">
                            </div>
                            <figure class="HomepageHeroGraphic__phone PhoneGraphic PhoneGraphic--scale"
                                    aria-hidden="true">
                                <img style="box-shadow: 0 0 5px gray;border-radius: 30px" src="/storage/mobile-screen.png" height="100%" width="100%">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section style="margin-top: -50px;" class="
         Section
         HomepageLogoGrid
         theme--White
         flavor--Chroma
         accent--Red
         Section--paddingSmall
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">
                    <section class="UserLogoGrid">
                        <svg xmlns="http://www.w3.org/2000/svg" width="200" height="40" viewBox="0 0 200 40"
                             class="UserLogo variant-- ">
                            <title>Instacart logo</title>
                            <g fill="none" fill-rule="evenodd">
                                <path fill="var(--userLogoColor, #FF8200)" fill-rule="nonzero"
                                      d="M46.7 16.23c1.64 1.66 2.99 4.38 2.22 6-2.07 4.3-17.46 11.87-18.77 10.56-1.3-1.3 6.26-16.72 10.57-18.79 1.6-.77 4.32.58 5.98 2.23z"></path>
                                <path fill="var(--userLogoColor, #43B02A)" fill-rule="nonzero"
                                      d="M54.85 14.41c-.27-.99-.95-2-1.97-2.11-1.87-.22-4.82 3.1-4.61 3.88.2.78 4.37 2.17 5.93 1.05.8-.58.92-1.82.65-2.82zm-5.8-9.17c1.4.38 2.8 1.34 2.97 2.77.3 2.62-4.33 6.76-5.43 6.47-1.1-.3-3.04-6.15-1.48-8.33.81-1.13 2.56-1.28 3.95-.91zm41.43 15.54l-1.37-.2c-1.31-.2-2.07-.63-2.07-1.4 0-.89.98-1.44 2.45-1.44 1.03 0 1.87.39 2.68.8l.16.08c.18.1.38.14.6.14.47 0 .9-.26 1.14-.68l.11-.2a1.34 1.34 0 0 0-.57-1.85 8.8 8.8 0 0 0-4.12-1.12c-3.5 0-5.77 1.7-5.77 4.42 0 2.24 1.61 3.64 4.65 4.06l1.4.18c1.46.2 2.17.64 2.17 1.33 0 .64-.34 1.48-2.61 1.48a6.7 6.7 0 0 1-3.56-.97 1.33 1.33 0 0 0-1.81.43l-.08.12c-.2.31-.25.7-.16 1.05.09.36.31.65.63.83a11.2 11.2 0 0 0 4.98 1.37c3.65 0 5.91-1.6 5.91-4.42 0-2.26-1.6-3.55-4.76-4zm42.49 4.93a1.4 1.4 0 0 0-1.8-.25c-.74.48-1.56.73-2.36.73-2.19 0-3.78-1.74-3.78-4.13 0-2.4 1.59-4.13 3.78-4.13.85 0 1.6.23 2.31.7.55.37 1.34.28 1.79-.2l.11-.13a1.53 1.53 0 0 0-.25-2.3 6.96 6.96 0 0 0-3.87-1.1c-4.21 0-7.16 2.94-7.16 7.16 0 4.22 2.95 7.16 7.16 7.16 1.46 0 2.8-.38 3.89-1.11a1.52 1.52 0 0 0 .28-2.29l-.1-.11zM64.78 10.05c-1.1 0-1.95.87-1.95 1.98 0 1.12.84 1.96 1.95 1.96 1.11 0 1.98-.86 1.98-1.96s-.87-1.98-1.98-1.98zm.6 4.96h-1.16c-.57 0-1.02.46-1.02 1.03v11.81c0 .57.46 1.03 1.02 1.03h1.15c.57 0 1.03-.46 1.03-1.03V16.04c0-.57-.46-1.03-1.03-1.03zm37.87 11.12a2.8 2.8 0 0 1-2.8-2.8V18h2.8c.57 0 1.03-.46 1.03-1.03v-.93c0-.57-.46-1.03-1.03-1.03h-2.8v-3.07c0-.57-.46-1.03-1.03-1.03h-1.21c-.57 0-1.03.46-1.03 1.03v11.2c0 3.22 2.45 6.07 5.83 6.07a1.26 1.26 0 0 0 1.27-1.27v-.79c0-.57-.47-1.02-1.03-1.02zM75.29 14.9a6.22 6.22 0 0 0-6.38 6.08v6.87c0 .57.46 1.03 1.03 1.03h1.16c.57 0 1.03-.46 1.03-1.03V21.5c0-2.13 1.28-3.54 3.16-3.54 1.88 0 3.17 1.41 3.17 3.54v6.35c0 .57.46 1.03 1.02 1.03h1.17c.56 0 1.02-.46 1.02-1.03v-6.87c0-2.8-2.28-6.08-6.38-6.08zm84.24.14a14.4 14.4 0 0 0-2.14-.14h-.15a6.14 6.14 0 0 0-6.1 6.15v6.8c0 .57.46 1.03 1.03 1.03h1.16c.57 0 1.03-.46 1.03-1.03v-6.68c0-1.94 1.38-3.2 3.08-3.2.3 0 .64.03.97.1a1.4 1.4 0 0 0 1.63-1.05l.2-.84a.93.93 0 0 0-.71-1.14zm8.56 2.96c.56 0 1.02-.46 1.02-1.03v-.93c0-.57-.46-1.03-1.02-1.03h-2.81v-3.07c0-.57-.46-1.03-1.03-1.03h-1.21c-.57 0-1.03.46-1.03 1.03v11.2c0 3.22 2.45 6.07 5.83 6.07a1.26 1.26 0 0 0 1.27-1.27v-.79c0-.57-.47-1.02-1.03-1.02a2.8 2.8 0 0 1-2.8-2.8V18h2.8zm-22.27-2a6.96 6.96 0 0 0-3.88-1.1H141.8c-1.45 0-2.79.38-3.87 1.1a6.92 6.92 0 0 0-3.13 6.06c0 2.8 1.3 5.05 3.4 6.23a6.7 6.7 0 0 0 3.42.93c2.3 0 3.69-1.3 4.12-1.87v.5c0 .56.46 1.02 1.03 1.02h1.16c.57 0 1.03-.46 1.03-1.03v-5.78a6.92 6.92 0 0 0-3.13-6.06zm-2.67 9.97a4.16 4.16 0 0 1-1.21.22h-.14a4.09 4.09 0 0 1-1.22-.22c-1.5-.53-2.5-2.01-2.5-3.9 0-2.25 1.39-3.91 3.37-4.12h.03a3.98 3.98 0 0 1 .34-.02h.09a4.1 4.1 0 0 1 .35.02h.03c1.98.2 3.37 1.87 3.37 4.11 0 1.9-1 3.38-2.5 3.91zM116.7 16a6.96 6.96 0 0 0-3.87-1.1H112.67c-1.45 0-2.8.38-3.87 1.1a6.92 6.92 0 0 0-3.14 6.06c0 2.8 1.3 5.05 3.42 6.23a6.7 6.7 0 0 0 3.4.93c2.3 0 3.7-1.3 4.13-1.87v.5c0 .56.46 1.02 1.02 1.02h1.17c.57 0 1.02-.46 1.02-1.03v-5.78A6.92 6.92 0 0 0 116.7 16zm-2.66 9.97a4.16 4.16 0 0 1-1.22.22h-.14a4.09 4.09 0 0 1-1.21-.22c-1.51-.53-2.51-2.01-2.51-3.9 0-2.25 1.4-3.91 3.37-4.12h.03a3.98 3.98 0 0 1 .35-.02h.09a4.1 4.1 0 0 1 .34.02h.03c1.98.2 3.38 1.87 3.38 4.11 0 1.9-1 3.38-2.51 3.91z"></path>
                            </g>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="200" height="40" viewBox="0 0 200 40"
                             class="UserLogo variant-- ">
                            <title>Salesforce logo</title>
                            <g fill="none" fill-rule="evenodd">
                                <g fill-rule="nonzero">
                                    <path fill="var(--userLogoColor, #00A1E0)"
                                          d="M94.78 4.37a10.08 10.08 0 0 1 7.25-3.12c3.78 0 7.06 2.11 8.82 5.23a12.35 12.35 0 0 1 17.3 11.36 12.37 12.37 0 0 1-14.73 12.18 9.01 9.01 0 0 1-11.8 3.72 10.29 10.29 0 0 1-19.1-.47 9.58 9.58 0 0 1-11.5-9.45 9.66 9.66 0 0 1 4.77-8.35 11.07 11.07 0 0 1 18.99-11.1"></path>
                                    <path fill="var(--userLogoColor, #FFF)"
                                          d="M79.29 20.75l.24-.64c.04-.11.1-.07.15-.04l.2.13c.68.44 1.32.44 1.52.44.5 0 .83-.27.83-.64v-.02c0-.4-.48-.55-1.05-.73l-.14-.04c-.77-.22-1.6-.55-1.6-1.52v-.02c0-.92.75-1.58 1.82-1.58h.11c.64 0 1.23.17 1.67.46.05.02.1.07.07.13l-.24.64c-.05.1-.16.04-.16.04-.4-.22-.98-.37-1.49-.37-.46 0-.75.24-.75.57v.02c0 .38.5.55 1.08.73l.1.02c.78.24 1.6.57 1.6 1.52v.02c0 1-.73 1.62-1.9 1.62-.57 0-1.12-.08-1.71-.4-.11-.06-.22-.1-.33-.19-.02-.04-.07-.06-.02-.15zm17.14 0l.24-.64c.04-.11.13-.07.15-.04l.2.13c.68.44 1.32.44 1.52.44.5 0 .83-.27.83-.64v-.02c0-.4-.48-.55-1.05-.73l-.13-.04c-.77-.22-1.6-.55-1.6-1.52v-.02c0-.92.74-1.58 1.82-1.58h.1c.64 0 1.24.17 1.68.46.04.02.08.07.06.13l-.24.64c-.04.1-.15.04-.15.04-.4-.22-1-.37-1.5-.37-.46 0-.74.24-.74.57v.02c0 .38.5.55 1.07.73l.11.02c.77.24 1.58.57 1.58 1.52v.02c0 1-.72 1.62-1.89 1.62-.57 0-1.12-.08-1.71-.4-.11-.06-.22-.1-.33-.19 0-.04-.04-.06-.02-.15zm12.7-3.01c.09.33.16.68.16 1.05s-.05.73-.16 1.06a2.12 2.12 0 0 1-1.19 1.43c-.3.13-.65.2-1.05.2s-.75-.07-1.05-.2c-.31-.14-.55-.33-.75-.58-.2-.24-.35-.52-.44-.85a4.07 4.07 0 0 1-.16-1.06c0-.37.05-.72.16-1.05a2.12 2.12 0 0 1 1.19-1.43 2.66 2.66 0 0 1 2.1 0c.31.13.55.33.75.57.2.24.35.53.44.86zm-.99 1.03c0-.57-.1-1.01-.3-1.32-.2-.3-.53-.46-.95-.46-.44 0-.75.15-.94.46-.2.3-.31.75-.31 1.32 0 .57.1 1.01.3 1.34.2.3.51.46.95.46.44 0 .75-.15.95-.46.21-.3.3-.77.3-1.34zm9.04 1.65l.24.66c.02.08-.05.1-.05.1a3.8 3.8 0 0 1-1.38.25c-.86 0-1.5-.24-1.94-.73a2.81 2.81 0 0 1-.65-1.95c0-.38.04-.73.15-1.06a2.35 2.35 0 0 1 1.27-1.43c.31-.13.69-.22 1.1-.22.29 0 .53.03.73.05.22.04.53.1.66.17.02 0 .09.05.06.11-.08.27-.15.44-.24.66-.04.11-.1.07-.1.07a3.09 3.09 0 0 0-1.04-.15c-.48 0-.86.15-1.08.48-.24.3-.37.72-.37 1.3 0 .61.15 1.05.42 1.34.26.28.63.41 1.12.41.2 0 .37-.02.52-.04.16-.02.31-.07.47-.13-.03.04.06.02.1.1zm4.98-2.88c.22.75.11 1.38.1 1.43 0 .08-.1.08-.1.08h-3.31c.02.51.13.86.4 1.1.23.25.6.4 1.13.4.8 0 1.13-.15 1.37-.24 0 0 .09-.02.13.06l.22.62c.04.1 0 .13-.02.15-.2.11-.7.33-1.67.33-.46 0-.88-.06-1.21-.2-.33-.13-.62-.3-.84-.54a2.45 2.45 0 0 1-.48-.84 3.31 3.31 0 0 1-.15-1.05c0-.38.04-.73.15-1.06.09-.33.24-.62.44-.86s.46-.44.77-.57c.3-.15.68-.22 1.1-.22.35 0 .68.07.94.2a1.95 1.95 0 0 1 1.03 1.2zm-3.3.7h2.36c-.02-.3-.09-.57-.22-.79-.2-.3-.48-.48-.92-.48-.44 0-.75.17-.95.48-.13.2-.2.46-.26.8zm-23.22-.7c.22.75.1 1.38.1 1.43 0 .08-.08.08-.08.08h-3.32c.02.51.13.86.4 1.1.24.25.61.4 1.14.4.79 0 1.12-.15 1.36-.24 0 0 .09-.02.13.06l.22.62c.05.1 0 .13-.02.15-.2.11-.7.33-1.67.33-.46 0-.88-.06-1.2-.2-.34-.13-.62-.3-.84-.54a2.45 2.45 0 0 1-.49-.84 3.31 3.31 0 0 1-.15-1.05c0-.38.04-.73.15-1.06.1-.33.25-.62.44-.86a2.45 2.45 0 0 1 1.87-.8c.35.01.68.08.95.21a1.82 1.82 0 0 1 1.01 1.2zm-3.3.7h2.37c-.02-.3-.08-.57-.22-.79-.2-.3-.48-.48-.92-.48-.44 0-.75.17-.94.48-.16.2-.22.46-.29.8zm-5.82-.17l.55.06V18c0-.44-.1-.66-.27-.8A1.38 1.38 0 0 0 86 17s-.81 0-1.45.33c-.02.02-.05.02-.05.02s-.08.02-.1-.04l-.25-.64c-.04-.09.02-.13.02-.13.31-.24 1.02-.38 1.02-.38.24-.04.63-.08.87-.08.66 0 1.17.15 1.52.46.35.3.53.79.53 1.47v3.03s0 .1-.07.11c0 0-.13.05-.24.07l-.83.15a5.1 5.1 0 0 1-1.9 0 2.12 2.12 0 0 1-.68-.28 1.49 1.49 0 0 1-.59-1.28c0-.28.07-.55.18-.77.1-.22.28-.4.48-.55a2.45 2.45 0 0 1 1.5-.44c.26.03.43.03.57.03zM85.2 20.4s.3.24.96.2c.49-.03.9-.12.9-.12v-1.51s-.41-.07-.9-.07c-.68 0-.96.24-.96.24-.2.13-.29.35-.29.64 0 .18.05.33.11.44.02.04.05.09.18.18zm28.02-4.03c-.02.1-.2.55-.24.7-.02.07-.07.1-.13.1 0 0-.2-.05-.38-.05-.1 0-.28.02-.44.07a1.05 1.05 0 0 0-.7.73c-.07.19-.11.52-.11.87v2.46c0 .07-.04.11-.11.11h-.88c-.07 0-.1-.04-.1-.1V16.3c0-.07.03-.11.08-.11h.86c.06 0 .08.04.08.1v.4c.14-.17.36-.33.55-.41.2-.1.44-.16.86-.14.22.03.5.07.55.1.09.01.13.04.11.12zm-8.15-2.28c.02 0 .08.04.06.1l-.26.71c-.02.05-.05.09-.16.05-.02 0-.06-.03-.17-.05-.07-.02-.18-.02-.27-.02-.13 0-.24.02-.35.04a.57.57 0 0 0-.28.18c-.1.09-.18.2-.24.35a3.3 3.3 0 0 0-.18.75h1.05c.1 0 .11.04.11.1l-.13.69c-.02.1-.1.09-.1.09h-1.1l-.7 4.24c-.1.44-.19.81-.3 1.12-.1.3-.24.53-.43.75-.18.2-.38.35-.62.41-.22.1-.5.14-.81.14-.16 0-.31 0-.49-.05-.13-.02-.2-.04-.3-.09-.05-.02-.07-.06-.05-.13l.24-.68c.05-.09.11-.04.11-.04l.18.06c.09.03.17.03.26.03.16 0 .29-.03.4-.07a.66.66 0 0 0 .3-.24c.1-.11.16-.27.25-.46.06-.2.13-.49.2-.82l.74-4.15h-.72c-.09 0-.11-.05-.11-.11l.13-.68c.02-.11.11-.09.11-.09h.75l.04-.22a2.7 2.7 0 0 1 .66-1.5c.33-.32.81-.5 1.4-.5.18 0 .34.02.47.04.09-.02.2 0 .3.05zm-14.82 7.14c0 .07-.04.11-.09.11h-.87c-.07 0-.1-.04-.1-.1v-7.06c0-.05.05-.11.1-.11h.87c.07 0 .1.04.1.1v7.06z"></path>
                                </g>
                            </g>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="200" height="40" viewBox="0 0 200 40"
                             class="UserLogo variant-- ">
                            <title>Slack logo</title>
                            <g fill="none" fill-rule="evenodd">
                                <path fill="var(--userLogoColor, #000)" fill-rule="nonzero"
                                      d="M80.95 28.15l1.32-3.06a8.8 8.8 0 0 0 5.2 1.62c1.38 0 2.25-.53 2.25-1.34-.02-2.26-8.28-.49-8.34-6.15-.03-2.87 2.53-5.08 6.15-5.08 2.15 0 4.3.53 5.83 1.75L92.12 19a9.32 9.32 0 0 0-4.8-1.53c-1.13 0-1.88.53-1.88 1.21.02 2.21 8.34 1 8.43 6.4 0 2.94-2.49 5-6.07 5-2.61 0-5.02-.62-6.85-1.94M131.59 24a3.8 3.8 0 1 1 0-3.74l3.64-2.02a7.98 7.98 0 1 0 0 7.78l-3.64-2.02zM95.7 7.53h4.55v22.26H95.7zM137.01 7.53V29.8h4.56v-6.68l5.4 6.68h5.84l-6.88-7.93 6.37-7.4h-5.58l-5.15 6.15V7.53zM113.8 24.03a4.2 4.2 0 0 1-3.56 1.9 3.8 3.8 0 1 1 0-7.62c1.53 0 2.9.85 3.55 1.96v3.76zm0-9.57v1.8c-.75-1.25-2.6-2.12-4.54-2.12-4 0-7.15 3.53-7.15 7.95 0 4.43 3.15 8 7.15 8 1.94 0 3.79-.87 4.53-2.13v1.8h4.56v-15.3h-4.56z"></path>
                                <path fill="var(--userLogoColor, #E01E5A)" fill-rule="nonzero"
                                      d="M52.79 24a2.8 2.8 0 1 1-2.81-2.8h2.81V24zm1.4 0a2.8 2.8 0 1 1 5.62 0v7.02a2.8 2.8 0 1 1-5.62 0v-7.01z"></path>
                                <path fill="var(--userLogoColor, #36C5F0)" fill-rule="nonzero"
                                      d="M57 12.74a2.8 2.8 0 1 1 2.81-2.8v2.8h-2.8zm0 1.42a2.8 2.8 0 1 1 0 5.62h-7.04a2.8 2.8 0 1 1 0-5.62H57z"></path>
                                <path fill="var(--userLogoColor, #2EB67D)" fill-rule="nonzero"
                                      d="M68.26 16.97a2.8 2.8 0 1 1 2.81 2.8h-2.8v-2.8zm-1.4 0a2.8 2.8 0 1 1-5.62 0V9.93a2.8 2.8 0 1 1 5.62 0v7.04z"></path>
                                <path fill="var(--userLogoColor, #ECB22E)" fill-rule="nonzero"
                                      d="M64.05 28.22a2.8 2.8 0 1 1-2.81 2.8v-2.8h2.8zm0-1.4a2.8 2.8 0 1 1 0-5.62h7.04a2.8 2.8 0 1 1 0 5.61h-7.04z"></path>
                            </g>
                        </svg>
                        <svg width="200" height="40" viewBox="0 0 200 40" xmlns="http://www.w3.org/2000/svg"
                             class="UserLogo variant-- ">
                            <title>Shopify logo</title>
                            <path
                                d="M66.54 8.43c-.02-.18-.18-.26-.3-.27-.11-.02-2.46-.04-2.46-.04L61.61 6c-.19-.2-.56-.14-.72-.1l-1 .31a6.5 6.5 0 0 0-.46-1.15c-.7-1.35-1.72-2.05-2.97-2.05-.08 0-.18 0-.26.02a2.6 2.6 0 0 0-2.17-.98c-1.6.04-3.18 1.2-4.5 3.26A12.73 12.73 0 0 0 47.75 10c-1.84.57-3.13.96-3.14.98-.92.3-.96.31-1.08 1.2-.1.64-2.52 19.41-2.52 19.41l20.34 3.52 8.81-2.19S66.55 8.6 66.54 8.43zm-7.66-1.9l-1.58.5a9.17 9.17 0 0 0-.5-2.92c1.24.23 1.83 1.6 2.08 2.42zm-2.64.82l-3.4 1.06c.33-1.25.96-2.5 1.72-3.32.3-.32.68-.65 1.15-.84.45.92.53 2.22.53 3.1zm-2.19-4.22c.37 0 .69.08.96.26-.43.21-.86.54-1.25.97a9.33 9.33 0 0 0-2.11 4.42l-2.8.86c.6-2.58 2.74-6.43 5.2-6.5z"
                                fill="var(--userLogoColor, #95BF47)" fill-rule="nonzero"></path>
                            <path
                                d="M66.25 8.16c-.12-.02-2.47-.04-2.47-.04L61.61 6a.39.39 0 0 0-.27-.12V35.1l8.81-2.19s-3.6-24.3-3.61-24.48a.35.35 0 0 0-.3-.27z"
                                fill="var(--userLogoColor, #5E8E3E)" fill-rule="nonzero"></path>
                            <path
                                d="M56.46 12.69l-1.02 3.83s-1.13-.53-2.5-.43c-2 .12-2.01 1.37-2 1.7.12 1.72 4.62 2.09 4.87 6.1.2 3.16-1.68 5.31-4.38 5.49a6.59 6.59 0 0 1-5.02-1.7l.69-2.92s1.8 1.35 3.22 1.27a1.26 1.26 0 0 0 1.23-1.36c-.14-2.23-3.8-2.11-4.04-5.77-.2-3.09 1.83-6.21 6.3-6.5 1.77-.16 2.65.29 2.65.29z"
                                fill="var(--userLogoColor, #FFF)" fill-rule="nonzero"></path>
                            <path
                                d="M82.1 20.86c-1.02-.55-1.55-1.02-1.55-1.66 0-.83.72-1.35 1.88-1.35 1.32 0 2.5.54 2.5.54l.93-2.85s-.86-.66-3.38-.66c-3.51 0-5.96 2.01-5.96 4.84 0 1.6 1.14 2.84 2.66 3.72 1.23.7 1.66 1.19 1.66 1.93 0 .76-.6 1.37-1.76 1.37-1.7 0-3.3-.88-3.3-.88l-1 2.85s1.49 1 3.97 1c3.62 0 6.22-1.78 6.22-4.98.02-1.74-1.3-2.97-2.88-3.87zm14.41-6.02c-1.77 0-3.18.84-4.26 2.13l-.05-.02 1.54-8.1H89.7l-3.9 20.58h4.02l1.35-7.03c.53-2.66 1.9-4.3 3.18-4.3.9 0 1.25.6 1.25 1.49 0 .54-.05 1.23-.17 1.77l-1.53 8.05h4.03l1.58-8.32c.18-.88.3-1.93.3-2.62 0-2.24-1.22-3.63-3.3-3.63zm12.41 0c-4.84 0-8.05 4.37-8.05 9.26 0 3.13 1.94 5.63 5.55 5.63 4.75 0 7.97-4.26 7.97-9.26-.02-2.88-1.72-5.63-5.47-5.63zm-2 11.8c-1.36 0-1.95-1.17-1.95-2.62 0-2.3 1.2-6.08 3.39-6.08 1.42 0 1.9 1.24 1.9 2.43 0 2.48-1.2 6.27-3.33 6.27zm17.75-11.8c-2.71 0-4.26 2.38-4.26 2.38h-.06l.24-2.17h-3.56a77.76 77.76 0 0 1-.82 5.34l-2.8 14.73h4.03l1.12-5.96h.07s.82.53 2.37.53c4.73 0 7.81-4.85 7.81-9.75.02-2.68-1.19-5.1-4.14-5.1zm-3.85 11.86c-1.05 0-1.66-.59-1.66-.59l.67-3.77c.46-2.5 1.77-4.18 3.18-4.18 1.23 0 1.6 1.13 1.6 2.23 0 2.6-1.54 6.3-3.79 6.3zm13.76-17.63a2.3 2.3 0 0 0-2.3 2.35c0 1.19.75 2.01 1.89 2.01h.06c1.25 0 2.34-.84 2.36-2.34 0-1.18-.78-2.02-2.01-2.02zm-5.63 20.36h4.03l2.73-14.26h-4.06l-2.7 14.26zm17-14.3h-2.8l.14-.66c.24-1.37 1.06-2.6 2.39-2.6.72 0 1.29.2 1.29.2l.78-3.15s-.7-.35-2.19-.35c-1.43 0-2.85.4-3.95 1.34-1.37 1.18-2.01 2.86-2.34 4.56l-.12.66h-1.88l-.58 3.03h1.87l-2.13 11.27h4.03l2.13-11.27h2.77l.6-3.03zm9.7.04s-2.53 6.35-3.66 9.8h-.06c-.08-1.1-1-9.8-1-9.8h-4.22l2.43 13.11c.05.3.02.47-.08.67a6.95 6.95 0 0 1-2.2 2.42c-.75.55-1.6.9-2.28 1.13l1.12 3.42c.82-.17 2.5-.84 3.94-2.19 1.84-1.72 3.54-4.37 5.28-7.99l4.92-10.57h-4.2z"
                                fill="var(--userLogoColor, #000)" fill-rule="nonzero"></path>
                        </svg>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="GradientLegend" style="opacity: 0">
         <span>
            <pre><code>Mousedown/⌘</code></pre>
            <small>FF/Rewind</small>
         </span>
    <span>
            <pre><code>Right/left</code></pre>
            <small>Stretch</small>
         </span>
    <span>
            <pre><code>Up/down</code></pre>
            <small>Amplitude</small>
         </span>
    <span>
            <pre><code>-/+</code></pre>
            <small>Zoom</small>
         </span>
    <span>
            <pre><code>P</code></pre>
            <small>Pause/play</small>
         </span>
    <span>
            <pre><code>1</code></pre>
            <small>Red on/off</small>
         </span>
    <span>
            <pre><code>2</code></pre>
            <small>Blue on/off</small>
         </span>
    <span>
            <pre><code>3</code></pre>
            <small>Yellow on/off</small>
         </span>
    <span>
            <pre><code>4</code></pre>
            <small>Purple on/off</small>
         </span>
</div>
<section class="
         Section
         theme--Light
         flavor--Chroma
         accent--Blurple
         Section--angleBottom
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div style="max-height: 1200px" class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">
                    <div class="
                        RowLayout
                        " style="--rowLayoutGap: var(--rowLayoutGapNormal)">
                        <div  class="
                           ColumnLayout
                           " data-columns="2,2">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingNormal);">
                                <header class="Copy__header">
                                    <h2 class="Copy__caption">Unified platform</h2>
                                    <h1 class="Copy__title">Keep and increase your capital</h1>
                                </header>
                            </section>
                        </div>
                        <div  class="
                           ColumnLayout
                           " data-columns="2,2">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingMedium);">
                                <div class="Copy__body">
                                    <p>
                                        With our cryptocurrency wallet, you can earn up to 0.7% of your capital per day.
                                        Keep your BTC, ETH, LTC and DOGE crypto in our app. We combined knowledge
                                        in cryptography and created a new system that allows you to accept, send and
                                        store various currencies on cloud servers in online mode with a pleasant
                                        user interface and a mobile application.
                                    </p>
                                </div>
                            </section>
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingXLarge);">
                                <div class="Copy__body">
                                    <p>
                                        We also plan to produce our own debit cards in the near future, that can be used
                                        to pay at any store using the contactless payment method.
                                    </p>
                                </div>
                            </section>
                        </div>
                        <div   class="
                           ColumnLayout
                           " data-columns="2,2">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingMedium);">
                                <footer class="Copy__footer">
                                    <div class="Copy__ctaContainer">
                                        <a class="
                                       CtaButton
                                       variant--Button
                                       CtaButton--arrow
                                       " href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}" data-js-controller="AnalyticsButton" data-analytics-category="Buttons"
                                           data-analytics-action="Clicked"
                                           data-analytics-label="Payments CTA">
                                             {{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Start with us' }}
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </footer>
                            </section>
                        </div>


                        <div style="margin: 0" class="container-lg">
                            <div class="platform-diagram diagram">
                                <div class="diagram-apps diagram-section js-diagram"
                                     style="opacity: 1; transform: translateX(0px);">
                                    <a href="{{ route('docs') }}" class="diagram-product diagram-product--radar"
                                       data-analytics-action="visit_radar" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path class="hover-fillLight" fill="#F6A4EB"
                                                  d="M41.364 21.886h6.538c.06.697.098 1.4.098 2.114 0 13.255-10.745 24-24 24S0 37.255 0 24 10.745 0 24 0c6.833 0 12.993 2.86 17.364 7.442v14.444z"></path>
                                            <path fill="#FFF"
                                                  d="M37.746 37.4a1.3 1.3 0 0 1 .92-.38c.72 0 1.303.444 1.303 1.163 0 .503-.353.982-.708 1.292-3.484 3.122-8.325 5.53-13.783 5.53-11.75 0-19.486-9.538-19.486-18.83 0-8.72 7.195-16.19 15.25-16.19s11.227 5.54 11.227 5.54L37.747 37.4z"></path>
                                            <path class="hover-fillDark" fill="#9251AC"
                                                  d="M47.995 24zm0 0c0-.995-.807-1.974-1.802-1.974-1.15 0-1.8.94-1.8 1.83-.09 3.174-1.228 7.127-3.453 10.182-2.355 3.232-6.91 6.956-13.242 6.956-7.625 0-13.213-5.767-13.213-11.925 0-4.3 2.886-7.17 5.828-7.17 1.588 0 2.48.683 2.965 1.312.362.468 1.063.493 1.482.074L40.968 7.032A23.926 23.926 0 0 1 47.995 24z"></path>
                                        </svg>
                                        <span>DOCS</span>
                                    </a>
                                    <a href="{{ route('earn') }}" class="diagram-product diagram-product--payments"
                                       data-analytics-action="visit_payments" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path fill="#87BBFD" class="hover-fillLight"
                                                  d="M24 48C12.11 48 2.244 39.35.338 28H6.5V9H5.27C9.67 3.515 16.423 0 24 0c13.255 0 24 10.745 24 24S37.255 48 24 48z"></path>
                                            <path fill="#555ABF" class="hover-fillDark"
                                                  d="M25 21v8H.526A24.082 24.082 0 0 1 0 24 23.908 23.908 0 0 1 6.116 8H31.5c.828 0 1.5.67 1.5 1.5V21h-8zm-10.502-8.995a6.497 6.497 0 1 0 0 12.994 6.497 6.497 0 0 0 0-12.996z"></path>
                                            <path fill="#FFF"
                                                  d="M39.823 39.276a2.44 2.44 0 0 1-1.76.724H16.5a1.5 1.5 0 0 1-1.5-1.5v-18c0-.828.67-1.5 1.5-1.5h27.693a1.51 1.51 0 0 1 1.484 1.256c.21 1.217.323 2.467.323 3.744 0 5.936-2.355 11.32-6.177 15.276zM33.5 23.002a6.497 6.497 0 1 0 0 12.995 6.497 6.497 0 0 0 .002-12.994z"></path>
                                        </svg>
                                        <span>EARN</span>
                                    </a>
                                    <a href="{{ route('docs')."#privacy-policy" }}" class="diagram-product diagram-product--billing"
                                       data-analytics-action="visit_billing" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path fill="#74E4A2" class="hover-fillLight"
                                                  d="M24 0c13.255 0 24 10.745 24 24S37.255 48 24 48 0 37.255 0 24 10.745 0 24 0z"></path>
                                            <path fill="#FFF"
                                                  d="M39.558 30.977c-6.23 6.225-16.304 6.194-22.535-.03l13.975-13.962c-6.232-6.224-16.335-6.224-22.567 0-4.043 4.04-5.456 9.712-4.247 14.896l-.654.174a21.89 21.89 0 0 1-1.536-8.61c.284-11.806 10.003-21.35 21.823-21.446 6.15-.05 11.72 2.42 15.744 6.438 6.23 6.226 6.23 16.318 0 22.542z"></path>
                                            <path fill="#159570" class="hover-fillDark"
                                                  d="M33.653 21.413c1.43 5.336-1.735 10.82-7.068 12.25-5.332 1.43-10.814-1.736-12.242-7.072-1.43-5.334 1.735-10.82 7.068-12.25 5.334-1.43 10.815 1.738 12.244 7.074z"></path>
                                        </svg>
                                        <span>PRIVACY</span>
                                    </a>
                                    <a href="{{ route('contacts') }}" class="diagram-product diagram-product--atlas"
                                       data-analytics-action="visit_atlas" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path fill="#FCD669" class="hover-fillLight"
                                                  d="M24 0c13.255 0 24 10.745 24 24S37.255 48 24 48 0 37.255 0 24 10.745 0 24 0z"></path>
                                            <path fill="#CE7C3A" class="hover-fillDark"
                                                  d="M24.012 1.834c.366.005.73.196.92.575l16.825 33.72c.396.79-.314 1.685-1.175 1.48L24 33.626V1.834h.01z"></path>
                                            <path fill="#FFF"
                                                  d="M24 1.834v31.794l-16.584 3.98A1.043 1.043 0 0 1 6.24 36.13L23.067 2.41c.195-.39.572-.58.947-.576H24z"></path>
                                        </svg>
                                        <span>SUPPORT</span>
                                    </a>
                                </div>
                                <div class="diagram-apps-content diagram-content js-diagram-explanation text-block-q"
                                     style="opacity: 1; transform: translateX(0px);">
                                    <h4 class="common-UppercaseText diagram-title">
                                        Wallet platform
                                    </h4>
                                    <p class="common-BodyText">
                                        At our core is a powerful payments engine that makes keeping money easy.
                                    </p>
                                </div>
                                <div class="diagram-platforms diagram-section js-diagram"
                                     style="opacity: 1; transform: translateX(0px);">

                                    <a href="/mobile" class="diagram-product diagram-product--sigma"
                                       data-analytics-action="visit_sigma" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path class="hover-fillLight"
                                                  d="M24 48c-2.6 0-5-.3-7.2-1.1V35.2H4v2.1c-2.6-4-4-8.6-4-13.3C0 12.6 7.8 3.2 18.4.6V4h14.4V1.6C41.8 5.1 48 13.8 48 24c0 13.3-10.7 24-24 24z"
                                                  fill="#beb0f4"></path>
                                            <path class="hover-fillDark"
                                                  d="M45.6 24H32.8v17.6H17.6v-.2 5.8c-6.4-1.8-11.7-6.1-14.9-12 2.1-6.6 8-10.9 14.9-11.2V.8C19.7.3 21.9 0 24 0c3.4 0 6.7.6 9.6 1.9v8c0 6.1 4.5 10.9 10.2 11.7 1 .2 1.8 1.3 1.8 2.4z"
                                                  fill="#7356b6"></path>
                                            <path
                                                d="M45.6 24c0 1.1-.8 2.1-1.8 2.2-5.8 1-10.2 5.8-10.2 11.7v5.3c-3 1.4-6.2 2.2-9.6 2.2-2.2 0-4.3-.3-6.4-1V40c0-7 5.8-13 12.5-13.8C31.2 26 32 25.1 32 24h13.6zM4 15.7C6.6 9.8 11.5 5.3 17.6 3.4V8c0 7 5.8 12.8 12.5 13.8 1.1.2 1.9 1.1 1.9 2.2H17.9C12 24 6.7 20.6 4 15.7z"
                                                fill="#FFF"></path>
                                        </svg>
                                        <span>MOBILE APP</span>
                                    </a>


                                    <a href="{{ route('advertisers') }}" class="diagram-product diagram-product--connect"
                                       data-analytics-action="visit_connect" data-analytics-source="section_new_payments_stack">
                                        <svg viewBox="0 0 48 48">
                                            <path fill="#68D4F8" class="hover-fillLight"
                                                  d="M48 24c0 13.255-10.745 24-24 24S0 37.255 0 24 10.745 0 24 0c1.363 0 2.698.12 4 .338V15h5v5h14.662c.218 1.302.338 2.637.338 4z"></path>
                                            <path fill="#FFF"
                                                  d="M16.99 29.966L17 17l-5.55-.006a1.02 1.02 0 0 0-.725.3L2.65 25.446a1.55 1.55 0 0 0-.44 1.28c1.22 9.944 9.1 17.825 19.042 19.047.472.058.945-.104 1.28-.44l8.172-8.076c.192-.193.3-.453.3-.725L31 31l-12.985-.01a1.023 1.023 0 0 1-1.024-1.024z"></path>
                                            <path fill="#217AB7" class="hover-fillDark"
                                                  d="M47.697 20.195L37.194 30.702a1.03 1.03 0 0 1-.726.3h-5.462V18.03c0-.567-.46-1.025-1.025-1.025H16.994V11.52c0-.274.108-.534.3-.726L27.783.3C38 1.916 46.07 9.98 47.698 20.194z"></path>
                                        </svg>
                                        <span>ADVERTISERS</span>
                                    </a>
                                </div>
                                <div class="diagram-platforms-content diagram-content js-diagram-explanation text-block-q"
                                     style="opacity: 1; transform: translateX(0px);">
                                    <h4 class="common-UppercaseText diagram-title">
                                        Infrastructure
                                    </h4>
                                    <p class="common-BodyText">
                                        Our cloud-based infrastructure provides reliability, scalability, and security.
                                    </p>
                                </div>
                                <div class="diagram-infra diagram-section js-diagram"
                                     style="opacity: 1; transform: translateX(0px);">
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                    <div class="diagram-infra-service" aria-hidden="true"></div>
                                </div>

                            </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section  class="
         Section
         theme--Dark
         flavor--Chroma
         accent--Cyan
         Section--angleBoth
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div id="black-block" style="height:700px;" class="Section__layoutContainer">
                <div class="Section__layout">
                    <div class="
                        ColumnLayout
                        " data-columns="2,2">


                        <div id="right-block" class="
                           RowLayout
                           " style="margin-top:-50px;--rowLayoutGap: var(--rowLayoutGapLarge)">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingLarge);">
                                <header class="Copy__header">
                                    <h2 class="Copy__caption">App designed for you</h2>
                                    <h1 class="Copy__title">The world’s most powerful and easy-to-use wallet</h1>
                                </header>
                                <div class="Copy__body">
                                    We have developed the mobile app for your phone so that you can track your crypto
                                    BTC, ETH, LTC and DOGE funds at any time.
<br><br>
                                            <a style="position:relative;z-index: 99999" class="
                                       CtaButton
                                       variant--Button
                                       CtaButton--arrow
                                       " href="/mobile" data-js-controller="AnalyticsButton" data-analytics-category="Buttons"
                                               data-analytics-action="Clicked"
                                               data-analytics-label="Developer docs CTA">
                                                Download
                                                now﻿
                                                <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                     aria-hidden="true">
                                                    <g fill-rule="evenodd">
                                                        <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                        <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                    </g>
                                                </svg>
                                            </a>

                                </div>

                            </section>
                        </div>

                        <div id="left-mobile" class="
                           RowLayout
                           " style="--rowLayoutGap: var(--rowLayoutGapLarge)">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingLarge);">


                                <figure style="transform:scale(0.8);position:relative;left:150px;top:-220px;margin: 0 !important;" class="HomepageHeroGraphic__phone PhoneGraphic PhoneGraphic--scale"
                                        aria-hidden="true">
                                    <img style="box-shadow: 0 0 5px gray;border-radius: 30px" src="/storage/transactions.png" height="100%" width="100%">
                                </figure>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @media screen and (max-width:800px) {
        #left-mobile {
            display: none;
        }

        #black-block {
            height: auto;
        }

        #right-block {
            margin-top: 0 !important;
        }

    }
</style>



<section class="
         Section
         theme--White
         flavor--Chroma
         accent--Blurple
         Section--angleBoth
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">

                    <div class="StripeSet StripeSet--TopRight" data-js-controller="StripeSet" aria-hidden="true">
                        <div class="Stripe Stripe--accentNone Stripe--insetNormal Stripe--widthFull" aria-hidden="true" data-js-target-list="StripeSet.stripes"></div>

                        <div class="Stripe Stripe--accentNone Stripe--insetNone Stripe--widthNormal" aria-hidden="true" data-js-target-list="StripeSet.stripes" style="margin-top:20px;transform: translateY(-33px);"></div>

                        <div style="margin-top:20px;"  aria-hidden="true" data-js-target-list="StripeSet.stripes">
                            <div class="Stripe__intersection" data-js-target="StripeSet.intersection" style="transform: translateY(-33.25px);"></div>
                        </div>
                    </div>
                    <div class="StripeSet StripeSet--BottomLeft" data-js-controller="StripeSet" aria-hidden="true" data-js-align="End">
                        <div class="Stripe Stripe--accentNone Stripe--insetNone Stripe--widthNormal" aria-hidden="true" data-js-target-list="StripeSet.stripes" style="margin-top:-10px;transform: translateY(24px);"></div>

                        <div class="Stripe Stripe--accentNone Stripe--insetSmall Stripe--widthFull" aria-hidden="true" data-js-target-list="StripeSet.stripes"></div>

                        <div
                            class="Stripe Stripe--accentNone Stripe--insetNone Stripe--widthNormal Stripe--intersectionInsetSmall Stripe--intersectionWidthFull"
                            aria-hidden="true"
                            data-js-target-list="StripeSet.stripes"
                            style="transform: translateY(24px);"
                        >
                            <div  class="Stripe__intersection" data-js-target="StripeSet.intersection" style="transform: translateY(-24.25px);"></div>
                        </div>
                    </div>



                    <div class="
                        RowLayout
                        ">
                        <div class="
                           ColumnLayout
                           " data-columns="3,1">
                            <section class="
                              Copy
                              variant--Section
                              " style="--paddingRight: var(--columnPaddingLarge);">
                                <header class="Copy__header">
                                    <h2 class="Copy__caption">Why Walletex</h2>
                                    <h1 class="Copy__title">A technology - first approach to keep your crypto</h1>
                                </header>
                            </section>
                        </div>
                        <div data-js-controller="AnimationSequence">
                            <div class="
                              ColumnLayout
                              " data-columns="1,1,1,1">
                                <section class="
                                 Copy
                                 variant--Detail
                                 ">
                                    <header class="Copy__header">
                                        <div class="Copy__icon">
                                            <div class="AnimatedIcon NodesIcon">
                                                <svg class="AnimatedIcon__icon" width="96" height="96"
                                                     preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                     xmlns="http://www.w3.org/2000/svg" data-js-controller="NodesIcon">
                                                    <defs>
                                                        <path id="nodesIconSegment"
                                                              d="M20 41.15l9.7 5.55a1.5 1.5 0 0 1 0 2.6L20 54.85v-13.7z"></path>
                                                        <circle id="nodesIconDot" cx="34" cy="48" r="6"></circle>
                                                        <clippath id="nodesIconClipPath">
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="0"
                                                                 y="-24"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="21"
                                                                 y="-12"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="21"
                                                                 y="12"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="0"
                                                                 y="24"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="-21"
                                                                 y="12"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                            <use class="NodesIcon__dot" href="#nodesIconDot" x="-21"
                                                                 y="-12"
                                                                 data-js-target-list="NodesIcon.clipPathDots"></use>
                                                        </clippath>
                                                    </defs>
                                                    <g class="NodesIcon__segments">
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(0deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(60deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(120deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(180deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(240deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(300deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                    </g>
                                                    <g class="NodesIcon__dots">
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="0" y="-24"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="21" y="-12"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="21" y="12"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="0" y="24"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="-21" y="12"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                        <use class="NodesIcon__dot" href="#nodesIconDot" x="-21" y="-12"
                                                             fill="var(--blendForeground)"
                                                             data-js-target-list="NodesIcon.dots"></use>
                                                    </g>
                                                    <g clip-path="url(#nodesIconClipPath)">
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(0deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(60deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(120deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(180deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(240deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                        <g class="NodesIcon__segmentRotator"
                                                           style="transform: rotate(300deg);"
                                                           data-js-target-list="NodesIcon.segmentRotators">
                                                            <use class="NodesIcon__segment" href="#nodesIconSegment"
                                                                 fill="var(--blendIntersection)"
                                                                 data-js-target-list="NodesIcon.segments"></use>
                                                        </g>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                        <h1 class="Copy__title">Intelligent optimizations</h1>
                                    </header>
                                    <div class="Copy__body">
                                        <p>
                                            Our machine learning models train on billions of data points and help
                                            increase revenue across conversion, fraud, revenue recovery, and more.
                                        </p>
                                    </div>
                                </section>
                                <section class="
                                 Copy
                                 variant--Detail
                                 ">
                                    <header class="Copy__header">
                                        <div class="Copy__icon">
                                            <div class="AnimatedIcon FastForwardIcon">
                                                <svg class="AnimatedIcon__icon" width="96" height="96"
                                                     preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                     xmlns="http://www.w3.org/2000/svg"
                                                     data-js-controller="FastForwardIcon">
                                                    <defs>
                                                        <path id="fastForwardIconArrow"
                                                              d="M19.15 31.36l21.53 15.15a2 2 0 0 1 0 3.27L19.15 64.93A2 2 0 0 1 16 63.29V33a2 2 0 0 1 3.15-1.64z"></path>
                                                        <clippath id="fastForwardIconClipPath">
                                                            <use href="#fastForwardIconArrow"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="FastForwardIcon.firstBackArrows"
                                                                 data-js-bbox="firstHiddenArrow"></use>
                                                            <use href="#fastForwardIconArrow"
                                                                 transform="translate(-42, 0)"
                                                                 fill="var(--blendBackground)"
                                                                 data-js-target-list="FastForwardIcon.secondBackArrows"
                                                                 data-js-bbox="secondHiddenArrow"></use>
                                                        </clippath>
                                                    </defs>
                                                    <use href="#fastForwardIconArrow" fill="var(--blendBackground)"
                                                         data-js-target="FastForwardIcon.firstHiddenArrow"
                                                         style="visibility: hidden;"></use>
                                                    <use href="#fastForwardIconArrow" transform="translate(-42, 0)"
                                                         fill="var(--blendBackground)"
                                                         data-js-target="FastForwardIcon.secondHiddenArrow"
                                                         style="visibility: hidden;"></use>
                                                    <use href="#fastForwardIconArrow" fill="var(--blendBackground)"
                                                         data-js-target-list="FastForwardIcon.firstBackArrows"></use>
                                                    <use href="#fastForwardIconArrow" fill="var(--blendBackground)"
                                                         data-js-target-list="FastForwardIcon.secondBackArrows"
                                                         style="opacity: 0;"></use>
                                                    <use href="#fastForwardIconArrow" transform="translate(14, 0)"
                                                         fill="var(--blendForeground)"
                                                         data-js-target-list="FastForwardIcon.firstFrontArrows"></use>
                                                    <use href="#fastForwardIconArrow" fill="var(--blendForeground)"
                                                         data-js-target-list="FastForwardIcon.secondFrontArrows"
                                                         style="opacity: 0;"></use>
                                                    <g clip-path="url(#fastForwardIconClipPath)">
                                                        <use href="#fastForwardIconArrow" transform="translate(14, 0)"
                                                             fill="var(--blendIntersection)"
                                                             data-js-target-list="FastForwardIcon.firstFrontArrows"></use>
                                                        <use href="#fastForwardIconArrow"
                                                             fill="var(--blendIntersection)"
                                                             data-js-target-list="FastForwardIcon.secondFrontArrows"
                                                             style="opacity: 0;"></use>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                        <h1 class="Copy__title">Fastest-improving wallet</h1>
                                    </header>
                                    <div class="Copy__body">
                                        <p>
                                            We release hundreds of features and improvements each month to help you stay
                                            ahead of industry shifts. (On average, we deploy our system 16x per day.)
                                        </p>
                                    </div>
                                </section>
                                <section class="
                                 Copy
                                 variant--Detail
                                 ">
                                    <header class="Copy__header">
                                        <div class="Copy__icon">
                                            <div class="AnimatedIcon HealthIcon">
                                                <svg class="AnimatedIcon__icon" width="96" height="96"
                                                     preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                     xmlns="http://www.w3.org/2000/svg" data-js-controller="HealthIcon">
                                                    <defs>
                                                        <circle id="healthIconCircle" cx="35" cy="49" r="19"></circle>
                                                        <path id="healthIconCheck"
                                                              d="M47 28a9 9 0 1 1 0 18 9 9 0 0 1 0-18zm3.94 4.73L45 38.78 43.43 37a.83.83 0 0 0-1.3 1L44 41.2a1 1 0 0 0 1.7 0c.3-.41 6-7.57 6-7.57.75-.8-.16-1.51-.76-.9z"></path>
                                                        <clippath id="healthIconLineClipPath">
                                                            <circle cx="35" cy="49" r="17"></circle>
                                                        </clippath>
                                                        <clippath id="healthIconCircleClipPath">
                                                            <use href="#healthIconCircle"></use>
                                                        </clippath>
                                                    </defs>
                                                    <use href="#healthIconCircle" fill="var(--blendBackground)"></use>
                                                    <path class="HealthIcon__line"
                                                          d="M16 53h6l2.5-6L29 59l5-20.5L37 53l19 .09"
                                                          clip-path="url(#healthIconLineClipPath)"
                                                          data-js-target="HealthIcon.line"></path>
                                                    <use class="HealthIcon__check" href="#healthIconCheck"
                                                         fill="var(--blendForeground)"
                                                         data-js-target-list="HealthIcon.checks"></use>
                                                    <use class="HealthIcon__check" href="#healthIconCheck"
                                                         fill="var(--blendIntersection)"
                                                         clip-path="url(#healthIconCircleClipPath)"
                                                         data-js-target-list="HealthIcon.checks"></use>
                                                </svg>
                                            </div>
                                        </div>
                                        <h1 class="Copy__title">Battle-tested reliability</h1>
                                    </header>
                                    <div class="Copy__body">
                                        <p>
                                            Our systems operate with 99.9%+
                                            uptime and are highly scalable and redundant. Walletex is certified to the
                                            highest compliance standards.
                                        </p>
                                    </div>
                                </section>
                                <section class="
                                 Copy
                                 variant--Detail
                                 ">
                                    <header class="Copy__header">
                                        <div class="Copy__icon">
                                            <div class="AnimatedIcon GearsIcon">
                                                <svg class="AnimatedIcon__icon" width="96" height="96"
                                                     preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                     xmlns="http://www.w3.org/2000/svg" data-js-controller="GearsIcon">
                                                    <defs>
                                                        <path id="gearsIconSmall"
                                                              d="M29.5 28l1.13 3.13.64.13 2.24-2.46.93.38-.16 3.33c.19.11.37.23.54.36l3.02-1.42.7.71-1.41 3.02c.13.17.25.35.36.54l3.33-.16.38.93-2.46 2.24c.05.21.1.42.13.64L42 40.5v1l-3.13 1.13c-.04.25-.1.5-.15.73l2.48 2.15-.38.93-3.28-.24c-.14.24-.3.47-.47.7l1.48 2.94-.71.7-2.94-1.47c-.23.17-.46.33-.7.47l.24 3.28-.93.38-2.15-2.48c-.27.06-.54.12-.82.16L29.5 54h-1l-1.04-3.12c-.28-.04-.55-.1-.82-.16l-2.15 2.48-.93-.38.24-3.28c-.24-.14-.47-.3-.7-.47l-2.94 1.48-.7-.71 1.47-2.94c-.17-.23-.33-.46-.47-.7l-3.28.24-.38-.93 2.48-2.15a9.95 9.95 0 0 1-.16-.82L16 41.5v-1l3.12-1.04c.04-.25.08-.49.14-.73l-2.46-2.24.38-.93 3.33.16c.11-.19.23-.37.36-.54l-1.42-3.02.71-.7 3.02 1.41c.17-.13.35-.25.54-.36l-.16-3.33.93-.38 2.24 2.46s.42-.1.64-.13L28.5 28h1zM29 39a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"></path>
                                                        <path id="gearsIconLarge"
                                                              d="M41.8 38l.88 3.12c.28.03.56.08.83.14l1.9-2.63 1.5.55-.24 3.22c.25.13.49.27.73.42L50.08 41l1.24 1.02-1.35 2.95c.19.2.37.42.54.64l3.16-.8.8 1.38-2.27 2.31c.1.26.2.52.28.79l3.24.32.28 1.57-2.94 1.4v.84l2.94 1.4-.28 1.57-3.24.32c-.08.27-.18.53-.28.79l2.27 2.3-.8 1.4-3.16-.81c-.17.22-.35.43-.54.64l1.35 2.95L50.08 65l-2.68-1.82c-.24.15-.48.29-.73.42l.25 3.22-1.52.55-1.9-2.63c-.26.06-.54.1-.82.14L41.8 68h-1.6l-.88-3.12a12.1 12.1 0 0 1-.83-.14l-1.9 2.63-1.5-.55.24-3.22c-.25-.13-.49-.27-.73-.42L31.92 65l-1.24-1.02 1.35-2.95c-.19-.2-.37-.42-.54-.64l-3.16.8-.8-1.38 2.27-2.31c-.1-.26-.2-.52-.28-.79l-3.24-.32-.28-1.57 2.94-1.4v-.84L26 51.18l.28-1.57 3.24-.32c.08-.27.18-.53.28-.79l-2.27-2.3.8-1.4 3.16.81c.17-.22.35-.43.54-.64l-1.35-2.95L31.92 41l2.68 1.82c.24-.15.48-.29.73-.42l-.25-3.22 1.52-.55 1.9 2.63c.26-.06.54-.1.82-.14L40.2 38h1.6zM41 50a3 3 0 0 0-3.02 3A3 3 0 0 0 41 56a3 3 0 0 0 3.02-3A3 3 0 0 0 41 50z"></path>
                                                        <clippath id="gearsIconClipPath">
                                                            <use class="GearsIcon__gear--small" href="#gearsIconSmall"
                                                                 data-js-target-list="GearsIcon.smallGears"></use>
                                                        </clippath>
                                                    </defs>
                                                    <use class="GearsIcon__gear--small" href="#gearsIconSmall"
                                                         fill="var(--blendBackground)"
                                                         data-js-target-list="GearsIcon.smallGears"></use>
                                                    <use class="GearsIcon__gear--large" href="#gearsIconLarge"
                                                         fill="var(--blendForeground)"
                                                         data-js-target-list="GearsIcon.largeGears"></use>
                                                    <g clip-path="url(#gearsIconClipPath)">
                                                        <use class="GearsIcon__gear--large" href="#gearsIconLarge"
                                                             fill="var(--blendIntersection)"
                                                             data-js-target-list="GearsIcon.largeGears"></use>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                        <h1 class="Copy__title">Safety first</h1>
                                    </header>
                                    <div class="Copy__body">
                                        <p>
                                            Our wallet is the leader among cryptocurrency solutions for keeping
                                            your
                                            funds. You will not only save, but also increase your capital in BTC, ETH,
                                            LTC, DOGE.
                                        </p>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="
         Section
         HomepageGlobalSection
         theme--Dark
         flavor--Chroma
         accent--Cyan
         Section--angleTop
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <figure class="BackgroundGlobe" data-js-controller="BackgroundGlobe">
                    <div class="Globe js-globe"></div>
                </figure>
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">
                    <div class="
                        RowLayout
                        ">
                        <div class="
                           ColumnLayout
                           " data-columns="2,2">
                            <section class="
                              Copy
                              HomepageGlobalSection__copy
                              variant--Section
                              ">
                                <header class="Copy__header">
                                    <h2 class="Copy__caption">Global scale</h2>
                                    <h1 class="Copy__title">The backbone for online banking</h1>
                                </header>
                                <div class="Copy__body">
                                    For ambitious people around the world, Walletex makes keeping and moving crypto as
                                    simple, borderless, and programmable as the rest of the internet. Our teams are
                                    based in dozens of offices around the world and we process a huge amount of
                                    cryptocurrency every month.
                                </div>
                            </section>
                        </div>
                        <div class="
                           ColumnLayout
                           " data-columns="1,1,1,1">
                            <section class="
                              Copy
                              variant--Stat
                              ">
                                <header class="Copy__header">
                                    <h1 class="Copy__title">170M+</h1>
                                </header>
                                <div class="Copy__body">
                                    dollars total amount of crypto equivalent in Walletex
                                </div>
                            </section>
                            <section class="
                              Copy
                              variant--Stat
                              ">
                                <header class="Copy__header">
                                    <h1 class="Copy__title">40%</h1>
                                </header>
                                <div class="Copy__body">
                                    of U.S. adults keeping their crypto using Walletex
                                </div>
                            </section>
                            <section class="
                              Copy
                              variant--Stat
                              ">
                                <header class="Copy__header">
                                    <h1 class="Copy__title">17000+</h1>
                                </header>
                                <div class="Copy__body">
                                    average registrations per day in our system.
                                </div>
                            </section>
                            <section class="
                              Copy
                              variant--Stat
                              ">
                                <header class="Copy__header">
                                    <h1 class="Copy__title">35+</h1>
                                </header>
                                <div class="Copy__body">
                                    35 countries that use our system as their main wallet.
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="
         Section
         theme--White
         flavor--Chroma
         accent--Blurple
         Section--angleBottom
         Section--paddingNormal
         Section--hasGuides
         ">
    <div class="Section__masked">
        <div class="Section__backgroundMask">
            <div class="Section__background">
                <div class="
                     Guides
                     " aria-hidden="true">
                    <div class="Guides__container">
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                        <div class="Guides__guide"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="Section__container">
            <div class="Section__layoutContainer">
                <div class="Section__layout">
                    <div data-js-controller="AnimationSequence">
                        <div class="
                           ColumnLayout
                           " data-columns="2,1,1">
                            <section class="
                              Copy
                              variant--Footer
                              ">
                                <header class="Copy__header">
                                    <h1 class="Copy__title">Ready to get started?</h1>
                                </header>
                                <div class="Copy__body">
                                    <p>
                                        Explore Walletex, or
                                        create an account instantly and start keeping your crypto. You can also contact
                                        us so that we can help.
                                    </p>
                                </div>
                                <footer class="Copy__footer">
                                    <div class="Copy__ctaContainer">
                                        <a class="
                                       CtaButton
                                       variant--Button
                                       CtaButton--arrow
                                       " href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}" data-js-controller="AnalyticsButton LegacyAnalyticsButton "
                                           data-analytics-category="Buttons"
                                           data-analytics-action="Clicked"
                                           data-analytics-label="Start Now CTA"
                                           data-legacy-analytics-action="sign_up"
                                           data-legacy-analytics-source="footer_cta">
                                            {{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Start mow' }}
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <a class="
                                       CtaButton
                                       variant--Link
                                       CtaButton--arrow
                                       " href="{{ route('contacts') }}" data-js-controller="AnalyticsButton LegacyAnalyticsButton "
                                           data-analytics-category="Buttons" data-analytics-action="Clicked"
                                           data-analytics-label="Contact Sales CTA"
                                           data-legacy-analytics-action="contact_sales"
                                           data-legacy-analytics-source="footer_cta">
                                            Contact support
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </footer>
                            </section>
                            <section class="
                              Copy
                              variant--Detail
                              ">
                                <header class="Copy__header">
                                    <div class="Copy__icon">
                                        <div class="AnimatedIcon PricingIcon">
                                            <svg class="AnimatedIcon__icon" width="96" height="96"
                                                 preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                 xmlns="http://www.w3.org/2000/svg" data-js-controller="PricingIcon">
                                                <defs>
                                                    <path id="pricingIconTag"
                                                          d="M41.4 30.38l8.4 8.27A4 4 0 0 1 51 41.5V62a3 3 0 0 1-3 3H32a3 3 0 0 1-3-3V41.5a4 4 0 0 1 1.2-2.85l8.4-8.27a2 2 0 0 1 2.8 0zM40 36a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path>
                                                    <clippath id="pricingClipPath">
                                                        <use href="#pricingIconTag"
                                                             style="transform-origin: 40px 39px; transform: rotate(45deg)"
                                                             data-js-target-list="PricingIcon.tagBacks"></use>
                                                    </clippath>
                                                </defs>
                                                <use href="#pricingIconTag" fill="var(--blendBackground)"
                                                     style="transform-origin: 40px 39px; transform: rotate(45deg)"
                                                     data-js-target-list="PricingIcon.tagBacks"></use>
                                                <use class="PricingIcon__tag" href="#pricingIconTag"
                                                     fill="var(--blendForeground)" style="transform-origin: 40px 39px;"
                                                     data-js-target-list="PricingIcon.tagFronts"></use>
                                                <g clip-path="url(#pricingClipPath)">
                                                    <use class="PricingIcon__tag" href="#pricingIconTag"
                                                         fill="var(--blendIntersection)"
                                                         style="transform-origin: 40px 39px;"
                                                         data-js-target-list="PricingIcon.tagFronts"></use>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                    <h1 class="Copy__title">Always know what's going on</h1>
                                </header>
                                <div class="Copy__body">
                                    Our push notifications in our app always keep you up to date.
                                </div>
                                <footer class="Copy__footer">
                                    <div class="Copy__ctaContainer">
                                        <a class="
                                       CtaButton
                                       variant--Link
                                       CtaButton--arrow
                                       " href="/mobile" data-js-controller="AnalyticsButton" data-analytics-category="Buttons"
                                           data-analytics-action="Clicked"
                                           data-analytics-label="Pricing CTA">
                                            Mobile
                                            app
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </footer>
                            </section>
                            <section class="
                              Copy
                              variant--Detail
                              ">
                                <header class="Copy__header">
                                    <div class="Copy__icon">
                                        <div class="AnimatedIcon CodeFilesIcon">
                                            <svg class="AnimatedIcon__icon" width="96" height="96"
                                                 preserveAspectRatio="xMinYMin" viewBox="0 0 96 96"
                                                 xmlns="http://www.w3.org/2000/svg" data-js-controller="CodeFilesIcon">
                                                <defs>
                                                    <path id="codeFilesIconBack"
                                                          d="M21.13 28h16.74c1.79 0 2.43.19 3.08.53.66.35 1.17.86 1.52 1.52.34.65.53 1.3.53 3.08v24.74c0 1.79-.19 2.43-.53 3.08a3.63 3.63 0 0 1-1.52 1.52c-.65.34-1.3.53-3.08.53H21.13c-1.79 0-2.43-.19-3.08-.53a3.63 3.63 0 0 1-1.52-1.52c-.34-.65-.53-1.3-.53-3.08V33.13c0-1.79.19-2.43.53-3.08.35-.66.86-1.17 1.52-1.52.65-.34 1.3-.53 3.08-.53z"></path>
                                                    <path id="codeFilesIconFront"
                                                          d="M45.95 33.53c.66.35 1.17.86 1.52 1.52.34.65.53 1.3.53 3.08v24.74c0 1.79-.19 2.43-.53 3.08a3.63 3.63 0 0 1-1.52 1.52c-.65.34-1.3.53-3.08.53H26.13c-1.79 0-2.43-.19-3.08-.53a3.63 3.63 0 0 1-1.52-1.52c-.34-.65-.53-1.3-.53-3.08V48c0-3-1-7 9-6 0-2-1-9 4.5-9H43c1.78 0 2.3.19 2.95.53z"
                                                          data-js-target-list="CodeFilesIcon.fileFrontPaths"
                                                          mask="url(#codeFilesCaretMask)"></path>
                                                    <path id="codeFilesIconCarets"
                                                          d="M37.57 52.3a.5.5 0 0 0-.64.04l-.86.82-.06.07a.5.5 0 0 0 .04.64L39 57l-2.95 3.13-.06.08a.5.5 0 0 0 .08.63l.86.82.07.05a.5.5 0 0 0 .64-.08L42 57l-4.36-4.63zm-5.5.04a.5.5 0 0 0-.7.03L27 57l4.36 4.63c.2.2.51.21.71.03l.86-.82c.2-.19.21-.5.02-.7L30 57l2.95-3.13a.5.5 0 0 0-.02-.71l-.86-.82z"></path>
                                                    <clippath id="codeFilesClipPath">
                                                        <use href="#codeFilesIconBack"
                                                             data-js-target-list="CodeFilesIcon.fileBacks"></use>
                                                    </clippath>
                                                    <mask id="codeFilesCaretMask">
                                                        <path
                                                            d="M45.95 33.53c.66.35 1.17.86 1.52 1.52.34.65.53 1.3.53 3.08v24.74c0 1.79-.19 2.43-.53 3.08a3.63 3.63 0 0 1-1.52 1.52c-.65.34-1.3.53-3.08.53H26.13c-1.79 0-2.43-.19-3.08-.53a3.63 3.63 0 0 1-1.52-1.52c-.34-.65-.53-1.3-.53-3.08V48c0-3-1-7 9-6 0-2-1-9 4.5-9H43c1.78 0 2.3.19 2.95.53z"
                                                            data-js-target-list="CodeFilesIcon.fileFrontPaths"
                                                            fill="white"></path>
                                                        <path
                                                            d="M37.57 52.3a.5.5 0 0 0-.64.04l-.86.82-.06.07a.5.5 0 0 0 .04.64L39 57l-2.95 3.13-.06.08a.5.5 0 0 0 .08.63l.86.82.07.05a.5.5 0 0 0 .64-.08L42 57l-4.36-4.63zm-5.5.04a.5.5 0 0 0-.7.03L27 57l4.36 4.63c.2.2.51.21.71.03l.86-.82c.2-.19.21-.5.02-.7L30 57l2.95-3.13a.5.5 0 0 0-.02-.71l-.86-.82z"
                                                            fill="#000" x="-27"
                                                            data-js-target-list="CodeFilesIcon.carets"></path>
                                                        <path
                                                            d="M37.57 52.3a.5.5 0 0 0-.64.04l-.86.82-.06.07a.5.5 0 0 0 .04.64L39 57l-2.95 3.13-.06.08a.5.5 0 0 0 .08.63l.86.82.07.05a.5.5 0 0 0 .64-.08L42 57l-4.36-4.63zm-5.5.04a.5.5 0 0 0-.7.03L27 57l4.36 4.63c.2.2.51.21.71.03l.86-.82c.2-.19.21-.5.02-.7L30 57l2.95-3.13a.5.5 0 0 0-.02-.71l-.86-.82z"
                                                            fill="#000"
                                                            data-js-target-list="CodeFilesIcon.carets"></path>
                                                    </mask>
                                                </defs>
                                                <use href="#codeFilesIconBack" fill="var(--blendBackground)"
                                                     data-js-target-list="CodeFilesIcon.fileBacks"></use>
                                                <use href="#codeFilesIconFront" fill="var(--blendForeground)"
                                                     data-js-target-list="CodeFilesIcon.fileFronts"></use>
                                                <g clip-path="url(#codeFilesClipPath)">
                                                    <use href="#codeFilesIconFront" fill="var(--blendIntersection)"
                                                         data-js-target-list="CodeFilesIcon.fileFronts"></use>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                    <h1 class="Copy__title">Unique development</h1>
                                </header>
                                <div class="Copy__body">
                                    Running with Walletex in as little as 40 seconds.
                                </div>
                                <footer class="Copy__footer">
                                    <div class="Copy__ctaContainer">
                                        <a class="
                                       CtaButton
                                       variant--Link
                                       CtaButton--arrow
                                       " href="{{ route('about') }}" data-js-controller="AnalyticsButton" data-analytics-category="Buttons"
                                           data-analytics-action="Clicked"
                                           data-analytics-label="Docs CTA">
                                            Check out﻿
                                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                                 aria-hidden="true">
                                                <g fill-rule="evenodd">
                                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </footer>
                            </section>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@include('main.footer')




<script defer="" src="/storage/js(1)"></script>
<script defer="" src="/storage/analytics.js"></script>
<script>window.dataLayer = window.dataLayer || [];
    const now = new Date();

    function gtag() {
        dataLayer.push(arguments);
    }

    window.ga = window.ga || function () {
        (ga.q = ga.q || []).push(arguments)
    };
    ga.l = +new Date;
    gtag('js', now);
    ga('create', 'UA-12675062-1', {
        transport: 'beacon',
        cookieFlags: 'samesite=lax',
    });
    ga('send', 'pageview', {transport: 'beacon'});

    gtag('config', 'G-SEKFWD1C9J', {
        groups: 'walletex',
        send_page_view: false,
        transport_type: 'beacon',
        cookie_flags: 'samesite=lax',
    });

    ga('create', 'UA-12675062-7', {
        name: 'walletex',
        transport: 'beacon',
        cookieFlags: 'samesite=lax',
    });

</script>
<script defer="" src="/storage/imt.js"></script>
<iframe src="/storage/store.html" style="display: none;"></iframe>
</body>
</html>
