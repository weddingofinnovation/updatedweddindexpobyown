<style>
    .site-footer {
        background: rgb(0 0 0 / var(--tw-bg-opacity, 1));;
        color: #fff;
        padding: 32px 0;
    }
    
    @media (min-width: 1023px) {
        .site-footer {
            padding: 100px 0 190px 0;
        }
    }

    @media (min-width: 1023px) {
        .site-footer__legal {
            width: 50%;
        }
    }
    .site-footer__legal {
        margin-top: 40px;
    }

    .rich-text p:not(:empty) {
        clear: both;
    }

    .site-footer__legal p {
        color: #fff;
        font-size: .875rem;
    }

    @media (min-width: 1023px) {
        p {
            font-size: 1.75rem;
        }
    }

    p {
        font-size: 1.375rem;
        font-weight: 200;
        line-height: 1.2em;
        margin: 32px 0;
    }

    .site-footer__legal a {
    color: #fff;
    }

    a {
        background-color: transparent;
    }

    a {
        color: #99103d;
        font-weight: 600;
    }

    a {
        text-decoration: none;
    }


    /* article, aside, details, figcaption, figure, footer, header, hgroup, menu, nav, section, img {
    display: block;
    } */

    @media (min-width: 1023px) {
    .site-footer__nikkei-logo {
        float: right;
        margin: -20px 0 0 0;
        width: 163px;
        }
    }
    .site-footer__nikkei-logo {
        background-image: url(/static/public/logos/nikkei-logo.svg);
        background-repeat: no-repeat;
        height: 19px;
        margin: 80px 0 75px;
    }

    .site-footer__link-list {
        border-bottom: solid 1px #fff;
        padding: 32px 0;
    }

    @media (min-width: 1023px) {
    .site-footer__link-list {
        padding: 0;
        }
    }

    
    ol, ul {
        list-style: none;
    }

    .site-footer__link {
        display: inline-block;
        margin: calc(32px / 2) 0;
        width: 49%;
    }

    @media (min-width: 1023px) {
    .site-footer__link {
        display: inline-block;
        margin: calc(32px / 2) calc(32px * 2) calc(32px / 2) 0;
        width: auto;
        }
    }
    

    .site-footer__link a {
    color: #fff;
    font-size: .875rem;
    }
    a {
        background-color: transparent;
    }
    a {
        color: #99103d;
        font-weight: 600;
    }
    a {
        text-decoration: none;
    }
   
</style>


<footer class="site-footer">
    <div class="container">
        <nav>
            <ul class="site-footer__link-list">
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'privacy_policy'])}}" data-o-event="category:cta|action:click|href:https://help.ft.com/help/legal-privacy/privacy/" data-trackable="footer-link" data-gadl="Footer|Button - Link|https://help.ft.com/help/legal-privacy/privacy/">
                            Privacy Policy
                        </a>
                    </li>
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'terms_of_use'])}}" data-o-event="category:cta|action:click|href:/terms-and-conditions/" data-trackable="footer-link" data-gadl="Footer|Button - Link|/terms-and-conditions/">
                            Terms and conditions
                        </a>
                    </li>
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'cookie_policy'])}}" data-o-event="category:cta|action:click|href:/cookie-policy/" data-trackable="footer-link" data-gadl="Footer|Button - Link|/cookie-policy/">
                            Cookie Policy
                        </a>
                    </li>
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'cookie_policy'])}}" data-o-event="category:cta|action:click|href:https://help.ft.com/legal-privacy/cookies/" data-trackable="footer-link" data-gadl="Footer|Button - Link|https://help.ft.com/legal-privacy/cookies/">
                            Cookies
                        </a>
                    </li>
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'slavery_statement'])}}" data-o-event="category:cta|action:click|href:https://help.ft.com/help/legal/slavery-statement/" data-trackable="footer-link" data-gadl="Footer|Button - Link|https://help.ft.com/help/legal/slavery-statement/">
                            Slavery statement &amp; policies
                        </a>
                    </li>
                
                    <li class="site-footer__link">
                        <a href="{{route('policies.service', ['board' => 'reader_charter'])}}" data-o-event="category:cta|action:click|href:https://aboutus.ft.com/company/our-standards" data-trackable="footer-link" data-gadl="Footer|Button - Link|https://aboutus.ft.com/company/our-standards">
                            Reader Charter
                        </a>
                    </li>
                
            </ul>
        </nav>

        <div class="site-footer__legal">
            <div class="rich-text">
                <p data-block-key="27for">
                
            © 2026 The Exhibition Network Media Pvt. Ltd. All Rights Reserved. Wedding India Expo™ is a trademark property of <a href="#" rel="nofollow noopener" target="_blank">The Exhibition Network</a>. Unauthorized reproduction or use of any content, images, branding, or event material is strictly prohibited
            </p>
            </div>
        </div>

        <div class="site-footer__nikkei-logo"></div>
    </div>
</footer>