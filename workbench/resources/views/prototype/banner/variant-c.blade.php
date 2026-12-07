{{-- PROTOTYPE, throwaway. Variant C: non-modal corner card, one layer with the switches inline. Escape does nothing. --}}
<style>
    :where(.cC) {
        position: fixed; left: 1rem; bottom: 1rem; z-index: var(--consent-z-index, 1000); width: min(24rem, calc(100vw - 2rem)); max-height: calc(100vh - 2rem); overflow: auto;
        box-sizing: border-box; padding: 1.25rem; font-family: var(--consent-font, inherit); font-size: .9375rem;
        color: var(--consent-fg, #111827); background: var(--consent-bg, #fff);
        border: 1px solid var(--consent-border, #e5e7eb); border-radius: var(--consent-radius, .5rem); box-shadow: 0 12px 40px rgb(0 0 0 / .2);
    }
    :where(.cC[hidden]) { display: none; }
    :where(.cC h2) { margin: 0 2rem .5rem 0; font-size: 1.05rem; }
    :where(.cC h2:focus) { outline: none; }
    :where(.cC p) { margin: 0 0 .75rem; }
    :where(.cC .consent-cats li) { padding: .5rem 0; }
    :where(.cC .consent-actions) { margin-top: .75rem; }
    :where(.cC .consent-btn) { min-width: 0; padding: .6rem .5rem; }
</style>

<section class="cC" role="region" aria-labelledby="cC-title" data-cC @unless ($show) hidden @endunless>
    <form method="post" action="{{ route('prototype.banner.consent') }}">
        @csrf
        <input type="hidden" name="variant" value="{{ $variant }}">
        <input type="hidden" name="nojs" value="{{ $nojs ? 1 : '' }}">
        <button class="consent-x" name="decision" value="close" data-cC-x
            aria-label="{{ $decided ? 'Close without changes' : 'Close and reject optional cookies' }}">×</button>
        <h2 id="cC-title" tabindex="-1">Your cookie choices</h2>
        <p>Optional cookies stay off unless you turn them on. <span data-cC-xhint @if ($decided) hidden @endif>× rejects them.</span></p>
        @include('prototype.banner._toggles', ['id' => 'cC', 'collapsed' => true])
        <div class="consent-actions">
            <button class="consent-btn" name="decision" value="reject_all">Reject all</button>
            <button class="consent-btn" name="decision" value="custom">Save selection</button>
            <button class="consent-btn" name="decision" value="accept_all">Accept all</button>
        </div>
    </form>
</section>

@unless ($nojs)
    <script>
        (() => {
            const card = document.querySelector('[data-cC]');
            const form = card.querySelector('form');

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (event.submitter.value === 'close' && Proto.decided) { card.hidden = true; Proto.log('card closed, no change'); return; }
                await Proto.submit(form, event.submitter);
                card.hidden = true;
                card.querySelector('[data-cC-x]').setAttribute('aria-label', 'Close without changes');
                card.querySelector('[data-cC-xhint]').hidden = true;
            });

            document.addEventListener('consent:open', () => {
                Proto.sync(card, Proto.granted());
                card.hidden = false;
                card.querySelector('h2').focus();
                Proto.log('card shown');
            });
        })();
    </script>
@endunless
