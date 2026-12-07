{{-- PROTOTYPE, throwaway. Variant A: modal dialog, two layers. Escape = × = reject (or "close without changes" once decided). --}}
<style>
    :where(.cA-backdrop) { position: fixed; inset: 0; z-index: calc(var(--consent-z-index, 1000) - 1); background: rgb(0 0 0 / .45); }
    :where(.cA) {
        position: fixed; inset: 0; z-index: var(--consent-z-index, 1000); margin: auto; width: min(34rem, calc(100vw - 2rem)); max-height: calc(100vh - 2rem); overflow: auto;
        padding: 1.75rem; box-sizing: border-box; font-family: var(--consent-font, inherit);
        color: var(--consent-fg, #111827); background: var(--consent-bg, #fff);
        border: 1px solid var(--consent-border, #e5e7eb); border-radius: var(--consent-radius, .5rem); box-shadow: 0 20px 50px rgb(0 0 0 / .25);
    }
    :where(.cA)::backdrop { background: rgb(0 0 0 / .45); }
    :where(.cA h2) { margin: 0 2rem .5rem 0; font-size: 1.25rem; }
    :where(.cA h2:focus) { outline: none; }
    :where(.cA .consent-actions) { margin-top: 1.25rem; }
</style>

<div class="cA-backdrop" data-cA-backdrop @unless ($show) hidden @endunless></div>
<dialog class="cA" id="consent" aria-labelledby="cA-title" @if ($show) open @endif>
    <form method="post" action="{{ route('prototype.banner.consent') }}">
        @csrf
        <input type="hidden" name="variant" value="{{ $variant }}">
        <input type="hidden" name="nojs" value="{{ $nojs ? 1 : '' }}">

        <button class="consent-x" name="decision" value="close" data-cA-x
            aria-label="{{ $decided ? 'Close without changes' : 'Close and reject optional cookies' }}">×</button>

        <div data-cA-layer="1" @if ($prefs) hidden @endif>
            <h2 id="cA-title" tabindex="-1">We value your privacy</h2>
            <p>We use cookies and similar technologies to measure traffic and improve the site. Necessary cookies are always on; everything else is off until you say yes. You can change your mind at any time from “Cookie settings” in the footer.</p>
            <p class="consent-hint" data-cA-xhint @if ($decided) hidden @endif>Closing this window with × keeps only necessary cookies.</p>
            <div class="consent-actions">
                <button class="consent-btn" name="decision" value="reject_all">Reject all</button>
                <a class="consent-btn" href="{{ $url(['open' => 1, 'prefs' => 1]) }}" data-cA-to="2">Customize</a>
                <button class="consent-btn" name="decision" value="accept_all">Accept all</button>
            </div>
        </div>

        <div data-cA-layer="2" @unless ($prefs) hidden @endunless>
            <h2 tabindex="-1">Cookie preferences</h2>
            <p class="consent-hint">Choose which optional categories you allow.</p>
            @include('prototype.banner._toggles', ['id' => 'cA'])
            <div class="consent-actions">
                <button class="consent-btn" name="decision" value="reject_all">Reject all</button>
                <button class="consent-btn" name="decision" value="custom">Save choices</button>
                <button class="consent-btn" name="decision" value="accept_all">Accept all</button>
            </div>
        </div>
    </form>
</dialog>

@unless ($nojs)
    <script>
        (() => {
            const dialog = document.getElementById('consent');
            const form = dialog.querySelector('form');
            const backdrop = document.querySelector('[data-cA-backdrop]');
            const layer = (n) => {
                dialog.querySelectorAll('[data-cA-layer]').forEach((el) => { el.hidden = el.getAttribute('data-ca-layer') !== String(n); });
                dialog.querySelector('[data-cA-layer="' + n + '"] h2').focus();
            };
            const open = (n) => {
                backdrop.hidden = true;
                if (dialog.open) dialog.close();
                dialog.showModal();
                layer(n);
                Proto.log('dialog showModal(), layer ' + n);
            };
            const close = () => { dialog.close(); Proto.log('dialog closed'); };

            // Upgrade the server-rendered non-modal <dialog open> to a real modal.
            if (dialog.open) open(@json($prefs ? 2 : 1));

            dialog.querySelector('[data-cA-to="2"]').addEventListener('click', (event) => { event.preventDefault(); layer(2); });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const wasDecided = Proto.decided;
                if (event.submitter.value === 'close' && wasDecided) { close(); return; }
                await Proto.submit(form, event.submitter);
                close();
                dialog.querySelector('[data-cA-x]').setAttribute('aria-label', 'Close without changes');
                dialog.querySelector('[data-cA-xhint]').hidden = true;
            });

            dialog.addEventListener('cancel', (event) => {
                event.preventDefault();
                Proto.log('dialog cancel (Escape) → same as ×');
                dialog.querySelector('[data-cA-x]').click();
            });

            document.addEventListener('consent:open', () => {
                Proto.sync(dialog, Proto.granted());
                open(Proto.decided ? 2 : 1);
            });
        })();
    </script>
@endunless
