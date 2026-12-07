{{-- PROTOTYPE, throwaway. Variant B: non-modal bottom bar + modal preferences drawer. Escape only closes the drawer; it is never a decision. --}}
<style>
    :where(.cB-bar) {
        position: fixed; left: 0; right: 0; bottom: 0; z-index: var(--consent-z-index, 1000);
        display: flex; flex-wrap: wrap; align-items: center; gap: 1rem 2rem; padding: 1.25rem 4rem 1.25rem 2rem; font-family: var(--consent-font, inherit);
        color: var(--consent-fg, #111827); background: var(--consent-bg, #fff);
        border-top: 1px solid var(--consent-border, #e5e7eb); box-shadow: 0 -8px 30px rgb(0 0 0 / .12);
    }
    :where(.cB-bar[hidden]) { display: none; }
    :where(.cB-text) { flex: 1 1 28rem; }
    :where(.cB-text h2) { margin: 0 0 .25rem; font-size: 1.05rem; }
    :where(.cB-text p) { margin: 0; }
    :where(.cB-bar .consent-actions) { flex: 1 1 26rem; }
    :where(.cB-backdrop) { position: fixed; inset: 0; z-index: var(--consent-z-index, 1000); background: rgb(0 0 0 / .45); }
    :where(.cB-drawer) {
        position: fixed; inset: 0 0 0 auto; z-index: calc(var(--consent-z-index, 1000) + 1); margin: 0; width: min(26rem, 100vw); height: 100vh; max-height: none; box-sizing: border-box;
        display: flex; flex-direction: column; padding: 1.75rem; overflow: auto; font-family: var(--consent-font, inherit);
        color: var(--consent-fg, #111827); background: var(--consent-bg, #fff); border: 0; border-left: 1px solid var(--consent-border, #e5e7eb);
    }
    :where(.cB-drawer:not([open])) { display: none; }
    :where(.cB-drawer)::backdrop { background: rgb(0 0 0 / .45); }
    :where(.cB-drawer h2) { margin: 0 2rem .5rem 0; font-size: 1.25rem; }
    :where(.cB-drawer h2:focus) { outline: none; }
    :where(.cB-drawer .consent-actions) { margin-top: auto; padding-top: 1.25rem; flex-direction: column; }
</style>

<section class="cB-bar" role="region" aria-labelledby="cB-title" data-cB-bar @unless ($show && ! $prefs) hidden @endunless>
    <form method="post" action="{{ route('prototype.banner.consent') }}" style="display:contents">
        @csrf
        <input type="hidden" name="variant" value="{{ $variant }}">
        <input type="hidden" name="nojs" value="{{ $nojs ? 1 : '' }}">
        <button class="consent-x" name="decision" value="close" aria-label="Close and reject optional cookies">×</button>
        <div class="cB-text">
            <h2 id="cB-title">Cookies on this site</h2>
            <p>We’d like to use optional cookies for analytics and marketing. They stay off unless you allow them. Closing this bar with × rejects them.</p>
        </div>
        <div class="consent-actions">
            <button class="consent-btn" name="decision" value="reject_all">Reject all</button>
            <a class="consent-btn" href="{{ $url(['open' => 1, 'prefs' => 1]) }}" data-cB-prefs>Preferences</a>
            <button class="consent-btn" name="decision" value="accept_all">Accept all</button>
        </div>
    </form>
</section>

@if ($show && $prefs)
    <div class="cB-backdrop" data-cB-backdrop></div>
@endif
<dialog class="cB-drawer" aria-labelledby="cB-prefs-title" data-cB-drawer @if ($show && $prefs) open @endif>
    <form method="post" action="{{ route('prototype.banner.consent') }}" style="display:contents">
        @csrf
        <input type="hidden" name="variant" value="{{ $variant }}">
        <input type="hidden" name="nojs" value="{{ $nojs ? 1 : '' }}">
        @if ($nojs)
            {{-- Without JS the drawer can only be left by deciding, or by going back to the bar if no choice exists yet. --}}
            <a class="consent-x" href="{{ $decided ? $url() : $url(['open' => 1]) }}" aria-label="Close preferences" style="text-align:center;text-decoration:none">×</a>
        @else
            <button class="consent-x" type="button" data-cB-close aria-label="Close preferences">×</button>
        @endif
        <h2 id="cB-prefs-title" tabindex="-1">Cookie preferences</h2>
        <p class="consent-hint">Necessary cookies are always on. Choose the rest.</p>
        @include('prototype.banner._toggles', ['id' => 'cB'])
        <div class="consent-actions">
            <button class="consent-btn" name="decision" value="custom">Save choices</button>
            <button class="consent-btn" name="decision" value="reject_all">Reject all</button>
            <button class="consent-btn" name="decision" value="accept_all">Accept all</button>
        </div>
    </form>
</dialog>

@unless ($nojs)
    <script>
        (() => {
            const bar = document.querySelector('[data-cB-bar]');
            const drawer = document.querySelector('[data-cB-drawer]');
            const backdrop = document.querySelector('[data-cB-backdrop]');
            const openDrawer = () => {
                if (backdrop) backdrop.hidden = true;
                if (drawer.open) drawer.close();
                drawer.showModal();
                drawer.querySelector('h2').focus();
                Proto.log('drawer showModal()');
            };
            const closeDrawer = () => {
                drawer.close();
                Proto.log('drawer closed, ' + (Proto.decided ? 'no change' : 'back to the bar'));
                if (!Proto.decided) bar.querySelector('[data-cB-prefs]').focus();
            };

            if (drawer.open) openDrawer();

            bar.querySelector('[data-cB-prefs]').addEventListener('click', (event) => { event.preventDefault(); openDrawer(); });
            drawer.querySelector('[data-cB-close]').addEventListener('click', closeDrawer);
            drawer.addEventListener('cancel', (event) => { event.preventDefault(); Proto.log('drawer cancel (Escape) → close drawer only'); closeDrawer(); });

            document.querySelectorAll('.cB-bar form, .cB-drawer form').forEach((form) => form.addEventListener('submit', async (event) => {
                event.preventDefault();
                await Proto.submit(form, event.submitter);
                bar.hidden = true;
                if (drawer.open) drawer.close();
            }));

            document.addEventListener('consent:open', () => {
                Proto.sync(drawer, Proto.granted());
                openDrawer();
            });
        })();
    </script>
@endunless
