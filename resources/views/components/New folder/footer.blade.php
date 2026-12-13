<style>
    .site-footer {
        background: #262a33;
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
        background-image: url(/public/logos/wedding_india.svg);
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
                    <a href="{{ route('policies.show', 'privacy') }}" data-trackable="footer-link">
                        Privacy Policy
                    </a>
                </li>

                <li class="site-footer__link">
                    <a href="{{ route('policies.show', 'terms') }}" data-trackable="footer-link">
                        Terms and conditions
                    </a>
                </li>

                <li class="site-footer__link">
                    <a href="{{ route('policies.show', 'client_pledge') }}" data-trackable="footer-link">
                        Our Pledge to Clients
                    </a>
                </li>

                <li class="site-footer__link">
                    <a href="{{ route('policies.show', 'cookie_policy') }}" data-trackable="footer-link">
                        Cookies
                    </a>
                </li>

                <li class="site-footer__link">
                    <a href="{{ route('policies.show', 'slavery_statement') }}" data-trackable="footer-link">
                        Slavery statement &amp; policies
                    </a>
                </li>

                <li class="site-footer__link">
                    <a href="{{ route('policies.show', 'reader_charter') }}" data-trackable="footer-link">
                        Reader Charter
                    </a>
                </li>
            </ul>
        </nav>

        <div class="site-footer__legal">
            <div class="rich-text">
                <p data-block-key="27for">
                    © {{ date('Y') }} THE EXHIBITION NETWORK. All rights reserved. Wedding India Expo 2027 (02 – 04 July 2027, Yashobhoomi IICC, Dwarka, New Delhi).
                </p>
            </div>
        </div>
    </div>
</footer>