<article class="globalFooterNav">
    <div class="container-lg">

        <ul class="metaNav">

            <li class="select country">
                <a class="rootLink item-country">
                    <svg width="13" height="13">
                        <path
                            d="M1.543,7L6,7,5.979,11.462a0.536,0.536,0,0,0,1.016.24l4.941-9.931a0.537,0.537,0,0,0-.72-0.721L1.3,5.985A0.537,0.537,0,0,0,1.543,7Z"></path>
                    </svg>
                    United States</a>

                <div class="popup countryPicker">

                </div>

            </li>

            <li class="select language">
                <a class="rootLink item-language">
                    <svg width="13" height="13">
                        <path
                            d="M8.079,9.837L6.116,12.3A0.654,0.654,0,0,1,5,11.841V9.852C2.488,9.351,1,7.6,1,5.5,1,3.015,3.087,1,6.5,1S12,3.015,12,5.5A4.5,4.5,0,0,1,8.079,9.837Z"></path>
                    </svg>
                    English (United States)</a>

                <div class="popup languagePicker">
                </div>

            </li>

            <li class="space"></li>


            <li id="list-item" class="copyright">© Walletex Org.</li>

            <style>
                @media (max-width: 590px) {
                    #list-item {
                        display: none;
                    }
                }
            </style>
        </ul>

        <div class="siteNav">
            <div class="column">
                <h4>About</h4>
                <div class="splitColumn">
                    <ul>
                        <li><a href="{{ route('about') }}"><strong>Read about us</strong></a></li>
                        <li><a href="{{ route('contacts') }}"><strong>Contacts</strong></a></li>
                        <li><a href="{{ route('features') }}"><strong>Features</strong></a></li>
                        <li><a href="{{ route('faq') }}"><strong>Q&A</strong></a></li>
                    </ul>
                </div>
            </div>
            <div class="column">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('partners') }}">Our partners</a></li>
                    <li><a href="{{ route('enterprise') }}">Enterprise</a></li>
                    <li><a href="{{ route('jobs') }}">Jobs</a></li>
                    <li><a href="{{ route('blog')."#negative-emissions-purchases" }}">Environment</a></li>
                </ul>
            </div>
            <div class="column">
                <h4>For you</h4>
                <ul>
                    <li><a href="{{ route('docs') }}">Documentation</a></li>
                    <li><a href="#">Mobile App</a></li>
                    <li><a href="{{ route('docs').'#privacy-policy' }}">Privacy & terms</a></li>
                    <li><a href="{{ route('advertisers') }}">For advertisers</a></li>
                    <li><a href="{{ route('enterprise').'#contact-us' }}">Support</a></li>
                </ul>
            </div>
            <div class="column">
                <h4>Use cases</h4>
                <ul>
                    <li><a href="{{ route('earn') }}">Earn</a></li>
                    <li><a href="{{ (\Illuminate\Support\Facades\Auth::check()) ? 'wallet' : 'login' }}">{{ (\Illuminate\Support\Facades\Auth::check()) ? 'Wallet' : 'Sign in' }}</a></li>
                </ul>
            </div>
        </div>
    </div>

</article>
