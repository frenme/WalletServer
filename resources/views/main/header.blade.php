<style>
    .SiteNavItem__label {
        font-family: Arial !important;
    }
    .SiteNavItem__body {
        font-family: Arial !important;
    }
</style>
<header style="z-index: 9999" class="
   SiteHeader
   SiteHeader--noTransitions
   theme--Transparent
   flavor--
   variant--Overlay
   SiteHeader--hasGuides
   " data-js-controller="SiteHeader">
    <div class="SiteHeader__guidesContainer">
        <div class="
         Guides
         SiteHeader__guides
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
    <div class="SiteHeader__container">
        <div class="SiteHeader__navContainer">
            <h1 class="SiteHeader__logo">
                <a href="/" class="SiteHeader__logoLink" data-js-controller="AnalyticsButton"
                   data-analytics-category="Navigation" data-analytics-action="Clicked"
                   data-analytics-label="Walletex Logo">
                    <img src="/storage/{{ (\Illuminate\Support\Facades\Request::url() == url("/")) ? 'logo-email1.png' : 'logo.svg' }}" width="30">
                    <span class="Copy__body"
                          style="font-family: Camphor, Open Sans, Segoe UI, sans-serif !important;position:relative;right:-5px;top:-18px;color:{{ (\Illuminate\Support\Facades\Request::url() == url("/")) ? 'white' : '#3D4255' }}; font-size:20px;">Walletex Org.</span>
                </a>
            </h1>
            <nav class="SiteHeaderNav">
                <ul style="font-size: 16px" class="SiteHeaderNav__list">
                    <li class="SiteHeaderNavItem">
                        <button class="SiteHeaderNavItem__link" aria-haspopup="true" aria-expanded="false"
                                data-js-target-list="SiteHeader.dropdownTriggers" style="color:{{$data['color']}};">
                            About
                        </button>
                    </li>
                    <li class="SiteHeaderNavItem">
                        <button class="SiteHeaderNavItem__link"
                                aria-haspopup="true" aria-expanded="false"
                                data-js-target-list="SiteHeader.dropdownTriggers" style="color:{{$data['color']}};">For
                            you
                        </button>
                    </li>
                    <li class="SiteHeaderNavItem">
                        <button class="SiteHeaderNavItem__link" aria-haspopup="true" aria-expanded="false"
                                data-js-target-list="SiteHeader.dropdownTriggers" style="color:{{$data['color']}};">
                            Company
                        </button>
                    </li>
                    <li class="SiteHeaderNavItem">
                        <a class="SiteHeaderNavItem__link" href="{{ route('earn') }}" data-js-controller="AnalyticsButton"
                           data-analytics-category="Navigation" data-analytics-label="Earn"
                           style="color:{{$data['color']}};">Earn</a>
                    </li>
                </ul>
            </nav>
            <nav style="font-size: 16px" class="SiteHeader__ctaNav">
                <a class="
               CtaButton
               variant--Button
               CtaButton--arrow
               " href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}" data-js-controller="AnalyticsButton"
                   data-analytics-category="Buttons"
                   data-analytics-action="Clicked" data-analytics-label="Login">
                    <template data-mount-target=".DashboardLoginButton__label"
                              data-mount-on-state="logged-out"></template>
                    <template data-mount-target=".DashboardLoginButton__label"
                              data-mount-on-state="logged-in"></template>
                    <span style="color:{{$data['color']}};">
               {{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Sign in' }}﻿
               </span>﻿
                    <svg style="color:{{$data['color']}};" class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                         aria-hidden="true">
                        <g fill-rule="evenodd">
                            <path class="HoverArrow__linePath" d="M0 5h7"></path>
                            <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                        </g>
                    </svg>
                </a>
            </nav>
            <nav class="SiteHeader__menuNav">
                <a class="MenuButton" href="/#" title="Open mobile navigation"
                   data-js-target="SiteHeader.menuButton">
                    <svg width="16" height="10" viewBox="0 0 16 10">
                        <title>Open mobile navigation</title>
                        <g fill="{{$data['color']}}" fill-rule="evenodd">
                            <rect y="8" width="16" height="2" rx="1"></rect>
                            <rect y="4" width="16" height="2" rx="1"></rect>
                            <rect width="16" height="2" rx="1"></rect>
                        </g>
                    </svg>
                </a>
            </nav>
        </div>
    </div>

    <div class="
      SiteMobileMenu
      theme--White
      flavor--Chroma
      accent--Blurple
      SiteHeader__mobileMenu
      " data-js-target="SiteHeader.mobileMenu">
        <div style="border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.07);"  class="
         Card
         Card--shadowXLarge
         SiteMobileMenu__card
         ">



            <section style="font-size: 14px" class="SiteMenuSection">
                <div class="SiteMenuSection__body">
                    <section class="
                  SiteNavList
                  SiteNavList--iconSizeNormal
                  " data-column-count="2">
                        <h1 class="SiteNavList__title">Info</h1>
                        <ul class="SiteNavList__list">
                            <li style="margin-left: 2px;" class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('earn') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Product" tabindex="-1">
                                    <svg class="ProductIcon ProductIcon--Capital SiteNavItem__icon" width="40"
                                         height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                        <title>
                                            Capital logo
                                        </title>
                                        <g fill="none" fill-rule="evenodd">
                                            <circle fill="var(--iconLightColor, var(--iconHoverLightColor, #96F))"
                                                    fill-rule="nonzero" cx="20" cy="20" r="20"></circle>
                                            <path
                                                d="M18.33 36.67c0-10.1-8.16-18.3-18.25-18.34C0 18.88 0 19.44 0 20a20 20 0 0 0 20 20v-1.67c-.92 0-1.67-.74-1.67-1.66z"
                                                fill="var(--iconDarkColor, var(--iconHoverDarkColor, #3D00B5))"></path>
                                            <path
                                                d="M18.9 5.83a25 25 0 0 0-8.64 15.65c5.05 3.4 8.07 9.1 8.07 15.19 0 .92.75 1.66 1.67 1.66V5.47c-.4-.01-.78.12-1.1.36z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                            <path
                                                d="M21.1 5.83a25 25 0 0 1 8.64 15.65 18.33 18.33 0 0 0-8.07 15.19c0 .92-.75 1.66-1.67 1.66V5.47c.4-.01.78.12 1.1.36z"
                                                fill="var(--iconDarkColor, var(--iconHoverDarkColor, #3D00B5))"></path>
                                            <path
                                                d="M36.67 18.63c-8.7 1.61-15 9.2-15 18.04 0 .92-.75 1.66-1.67 1.66.6 0 1.17 0 1.74-.09h.24l1.19-.16.46-.09a18.33 18.33 0 0 0 14.7-18v.01a1.38 1.38 0 0 0-1.66-1.37z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Earn
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('about') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Product" tabindex="-1">
                                    <svg class="ProductIcon ProductIcon--Billing SiteNavItem__icon" width="40"
                                         height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                        <title></title>
                                        <g fill-rule="nonzero" fill="none">
                                            <circle fill="var(--iconLightColor, var(--iconHoverLightColor, #00D924))"
                                                    cx="20" cy="20" r="20"></circle>
                                            <path
                                                d="M29.23 4.17A18.33 18.33 0 0 0 2.3 24.76a.95.95 0 0 0 1.88-.27 13.33 13.33 0 0 1 20-11.7c1.72 1 1.84 2.61 2.5 4.6 1.2 3.64 1 7.67-2.3 9.71a.9.9 0 0 0 .65 1.67 13.33 13.33 0 0 0 4.21-24.6z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                            <circle fill="var(--iconDarkColor, var(--iconHoverDarkColor, #008734))"
                                                    cx="20" cy="20" r="8.33"></circle>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           About
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('contacts') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Product" tabindex="-1">
                                    <svg class="ProductIcon ProductIcon--Terminal SiteNavItem__icon" width="40"
                                         height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                        <title></title>
                                        <g fill-rule="nonzero" fill="none">
                                            <path
                                                d="M39.86 22.04l.01.04a20 20 0 0 1-39.71.42c-.06-.22-.06-.39 0-.5l-.03.06H.9c25.15-.04 38.14-.05 38.96-.02z"
                                                fill="var(--iconLightColor, var(--iconHoverLightColor, #96F))"></path>
                                            <path
                                                d="M8 22v10.9c-.02.84.4 1.62 1.1 2.1a19.3 19.3 0 0 0 21.8 0 2.48 2.48 0 0 0 1.1-2.1V22H8z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                            <path
                                                d="M39.9 22.04c0 .67.1-1.35.1-2.04A20 20 0 1 0 .1 22.06a7479 7479 0 0 1 39.8-.02z"
                                                fill="var(--iconDarkColor, var(--iconHoverDarkColor, #3D00B5))"></path>
                                            <path
                                                d="M32 19H8v-6.73C8 10.47 9.54 9 11.43 9h17.14c1.9 0 3.43 1.47 3.43 3.27V19z"
                                                fill="var(--iconLightColor, var(--iconHoverLightColor, #96F))"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Contacts
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('features') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Product" tabindex="-1">
                                    <svg class="ProductIcon ProductIcon--Connect SiteNavItem__icon" width="40"
                                         height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                        <title></title>
                                        <g fill="none" fill-rule="evenodd">
                                            <path
                                                d="M40 20A20 20 0 1 1 23.85.37c5.56 6.05 9.5 9.66 15.83 15.83.23 1.25.33 2.53.32 3.8z"
                                                fill="var(--iconLightColor, var(--iconHoverLightColor, #2FE5E5))"
                                                fill-rule="nonzero"></path>
                                            <path fill="var(--iconLightColor, var(--iconHoverLightColor, #0073E6))"
                                                  d="M13 13h14v14H13z"></path>
                                            <path
                                                d="M13.82 9.82c-.3.3-.82.7-.82 1.14V13l12 .03c.92 0 1.99.75 1.99 1.67V27H29c.44 0 .87-.51 1.18-.82l9.52-9.67A20 20 0 0 0 23.63.33l-9.8 9.49z"
                                                fill="var(--iconDarkColor, var(--iconHoverDarkColor, #003F7F))"
                                                fill-rule="nonzero"></path>
                                            <path
                                                d="M27 27H15c-.92 0-2-1.08-2-2V13h-2c-.45 0-.87.51-1.18.82l-7.5 7.5c-.37.37-.55.88-.49 1.39a18.33 18.33 0 0 0 15.34 15.43 1.6 1.6 0 0 0 1.39-.47l7.59-7.5c.32-.3.84-.73.85-1.17v-2z"
                                                fill="var(--iconKnockoutColor, #FFF)" fill-rule="nonzero"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Features
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('faq') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Product" tabindex="-1">
                                    <svg class="ProductIcon ProductIcon--Payouts SiteNavItem__icon" width="40"
                                         height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                        <title>
                                            Payouts logo
                                        </title>
                                        <g fill-rule="nonzero" fill="none">
                                            <circle fill="var(--iconLightColor, var(--iconHoverLightColor, #2FE5E5))"
                                                    cx="20" cy="20" r="20"></circle>
                                            <path
                                                d="M8.68 21.18a1.67 1.67 0 0 1 0-2.36l5.07-5.07-5.47-5.47a1.67 1.67 0 0 0-2.45.1 18.33 18.33 0 0 0 0 23.29 1.67 1.67 0 0 0 2.45.1l5.47-5.52-5.07-5.07z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                            <path
                                                d="M8.68 21.18l5.07 5.07L20 20l-6.25-6.25-5.07 5.07c-.65.66-.65 1.7 0 2.36z"
                                                fill="var(--iconLightColor, var(--iconHoverLightColor, #0073E6))"></path>
                                            <path
                                                d="M13.75 26.25l12.68 12.68c2.91-.97 5.56-2.6 7.74-4.76L20 20l-6.25 6.25zM26.43 1.07L13.75 13.75 20 20 34.17 5.83a19.95 19.95 0 0 0-7.74-4.76z"
                                                fill="var(--iconDarkColor, var(--iconHoverDarkColor, #003F7F))"></path>
                                            <path
                                                d="M32.84 21.18a1.67 1.67 0 0 1 0-2.36L36.67 15c.48-.48.62-1.2.35-1.82-.92-2.3-2.3-4.4-4.05-6.15L20 20l12.97 12.97a18.42 18.42 0 0 0 4.05-6.15c.26-.62.12-1.34-.35-1.82l-3.83-3.82z"
                                                fill="var(--iconKnockoutColor, #FFF)"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Q&A
                           </span>
                           </span>
                                </a>
                            </li>
                        </ul>
                    </section>
                </div>
            </section>




            <section style="font-size:14px;" class="SiteMenuSection">
                <div class="SiteMenuSection__body">
                    <section class="
                  SiteNavList
                  SiteNavList--iconSizeNormal
                  " data-column-count="2">
                        <ul class="SiteNavList__list">
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('docs') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Docs" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.04 2c1.91 0 3.46.9 3.46 2.55V15c-.45 0-.9-.3-1.17-.53-.86-.71-2.52-.75-4.31-.75H.83a.82.82 0 0 1-.59-.25.86.86 0 0 1-.24-.6V2.85C0 2.38.37 2 .83 2h3.2zm11.13 0c.22 0 .43.1.59.25.15.16.24.38.24.6v10.02c0 .23-.09.44-.24.6a.82.82 0 0 1-.6.25h-1.18c-1.8 0-3.45.04-4.3.75-.28.23-.73.53-1.18.53V4.55C8.5 2.91 10.05 2 11.96 2h3.2z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Documentation
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="/mobile"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Company" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.8 1.96c.12.17.19.37.2.58v8.52c-.02.42-.26.8-.64.97l-6.9 3.2c-.3.13-.63.13-.92 0l-6.9-3.2a1.1 1.1 0 0 1-.64-.97V2.54c0-.2.07-.41.2-.58L8 5.56l7.8-3.6zM4.37 0C4.75.82 6.23 1.43 8 1.43c1.77 0 3.24-.61 3.63-1.43h.1v1.23c0 1.01-1.67 1.84-3.73 1.84-2.07 0-3.74-.83-3.74-1.84V0h.1z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Mobile App
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('advertisers') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Company" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0 13V5a1 1 0 0 1 1-1h1v9a.5.5 0 1 0 1 0V3a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v9a3 3 0 0 1-3 3H2a2 2 0 0 1-2-2zm14-3H5v1h9v-1zm0-6h-4v4h4V4zM8 7H5v1h3V7zm0-3H5v1h3V4z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           For advertisers
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('enterprise')."#contact-us" }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Support" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <g fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                           fill-rule="nonzero">
                                            <path
                                                d="M8.9 13.48a5.35 5.35 0 0 1-6.19.5l-2.48.82c-.18.06-.27-.03-.21-.2l.83-2.5A5.37 5.37 0 0 1 5.16 4a6.21 6.21 0 0 0 3.74 9.48z"></path>
                                            <path
                                                d="M14.98 10.12a5.37 5.37 0 1 0-1.86 1.86l2.48.83c.18.06.27-.03.21-.2l-.83-2.5z"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Support
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('partners') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Company" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 0a2.5 2.5 0 0 1 2.45 2H15a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2v-4h-2v4H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1h.55A2.5 2.5 0 0 1 12 0zM3.5 4A3.5 3.5 0 0 1 7 7.5V15a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V7.5A3.5 3.5 0 0 1 3.5 4zm0 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Our partners
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('enterprise') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Pricing" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zm.02 1A7.04 7.04 0 0 0 2 4.37l.9-.32c.08-.03.16 0 .2.07l.17.25a.17.17 0 0 0 .27 0l.7-.82.13-.25a.16.16 0 0 0-.08-.19l-.15-.1a.15.15 0 0 1 0-.24l.79-.5.27.14-.34.5L6 2.47a.17.17 0 0 1 .16 0l.34.24-1.3.54a.14.14 0 0 0-.07.09l-.22.32a.16.16 0 0 0 0 .22c.06.06.16.07.22 0l.49-.17h.07l.56.06c.03.02.08.02.11 0l.96-.71a.15.15 0 0 0 0-.22l-.53-.82a.16.16 0 0 1 0-.19.16.16 0 0 1 .18-.06l1.47-.24h.1l1 .5c.04.02.07.04.1.08l.1.27a.16.16 0 0 1-.12.2l-.7.11.5.33c.07.04.08.14.04.2l-.53.75a.17.17 0 0 1-.17.07l-.74-.11a.18.18 0 0 0-.13 0l-.96.7a.15.15 0 0 0-.05.18l.15.36c.03.07 0 .14-.06.18l-.19.17a.17.17 0 0 1-.24-.07l-.15-.34a.17.17 0 0 0-.26-.06l-.46.37a.16.16 0 0 0-.06.14l.1.66a.16.16 0 0 1-.15.18H5.3a.17.17 0 0 0-.18.1l-.2.96c0 .04-.03.1-.07.12L3.8 8.4a.14.14 0 0 0-.06.1l-.28 1.04a.14.14 0 0 0 0 .12l.83 1c.03.04.07.06.11.06l1.65.24c.06 0 .11.05.14.1l.58 1.33c.02.04.02.09 0 .12l-.18.45a.16.16 0 0 0 0 .16l.83.83c.04.04.1.06.17.05l1.65-.4a.16.16 0 0 0 .12-.16v-.32c0-.05.04-.1.09-.13l.49-.25a.16.16 0 0 0 .08-.14V11.68l.93-1.21a.16.16 0 0 0 .01-.2.16.16 0 0 0-.18-.05l-.42.1a.17.17 0 0 1-.18-.05L8.94 8.75l.24-.14a.17.17 0 0 1 .21 0l1.03 1.03c.06.06.16.06.23 0l.63-.54a.16.16 0 0 0 0-.24l-.72-.59.08-.23.83.28h.1l.64-.2a.18.18 0 0 1 .13 0l.5.26c.04.02.07.05.08.09l.3.82c.03.08.12.12.2.1l.25-.06a.16.16 0 0 0 .11-.19l-.21-.75V8.3l.26-.93a.17.17 0 0 1 .22-.08l.25.08c.24.12.47.24.7.38A7.01 7.01 0 0 0 8.02 1zm-.54 5.36c.05.01.1.05.12.1l.47.82a.2.2 0 0 0 .14.09l.94.08c.1 0 .17.09.17.18l.04.34a.18.18 0 0 1-.2.16l-1.2-.1c-.05-.01-.1.01-.13.05l-.14.18a.16.16 0 0 1-.18.04l-1.06-.05A.18.18 0 0 1 6.3 8l.2-.42a.18.18 0 0 0-.16-.25h-.45a.17.17 0 1 1-.08-.32l.73-.45a.2.2 0 0 1 .24.02l.37.5c.02.04.02.09 0 .13l-.04.37h.3c.05 0 .1-.04.13-.09a.17.17 0 0 0 0-.16l-.47-.97h.42zm1.68-.08l.4.2a.17.17 0 0 1-.06.33l-.48.06a.18.18 0 0 1-.17-.05.18.18 0 0 1-.04-.17l.08-.26a.19.19 0 0 1 .27-.11z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Enterprise
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('jobs') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Careers" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10.5 3.5a1 1 0 0 0-1-1h-3a1 1 0 0 0-1 1V4H4v-.5A2.5 2.5 0 0 1 6.5 1h3A2.5 2.5 0 0 1 12 3.5V4h2.5c.83 0 1.5.67 1.5 1.5v8c0 .83-.67 1.5-1.5 1.5h-13A1.5 1.5 0 0 1 0 13.5v-8C0 4.67.67 4 1.5 4h9v-.5z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Jobs
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('blog')."#negative-emissions-purchases" }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Company" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <g fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                           fill-rule="nonzero">
                                            <path
                                                d="M14.62.3C10.29 6.46 6.7 9.95 1.74 12.21 1.42 10.91.36 5.66 3 2.94 5.77.12 9.84 1.26 13.74.04a.8.8 0 0 1 .88.26z"></path>
                                            <path
                                                d="M.45 14.16c.68-.26 1.33-.6 1.92-1.02.1-.05.22-.1.32-.18 4.6-3 8.17-6.06 12.8-11.79.19.15.29.37.28.6-.11 3.38-.57 7.9-3.13 10.52-2.33 2.38-6.84 1.83-8.83 1.45-.9.7-1.88 1.27-2.93 1.67a.66.66 0 1 1-.43-1.25z"></path>
                                        </g>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Environment
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('blog') }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 14.2a1 1 0 0 1 0 2H4a1 1 0 0 1 0-2h8zM8.5 0L13 7.2l-1.71 6H4.7L3 7.2 7.5 0v6.29a1.5 1.5 0 1 0 1 0V0z"
                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Blog
                           </span>
                           </span>
                                </a>
                            </li>
                            <li class="
                        SiteNavItem
                        SiteNavItem--hasIcon
                        ">
                                <a class="SiteNavItem__link" href="{{ route('docs').'#privacy-policy' }}"
                                   data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                   data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 14.5h14m-14-4h14m-14-4h14m-14-4h14"
                                              stroke="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                              stroke-width="2" fill="none" fill-rule="evenodd" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="SiteNavItem__labelContainer">
                           <span class="SiteNavItem__label">
                           Privacy & terms
                           </span>
                           </span>
                                </a>
                            </li>
                        </ul>
                    </section>
                </div>
                <footer class="SiteMenuSection__footer">
                    <div class="SiteMobileMenu__footer">
                        <a class="
                     CtaButton
                     variant--Button
                     CtaButton--arrow
                     " href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}" data-js-controller="AnalyticsButton"
                           data-analytics-category="Buttons"
                           data-analytics-action="Clicked" data-analytics-label="Login">
                     <span>
                     {{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Sign in' }}﻿
                     </span>﻿
                            <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10" aria-hidden="true">
                                <g fill-rule="evenodd">
                                    <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                    <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </footer>
            </section>
            <button class="SiteMobileMenu__closeButton" data-js-target="SiteHeader.mobileMenuCloseButton">
                <svg width="40" height="40" viewBox="0 0 40 40">
                    <title>Close mobile navigation</title>
                    <path
                        d="M25.6 14.3a1 1 0 0 1 0 1.4l-4.24 4.25 4.25 4.24a1 1 0 1 1-1.42 1.42l-4.24-4.25-4.24 4.25a1 1 0 0 1-1.42-1.42l4.25-4.24-4.25-4.24a1 1 0 0 1 1.42-1.42l4.24 4.25 4.24-4.25a1 1 0 0 1 1.42 0z"
                        fill="#8898AA" fill-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>




    <div class="SiteHeader__menuContainer theme--White" data-js-target="SiteHeader.menuContainer">
        <div class="SiteHeaderArrow" data-js-target="SiteHeader.arrow" aria-hidden="true"></div>
        <div class="
         SiteMenu
         SiteHeader__menu
         " data-js-target="SiteHeader.menu" hidden="">
            <div style="border-radius:5px;box-shadow:0 0 20px rgba(0,0,0,0.09);" class="
            Card
            Card--shadowXLarge
            SiteMenu__card
            ">
                <div class="SiteMenu__section" data-js-target-list="SiteHeader.menuSections">
                    <section class="SiteMenuSection">
                        <div class="SiteMenuSection__body">
                            <div class="SiteProductNav__layout">
                                <section style="font-size: 14px" class="
                           SiteNavList
                           SiteNavList--iconSizeLarge
                           ">
                                    <h1 class="SiteNavList__title">Info</h1>
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 SiteNavItem--hasBody
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('about') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Product"
                                               tabindex="-1">
                                                <svg class="ProductIcon ProductIcon--Billing SiteNavItem__icon"
                                                     width="40" height="40" viewBox="0 0 40 40"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <title></title>
                                                    <g fill-rule="nonzero" fill="none">
                                                        <circle
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #00D924))"
                                                            cx="20" cy="20" r="20"></circle>
                                                        <path
                                                            d="M29.23 4.17A18.33 18.33 0 0 0 2.3 24.76a.95.95 0 0 0 1.88-.27 13.33 13.33 0 0 1 20-11.7c1.72 1 1.84 2.61 2.5 4.6 1.2 3.64 1 7.67-2.3 9.71a.9.9 0 0 0 .65 1.67 13.33 13.33 0 0 0 4.21-24.6z"
                                                            fill="var(--iconKnockoutColor, #FFF)"></path>
                                                        <circle
                                                            fill="var(--iconDarkColor, var(--iconHoverDarkColor, #008734))"
                                                            cx="20" cy="20" r="8.33"></circle>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                       <span class="SiteNavItem__label">
                                       Read about us
                                       </span>
                                       <p class="SiteNavItem__body">It is interesting</p>
                                    </span>
                                            </a>
                                        </li>
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 SiteNavItem--hasBody
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('contacts') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Product"
                                               tabindex="-1">
                                                <svg class="ProductIcon ProductIcon--Terminal SiteNavItem__icon"
                                                     width="40" height="40" viewBox="0 0 40 40"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <title></title>
                                                    <g fill-rule="nonzero" fill="none">
                                                        <path
                                                            d="M39.86 22.04l.01.04a20 20 0 0 1-39.71.42c-.06-.22-.06-.39 0-.5l-.03.06H.9c25.15-.04 38.14-.05 38.96-.02z"
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #96F))"></path>
                                                        <path
                                                            d="M8 22v10.9c-.02.84.4 1.62 1.1 2.1a19.3 19.3 0 0 0 21.8 0 2.48 2.48 0 0 0 1.1-2.1V22H8z"
                                                            fill="var(--iconKnockoutColor, #FFF)"></path>
                                                        <path
                                                            d="M39.9 22.04c0 .67.1-1.35.1-2.04A20 20 0 1 0 .1 22.06a7479 7479 0 0 1 39.8-.02z"
                                                            fill="var(--iconDarkColor, var(--iconHoverDarkColor, #3D00B5))"></path>
                                                        <path
                                                            d="M32 19H8v-6.73C8 10.47 9.54 9 11.43 9h17.14c1.9 0 3.43 1.47 3.43 3.27V19z"
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #96F))"></path>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                       <span class="SiteNavItem__label">
                                       Contacts
                                       </span>
                                       <p class="SiteNavItem__body">Connect with us</p>
                                    </span>
                                            </a>
                                        </li>
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 SiteNavItem--hasBody
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('features') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Product"
                                               tabindex="-1">
                                                <svg class="ProductIcon ProductIcon--Connect SiteNavItem__icon"
                                                     width="40" height="40" viewBox="0 0 40 40"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <title></title>
                                                    <g fill="none" fill-rule="evenodd">
                                                        <path
                                                            d="M40 20A20 20 0 1 1 23.85.37c5.56 6.05 9.5 9.66 15.83 15.83.23 1.25.33 2.53.32 3.8z"
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #2FE5E5))"
                                                            fill-rule="nonzero"></path>
                                                        <path
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0073E6))"
                                                            d="M13 13h14v14H13z"></path>
                                                        <path
                                                            d="M13.82 9.82c-.3.3-.82.7-.82 1.14V13l12 .03c.92 0 1.99.75 1.99 1.67V27H29c.44 0 .87-.51 1.18-.82l9.52-9.67A20 20 0 0 0 23.63.33l-9.8 9.49z"
                                                            fill="var(--iconDarkColor, var(--iconHoverDarkColor, #003F7F))"
                                                            fill-rule="nonzero"></path>
                                                        <path
                                                            d="M27 27H15c-.92 0-2-1.08-2-2V13h-2c-.45 0-.87.51-1.18.82l-7.5 7.5c-.37.37-.55.88-.49 1.39a18.33 18.33 0 0 0 15.34 15.43 1.6 1.6 0 0 0 1.39-.47l7.59-7.5c.32-.3.84-.73.85-1.17v-2z"
                                                            fill="var(--iconKnockoutColor, #FFF)"
                                                            fill-rule="nonzero"></path>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                       <span class="SiteNavItem__label">
                                       Features
                                       </span>
                                       <p class="SiteNavItem__body">Our advantages</p>
                                    </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                                <section style="font-size: 14px" class="
                           SiteNavList
                           SiteNavList--iconSizeLarge
                           ">
                                    <h1 class="SiteNavList__title">FAQ</h1>
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 SiteNavItem--hasBody
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('faq') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Product"
                                               tabindex="-1">
                                                <svg class="ProductIcon ProductIcon--Payouts SiteNavItem__icon"
                                                     width="40" height="40" viewBox="0 0 40 40"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <title></title>
                                                    <g fill-rule="nonzero" fill="none">
                                                        <circle
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #2FE5E5))"
                                                            cx="20" cy="20" r="20"></circle>
                                                        <path
                                                            d="M8.68 21.18a1.67 1.67 0 0 1 0-2.36l5.07-5.07-5.47-5.47a1.67 1.67 0 0 0-2.45.1 18.33 18.33 0 0 0 0 23.29 1.67 1.67 0 0 0 2.45.1l5.47-5.52-5.07-5.07z"
                                                            fill="var(--iconKnockoutColor, #FFF)"></path>
                                                        <path
                                                            d="M8.68 21.18l5.07 5.07L20 20l-6.25-6.25-5.07 5.07c-.65.66-.65 1.7 0 2.36z"
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0073E6))"></path>
                                                        <path
                                                            d="M13.75 26.25l12.68 12.68c2.91-.97 5.56-2.6 7.74-4.76L20 20l-6.25 6.25zM26.43 1.07L13.75 13.75 20 20 34.17 5.83a19.95 19.95 0 0 0-7.74-4.76z"
                                                            fill="var(--iconDarkColor, var(--iconHoverDarkColor, #003F7F))"></path>
                                                        <path
                                                            d="M32.84 21.18a1.67 1.67 0 0 1 0-2.36L36.67 15c.48-.48.62-1.2.35-1.82-.92-2.3-2.3-4.4-4.05-6.15L20 20l12.97 12.97a18.42 18.42 0 0 0 4.05-6.15c.26-.62.12-1.34-.35-1.82l-3.83-3.82z"
                                                            fill="var(--iconKnockoutColor, #FFF)"></path>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                       <span class="SiteNavItem__label">
                                       Q&A
                                       </span>
                                       <p class="SiteNavItem__body">Questions and answers</p>
                                    </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="SiteMenu__section" data-js-target-list="SiteHeader.menuSections">
                    <section style="font-size: 14px" class="SiteMenuSection">
                        <div class="SiteMenuSection__body">
                            <div class="SiteDevelopersNav__bodyLayout">
                                <header class="SiteDevelopersNav__header">
                                    <section class="
                              SiteNavList
                              SiteNavList--iconSizeNormal
                              ">
                                        <ul class="SiteNavList__list">
                                            <li class="
                                    SiteNavItem
                                    SiteNavItem--hasIcon
                                    SiteNavItem--hasBody
                                    ">
                                                <a class="SiteNavItem__link" href="{{ route('docs') }}"
                                                   data-js-controller="AnalyticsButton"
                                                   data-analytics-category="Navigation" data-analytics-action="Clicked"
                                                   data-analytics-label="Docs" tabindex="-1">
                                                    <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                         viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M4.04 2c1.91 0 3.46.9 3.46 2.55V15c-.45 0-.9-.3-1.17-.53-.86-.71-2.52-.75-4.31-.75H.83a.82.82 0 0 1-.59-.25.86.86 0 0 1-.24-.6V2.85C0 2.38.37 2 .83 2h3.2zm11.13 0c.22 0 .43.1.59.25.15.16.24.38.24.6v10.02c0 .23-.09.44-.24.6a.82.82 0 0 1-.6.25h-1.18c-1.8 0-3.45.04-4.3.75-.28.23-.73.53-1.18.53V4.55C8.5 2.91 10.05 2 11.96 2h3.2z"
                                                            fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                            fill-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="SiteNavItem__labelContainer">
                                          <span class="SiteNavItem__label">
                                          Documentation
                                          </span>
                                          <p class="SiteNavItem__body">Make sure you have our work license</p>
                                       </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </section>
                                </header>
                                <section class="
                           SiteNavList
                           SiteNavList--iconSizeNormal
                           ">
                                    <h1 class="SiteNavList__title">Check out</h1>
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasNoIcon
                                 ">
                                            <a class="SiteNavItem__link"
                                               href="mobile"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Docs"
                                               tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                 <span class="SiteNavItem__label">
                                 Mobile App
                                 </span>
                                 </span>
                                            </a>
                                        </li>
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasNoIcon
                                 ">
                                            <a class="SiteNavItem__link"
                                               href="{{ route('docs')."#privacy-policy" }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Docs"
                                               tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                 <span class="SiteNavItem__label">
                                 Privacy & terms
                                 </span>
                                 </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                                <section class="
                           SiteNavList
                           SiteNavList--iconSizeNormal
                           ">
                                    <h1 class="SiteNavList__title">Guides</h1>
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasNoIcon
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('advertisers') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Docs"
                                               tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                 <span class="SiteNavItem__label">
                                 For advertisers
                                 </span>
                                 </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                            </div>
                        </div>
                        <footer class="SiteMenuSection__footer">
                            <div class="SiteDevelopersNav__footerLayout">
                                <section class="
                           SiteNavList
                           SiteNavList--iconSizeNormal
                           ">
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 ">
                                            <a class="SiteNavItem__link"
                                               href="{{ route('enterprise').'#contact-us' }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Support"
                                               tabindex="-1">
                                                <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                    <g fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                       fill-rule="nonzero">
                                                        <path
                                                            d="M8.9 13.48a5.35 5.35 0 0 1-6.19.5l-2.48.82c-.18.06-.27-.03-.21-.2l.83-2.5A5.37 5.37 0 0 1 5.16 4a6.21 6.21 0 0 0 3.74 9.48z"></path>
                                                        <path
                                                            d="M14.98 10.12a5.37 5.37 0 1 0-1.86 1.86l2.48.83c.18.06.27-.03.21-.2l-.83-2.5z"></path>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                    Support
                                    </span>
                                    </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                            </div>
                        </footer>
                    </section>
                </div>
                <div class="SiteMenu__section" data-js-target-list="SiteHeader.menuSections">
                    <section style="font-size: 14px" class="SiteMenuSection">
                        <div class="SiteMenuSection__body">
                            <div class="SiteCompanyNav__bodyLayout">
                                <section class="
                           SiteNavList
                           SiteNavList--iconSizeNormal
                           ">
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('partners') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Company"
                                               tabindex="-1">
                                                <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12 0a2.5 2.5 0 0 1 2.45 2H15a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2v-4h-2v4H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1h.55A2.5 2.5 0 0 1 12 0zM3.5 4A3.5 3.5 0 0 1 7 7.5V15a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V7.5A3.5 3.5 0 0 1 3.5 4zm0 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"
                                                        fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                        fill-rule="nonzero"></path>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                    Our partners
                                    </span>
                                    </span>
                                            </a>
                                        </li>
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('enterprise') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Company"
                                               tabindex="-1">
                                                <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zm.02 1A7.04 7.04 0 0 0 2 4.37l.9-.32c.08-.03.16 0 .2.07l.17.25a.17.17 0 0 0 .27 0l.7-.82.13-.25a.16.16 0 0 0-.08-.19l-.15-.1a.15.15 0 0 1 0-.24l.79-.5.27.14-.34.5L6 2.47a.17.17 0 0 1 .16 0l.34.24-1.3.54a.14.14 0 0 0-.07.09l-.22.32a.16.16 0 0 0 0 .22c.06.06.16.07.22 0l.49-.17h.07l.56.06c.03.02.08.02.11 0l.96-.71a.15.15 0 0 0 0-.22l-.53-.82a.16.16 0 0 1 0-.19.16.16 0 0 1 .18-.06l1.47-.24h.1l1 .5c.04.02.07.04.1.08l.1.27a.16.16 0 0 1-.12.2l-.7.11.5.33c.07.04.08.14.04.2l-.53.75a.17.17 0 0 1-.17.07l-.74-.11a.18.18 0 0 0-.13 0l-.96.7a.15.15 0 0 0-.05.18l.15.36c.03.07 0 .14-.06.18l-.19.17a.17.17 0 0 1-.24-.07l-.15-.34a.17.17 0 0 0-.26-.06l-.46.37a.16.16 0 0 0-.06.14l.1.66a.16.16 0 0 1-.15.18H5.3a.17.17 0 0 0-.18.1l-.2.96c0 .04-.03.1-.07.12L3.8 8.4a.14.14 0 0 0-.06.1l-.28 1.04a.14.14 0 0 0 0 .12l.83 1c.03.04.07.06.11.06l1.65.24c.06 0 .11.05.14.1l.58 1.33c.02.04.02.09 0 .12l-.18.45a.16.16 0 0 0 0 .16l.83.83c.04.04.1.06.17.05l1.65-.4a.16.16 0 0 0 .12-.16v-.32c0-.05.04-.1.09-.13l.49-.25a.16.16 0 0 0 .08-.14V11.68l.93-1.21a.16.16 0 0 0 .01-.2.16.16 0 0 0-.18-.05l-.42.1a.17.17 0 0 1-.18-.05L8.94 8.75l.24-.14a.17.17 0 0 1 .21 0l1.03 1.03c.06.06.16.06.23 0l.63-.54a.16.16 0 0 0 0-.24l-.72-.59.08-.23.83.28h.1l.64-.2a.18.18 0 0 1 .13 0l.5.26c.04.02.07.05.08.09l.3.82c.03.08.12.12.2.1l.25-.06a.16.16 0 0 0 .11-.19l-.21-.75V8.3l.26-.93a.17.17 0 0 1 .22-.08l.25.08c.24.12.47.24.7.38A7.01 7.01 0 0 0 8.02 1zm-.54 5.36c.05.01.1.05.12.1l.47.82a.2.2 0 0 0 .14.09l.94.08c.1 0 .17.09.17.18l.04.34a.18.18 0 0 1-.2.16l-1.2-.1c-.05-.01-.1.01-.13.05l-.14.18a.16.16 0 0 1-.18.04l-1.06-.05A.18.18 0 0 1 6.3 8l.2-.42a.18.18 0 0 0-.16-.25h-.45a.17.17 0 1 1-.08-.32l.73-.45a.2.2 0 0 1 .24.02l.37.5c.02.04.02.09 0 .13l-.04.37h.3c.05 0 .1-.04.13-.09a.17.17 0 0 0 0-.16l-.47-.97h.42zm1.68-.08l.4.2a.17.17 0 0 1-.06.33l-.48.06a.18.18 0 0 1-.17-.05.18.18 0 0 1-.04-.17l.08-.26a.19.19 0 0 1 .27-.11z"
                                                        fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                        fill-rule="nonzero"></path>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                    Enterprise
                                    </span>
                                    </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                                <section class="
                           SiteNavList
                           SiteNavList--iconSizeNormal
                           ">
                                    <ul class="SiteNavList__list">
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('jobs') }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Careers"
                                               tabindex="-1">
                                                <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10.5 3.5a1 1 0 0 0-1-1h-3a1 1 0 0 0-1 1V4H4v-.5A2.5 2.5 0 0 1 6.5 1h3A2.5 2.5 0 0 1 12 3.5V4h2.5c.83 0 1.5.67 1.5 1.5v8c0 .83-.67 1.5-1.5 1.5h-13A1.5 1.5 0 0 1 0 13.5v-8C0 4.67.67 4 1.5 4h9v-.5z"
                                                        fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                        fill-rule="nonzero"></path>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                    Jobs
                                    </span>
                                    </span>
                                            </a>
                                        </li>
                                        <li class="
                                 SiteNavItem
                                 SiteNavItem--hasIcon
                                 ">
                                            <a class="SiteNavItem__link" href="{{ route('blog')."#negative-emissions-purchases" }}"
                                               data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                               data-analytics-action="Clicked" data-analytics-label="Company"
                                               tabindex="-1">
                                                <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                     viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                    <g fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                       fill-rule="nonzero">
                                                        <path
                                                            d="M14.62.3C10.29 6.46 6.7 9.95 1.74 12.21 1.42 10.91.36 5.66 3 2.94 5.77.12 9.84 1.26 13.74.04a.8.8 0 0 1 .88.26z"></path>
                                                        <path
                                                            d="M.45 14.16c.68-.26 1.33-.6 1.92-1.02.1-.05.22-.1.32-.18 4.6-3 8.17-6.06 12.8-11.79.19.15.29.37.28.6-.11 3.38-.57 7.9-3.13 10.52-2.33 2.38-6.84 1.83-8.83 1.45-.9.7-1.88 1.27-2.93 1.67a.66.66 0 1 1-.43-1.25z"></path>
                                                    </g>
                                                </svg>
                                                <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                    Environment
                                    </span>
                                    </span>
                                            </a>
                                        </li>
                                    </ul>
                                </section>
                            </div>
                        </div>
                        <footer class="SiteMenuSection__footer">
                            <section class="
                        SiteNavList
                        SiteNavList--iconSizeNormal
                        ">
                                <ul class="SiteNavList__list">
                                    <li class="
                              SiteNavItem
                              SiteNavItem--hasIcon
                              ">
                                        <a class="SiteNavItem__link" href="{{ route('blog') }}"
                                           data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                           data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                            <svg class="ProductIcon SiteNavItem__icon" width="16" height="16"
                                                 viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M12 14.2a1 1 0 0 1 0 2H4a1 1 0 0 1 0-2h8zM8.5 0L13 7.2l-1.71 6H4.7L3 7.2 7.5 0v6.29a1.5 1.5 0 1 0 1 0V0z"
                                                    fill="var(--iconLightColor, var(--iconHoverLightColor, #0A2540))"
                                                    fill-rule="nonzero"></path>
                                            </svg>
                                            <span class="SiteNavItem__labelContainer">
                                 <span class="SiteNavItem__label">
                                 From the blog
                                 </span>
                                 </span>
                                        </a>
                                    </li>
                                    <li class="
                              SiteNavItem
                              SiteNavItem--hasNoIcon
                              ">
                                        <a class="SiteNavItem__link"
                                           href="{{ route('blog')."#interactive-globe" }}"
                                           data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                           data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                       To design and develop an interactive globe
                                       <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10"
                                            aria-hidden="true">
                                          <g fill-rule="evenodd">
                                             <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                             <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                          </g>
                                       </svg>
                                    </span>
                                 </span>
                                        </a>
                                    </li>
                                    <li class="
                              SiteNavItem
                              SiteNavItem--hasNoIcon
                              ">
                                        <a class="SiteNavItem__link" href="{{ route('blog')."#opposing-racism" }}"
                                           data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                           data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                       Opposing racism&nbsp;﻿
                                       <svg class="HoverArrow" width="10" height="10" viewBox="0 0 10 10" aria-hidden="true">
                                          <g fill-rule="evenodd">
                                             <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                             <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                          </g>
                                       </svg>
                                    </span>
                                 </span>
                                        </a>
                                    </li>
                                    <li class="
                              SiteNavItem
                              SiteNavItem--hasNoIcon
                              ">
                                        <a class="SiteNavItem__link" href="{{ route('blog') }}"
                                           data-js-controller="AnalyticsButton" data-analytics-category="Navigation"
                                           data-analytics-action="Clicked" data-analytics-label="Blog" tabindex="-1">
                                 <span class="SiteNavItem__labelContainer">
                                    <span class="SiteNavItem__label">
                                       Similarity clustering to catch fraud rings
                                       <svg class="HoverArrow" width="10" height="10"
                                            viewBox="0 0 10 10" aria-hidden="true">
                                          <g fill-rule="evenodd">
                                             <path class="HoverArrow__linePath" d="M0 5h7"></path>
                                             <path class="HoverArrow__tipPath" d="M1 1l4 4-4 4"></path>
                                          </g>
                                       </svg>
                                    </span>
                                 </span>
                                        </a>
                                    </li>
                                </ul>
                            </section>
                        </footer>
                    </section>
                </div>
            </div>
        </div>
    </div>
</header>
