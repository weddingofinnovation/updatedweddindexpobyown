<main>
    @if ($board == 'privacy_policy')
    <x-privacy-policy />
    @elseif ($board == 'terms_of_use')
    <x-terms />
    @elseif ($board == 'cookie_policy') 
    <x-cookie-policy />
    @elseif ($board == 'slavery_statement') 
    <x-slavery-statement />
    @elseif ($board == 'reader_charter')
    <x-reader-charter />
    @elseif ($board == 'our_pledge_to_clients')
    <x-our-pledge-to-clients />
    @elseif ($board == 'reader_charter')
    <x-reader-charter />
    @endif
</main>