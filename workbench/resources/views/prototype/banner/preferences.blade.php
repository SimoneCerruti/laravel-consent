{{-- PROTOTYPE, throwaway: second layer. Centred box or side drawer, always modal with JS. --}}
@if ($showPrefs)
    <div class="consent-backdrop" data-consent-backdrop></div>
@endif
<dialog class="consent-prefs consent-prefs--{{ $config['prefs'] }}" data-consent-prefs data-side="{{ $config['side'] }}"
    aria-labelledby="consent-prefs-title" @if ($showPrefs) open @endif>
    <form method="post" action="{{ route('prototype.banner.consent') }}">
        @csrf
        @include('prototype.banner._config')
        @if ($nojs)
            {{-- Without JS, closing is a link back: the banner comes back if no choice exists yet. --}}
            <a class="consent-x" href="{{ $url() }}" aria-label="Close preferences">×</a>
        @else
            <button class="consent-x" type="button" data-consent-prefs-close aria-label="Close preferences">×</button>
        @endif
        <h2 id="consent-prefs-title" tabindex="-1">Cookie preferences</h2>
        <p class="consent-hint">Necessary cookies are always on. Choose which optional categories you allow.</p>
        @include('prototype.banner._toggles', ['id' => 'consent-prefs'])
        <div class="consent-actions">
            @foreach ($acceptReject as $value => $label)
                <button class="consent-btn" name="decision" value="{{ $value }}">{{ $label }}</button>
            @endforeach
            <button class="consent-btn" name="decision" value="custom">Save preferences</button>
        </div>
    </form>
</dialog>
