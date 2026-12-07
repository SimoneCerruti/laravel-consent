{{-- PROTOTYPE, throwaway: first layer. Layout and position from config; block_page = real modal. --}}
@if ($showBanner && $config['block'])
    <div class="consent-backdrop" data-consent-backdrop></div>
@endif
<dialog class="consent-banner consent-banner--{{ $config['layout'] }}" data-consent-banner
    data-y="{{ $config['y'] }}" @if ($config['x']) data-x="{{ $config['x'] }}" @endif
    aria-labelledby="consent-title" aria-describedby="consent-body" @if ($showBanner) open @endif>
    <form method="post" action="{{ route('prototype.banner.consent') }}">
        @csrf
        @include('prototype.banner._config')
        <button class="consent-x" name="decision" value="close" data-consent-x
            aria-label="{{ $decided ? 'Close without changes' : 'Close and reject optional cookies' }}">×</button>
        <div class="consent-banner__text">
            <h2 id="consent-title" tabindex="-1">We value your privacy</h2>
            <p id="consent-body">We use cookies and similar technologies to measure traffic and improve the site. Necessary cookies are always on; everything else stays off until you allow it. You can change your mind at any time from “Cookie settings”.
                <span class="consent-hint" data-consent-xhint @if ($decided) hidden @endif>Closing with × keeps only necessary cookies.</span></p>
        </div>
        <div class="consent-actions">
            @foreach ($acceptReject as $value => $label)
                <button class="consent-btn" name="decision" value="{{ $value }}">{{ $label }}</button>
            @endforeach
            <a class="consent-btn" href="{{ $url(['prefs_open' => 1]) }}" data-consent-open-prefs>Preferences</a>
        </div>
    </form>
</dialog>
