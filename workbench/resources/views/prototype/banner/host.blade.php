{{-- PROTOTYPE, throwaway: fake host page + playground controls for the configurable banner. Not package code. --}}
@php
    $query = array_filter([
        'layout' => $config['layout'], 'y' => $config['y'], 'x' => $config['x'],
        'block' => $config['block'] ? 1 : null, 'flip' => $config['flip'] ? 1 : null,
        'prefs' => $config['prefs'], 'side' => $config['side'], 'nojs' => $config['nojs'] ? 1 : null,
    ], fn ($v) => $v !== null);
    $url = fn (array $q = []) => route('prototype.banner', array_filter(array_merge($query, $q), fn ($v) => $v !== null));
    $locked = ($showBanner && $config['block']) || $showPrefs;
    $acceptReject = $config['flip'] ? ['reject_all' => 'Reject all', 'accept_all' => 'Accept all'] : ['accept_all' => 'Accept all', 'reject_all' => 'Reject all'];
    $nojs = $config['nojs'];
@endphp
<!DOCTYPE html>
<html lang="en" @class(['consent-locked' => $locked])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PROTOTYPE · Banner playground</title>
    <style>
        /* ---- Fake host site (not under evaluation) ---- */
        body { margin: 0; font: 16px/1.6 system-ui, sans-serif; color: #1f2933; background: #f7f7f5; }
        .host-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; background: #fff; border-bottom: 1px solid #e5e5e5; }
        .host-header nav a { margin-left: 1.25rem; color: inherit; }
        .host-main { max-width: 44rem; margin: 0 auto; padding: 4rem 2rem 10rem; }
        .host-main h1 { font-size: 2.25rem; line-height: 1.2; }
        .host-newsletter { display: flex; gap: .5rem; margin: 2rem 0; }
        .host-newsletter input { flex: 1; padding: .6rem; border: 1px solid #ccc; border-radius: 6px; }
        .host-newsletter button { padding: .6rem 1rem; border: 0; border-radius: 6px; background: #1f2933; color: #fff; }
        .host-footer { padding: 2rem; background: #1f2933; color: #cbd2d9; display: flex; gap: 1.5rem; }
        .host-footer a { color: #fff; }

        /* ---- What the package CSS would ship: zero specificity, tokens with fallbacks ---- */
        :where(html.consent-locked) { overflow: hidden; }
        :where(.consent-backdrop) { position: fixed; inset: 0; z-index: calc(var(--consent-z-index, 1000) - 1); background: var(--consent-overlay, rgb(0 0 0 / .45)); }
        :where(.consent-banner, .consent-prefs)::backdrop { background: var(--consent-overlay, rgb(0 0 0 / .45)); }
        :where(.consent-banner, .consent-prefs) {
            position: fixed; inset: auto; z-index: var(--consent-z-index, 1000); margin: 0; padding: 1.5rem; box-sizing: border-box; overflow: auto;
            font-family: var(--consent-font, inherit); color: var(--consent-fg, #111827); background: var(--consent-bg, #fff);
            border: 1px solid var(--consent-border, #e5e7eb); border-radius: var(--consent-radius, .5rem); box-shadow: 0 16px 48px rgb(0 0 0 / .22);
        }
        :where(.consent-banner h2, .consent-prefs h2) { margin: 0 2rem .5rem 0; font-size: 1.15rem; }
        :where(.consent-banner h2:focus, .consent-prefs h2:focus) { outline: none; }
        :where(.consent-banner p) { margin: 0; }
        :where(.consent-btn) {
            flex: 1 1 8rem; padding: .7rem 1rem; font: inherit; font-weight: 600; text-align: center; text-decoration: none; cursor: pointer;
            color: var(--consent-accent-fg, #fff); background: var(--consent-accent, #1d4ed8);
            border: 2px solid var(--consent-accent, #1d4ed8); border-radius: var(--consent-radius, .5rem);
        }
        :where(.consent-btn:focus-visible, .consent-x:focus-visible, .consent-switch:focus-visible) { outline: 3px solid #f59e0b; outline-offset: 2px; }
        :where(.consent-actions) { display: flex; flex-wrap: wrap; gap: .5rem; }
        :where(.consent-x) {
            position: absolute; top: .5rem; right: .5rem; width: 2.25rem; height: 2.25rem; font-size: 1.5rem; line-height: 2.25rem; text-align: center; text-decoration: none; cursor: pointer;
            color: var(--consent-fg, #111827); background: transparent; border: 0; border-radius: 999px;
        }
        :where(.consent-x:hover) { background: rgb(0 0 0 / .06); }
        :where(.consent-hint) { font-size: .875rem; opacity: .8; }

        /* Banner position: data-y / data-x, translate for centring. */
        :where(.consent-banner) { translate: var(--consent-tx, 0) var(--consent-ty, 0); max-width: calc(100vw - 2rem); max-height: calc(100vh - 2rem); }
        :where(.consent-banner[data-y="top"]) { top: 1rem; }
        :where(.consent-banner[data-y="bottom"]) { bottom: 1rem; }
        :where(.consent-banner[data-y="middle"]) { top: 50%; --consent-ty: -50%; }
        :where(.consent-banner[data-x="left"]) { left: 1rem; }
        :where(.consent-banner[data-x="right"]) { right: 1rem; }
        :where(.consent-banner[data-x="center"]) { left: 50%; --consent-tx: -50%; }
        /* box: narrow card, text above buttons */
        :where(.consent-banner--box) { width: 24rem; }
        :where(.consent-banner--box .consent-actions) { margin-top: 1rem; }
        /* cloud: wide and low, text beside buttons */
        :where(.consent-banner--cloud) { width: 54rem; }
        :where(.consent-banner--cloud form) { display: flex; flex-wrap: wrap; gap: 1rem 2rem; align-items: center; }
        :where(.consent-banner--cloud .consent-banner__text) { flex: 1 1 24rem; }
        :where(.consent-banner--cloud .consent-actions) { flex: 0 1 14rem; flex-direction: column; }
        :where(.consent-banner--cloud .consent-btn) { flex: none; }
        /* bar: full width, edge to edge */
        :where(.consent-banner--bar) { left: 0; right: 0; width: 100%; max-width: none; border-radius: 0; border-width: 1px 0; padding: 1.25rem 4rem 1.25rem 2rem; }
        :where(.consent-banner--bar[data-y="top"]) { top: 0; }
        :where(.consent-banner--bar[data-y="bottom"]) { bottom: 0; }
        :where(.consent-banner--bar form) { display: flex; flex-wrap: wrap; gap: 1rem 2rem; align-items: center; }
        :where(.consent-banner--bar .consent-banner__text) { flex: 1 1 28rem; }
        :where(.consent-banner--bar .consent-actions) { flex: 1 1 26rem; }

        /* Preferences: centred box or side drawer, always modal. */
        :where(.consent-prefs form) { display: flex; flex-direction: column; min-height: 100%; }
        :where(.consent-prefs .consent-actions) { margin-top: auto; padding-top: 1rem; }
        :where(.consent-prefs--box) { inset: 0; margin: auto; width: min(38rem, calc(100vw - 2rem)); max-height: min(40rem, calc(100vh - 2rem)); }
        :where(.consent-prefs--drawer) { top: 0; bottom: 0; width: min(28rem, 100vw); height: 100vh; max-height: none; border-radius: 0; }
        :where(.consent-prefs--drawer[data-side="right"]) { right: 0; left: auto; border-width: 0 0 0 1px; }
        :where(.consent-prefs--drawer[data-side="left"]) { left: 0; right: auto; border-width: 0 1px 0 0; }

        :where(.consent-cats) { list-style: none; margin: 0; padding: 0; }
        :where(.consent-cats li) { padding: .75rem 0; border-top: 1px solid var(--consent-border, #e5e7eb); }
        :where(.consent-cat-row) { display: flex; justify-content: space-between; align-items: center; gap: 1rem; font-weight: 600; }
        :where(.consent-cats p) { margin: .25rem 0 0; font-size: .875rem; opacity: .8; }
        :where(.consent-switch) { appearance: none; flex: none; position: relative; width: 2.75rem; height: 1.5rem; margin: 0; border-radius: 999px; cursor: pointer; background: #9ca3af; transition: background .15s; }
        :where(.consent-switch)::after { content: ""; position: absolute; top: .2rem; left: .2rem; width: 1.1rem; height: 1.1rem; border-radius: 50%; background: #fff; transition: transform .15s; }
        :where(.consent-switch:checked) { background: var(--consent-accent, #1d4ed8); }
        :where(.consent-switch:checked)::after { transform: translateX(1.25rem); }
        :where(.consent-switch:disabled) { opacity: .5; cursor: not-allowed; }

        /* ---- Prototype chrome (obviously not the design) ---- */
        .proto-panel { position: fixed; top: .75rem; left: .75rem; z-index: 2147483000; width: 19rem; max-height: calc(100vh - 1.5rem); overflow: auto; padding: .6rem .75rem; font: 12px/1.5 ui-monospace, monospace; color: #e5e7eb; background: rgb(17 24 39 / .95); border: 2px dashed #f472b6; border-radius: 8px; }
        .proto-panel summary { cursor: pointer; color: #f9a8d4; font-weight: bold; }
        .proto-panel b { color: #f9a8d4; }
        .proto-panel label { display: flex; justify-content: space-between; gap: .5rem; margin: .2rem 0; }
        .proto-panel select { font: inherit; }
        .proto-panel a, .proto-panel button.link { color: #93c5fd; background: none; border: 0; padding: 0; font: inherit; text-decoration: underline; cursor: pointer; }
        .proto-panel ol { margin: .25rem 0 0; padding-left: 1.25rem; }
        .proto-panel hr { border: 0; border-top: 1px dashed #4b5563; }
    </style>
</head>
<body>
    <header class="host-header">
        <strong>Acme Studio</strong>
        <nav><a href="#">Work</a><a href="#">About</a><a href="#">Contact</a></nav>
    </header>

    <main class="host-main">
        <h1>We build calm software for busy teams</h1>
        <p>Acme Studio is a small, independent studio. We design and build web applications, from the first sketch to the last deploy, and we stay around after launch.</p>
        <form class="host-newsletter" onsubmit="return false">
            <input type="email" placeholder="you@example.com" aria-label="Email for the newsletter">
            <button>Subscribe</button>
        </form>
        @foreach (range(1, 5) as $n)
            <p>Paragraph {{ $n }}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus posuere velit aliquet. Cras mattis consectetur purus sit amet fermentum. Donec ullamcorper nulla non metus auctor fringilla.</p>
        @endforeach
        <p><a href="#">A link inside the page</a>, to see whether keyboard focus can reach it while the banner is open.</p>
    </main>

    <footer class="host-footer">
        <span>© Acme Studio</span>
        <a href="#">Privacy policy</a>
        <a href="{{ $url(['prefs_open' => 1]) }}" data-consent-open>Cookie settings</a>
    </footer>

    @include('prototype.banner.banner')
    @include('prototype.banner.preferences')

    <aside class="proto-panel" aria-label="Prototype controls">
        <details open>
            <summary>PROTOTYPE · banner playground</summary>
            <form method="get" action="{{ route('prototype.banner') }}" onchange="this.submit()">
                <label>banner.layout
                    <select name="layout">@foreach (['box', 'cloud', 'bar'] as $o)<option @selected($config['layout'] === $o)>{{ $o }}</option>@endforeach</select></label>
                <label>banner.position (y)
                    <select name="y">@foreach ($config['layout'] === 'bar' ? ['bottom', 'top'] : ['bottom', 'middle', 'top'] as $o)<option @selected($config['y'] === $o)>{{ $o }}</option>@endforeach</select></label>
                @if ($config['layout'] !== 'bar')
                    <label>banner.position (x)
                        <select name="x">@foreach (['right', 'center', 'left'] as $o)<option @selected($config['x'] === $o)>{{ $o }}</option>@endforeach</select></label>
                @endif
                <label>banner.block_page <input type="checkbox" name="block" value="1" @checked($config['block'])></label>
                <label>flip_buttons <input type="checkbox" name="flip" value="1" @checked($config['flip'])></label>
                <label>preferences.layout
                    <select name="prefs">@foreach (['box', 'drawer'] as $o)<option @selected($config['prefs'] === $o)>{{ $o }}</option>@endforeach</select></label>
                @if ($config['prefs'] === 'drawer')
                    <label>preferences.position
                        <select name="side">@foreach (['right', 'left'] as $o)<option @selected($config['side'] === $o)>{{ $o }}</option>@endforeach</select></label>
                @endif
                <label>no JS <input type="checkbox" name="nojs" value="1" @checked($nojs)></label>
            </form>
            <hr>
            decision: <b data-proto="decision">{{ $state['decision'] ?? '— none —' }}</b><br>
            granted: <b data-proto="granted">{{ $decided ? '[necessary'.($granted ? ', '.implode(', ', $granted) : '').']' : '—' }}</b><br>
            at: <span data-proto="at">{{ $state['at'] ?? '—' }}</span><br>
            server rendered: banner {{ $showBanner ? 'open' : 'closed' }}, preferences {{ $showPrefs ? 'open' : 'closed' }}<br>
            page locked: <b data-proto="locked">{{ $locked ? 'yes' : 'no' }}</b><br>
            focus: <b data-proto="focus">—</b><br>
            <form method="post" action="{{ route('prototype.banner.reset') }}" style="display:inline">
                @csrf
                @include('prototype.banner._config')
                <button class="link">reset decision</button>
            </form>
            @unless ($nojs)
                <ol data-proto="log" reversed></ol>
            @endunless
        </details>
    </aside>

    @unless ($nojs)
        <script>
            // PROTOTYPE: a stand-in for the JS core (window.Consent) plus the default banner's behaviour.
            (() => {
                const config = @json($config);
                const banner = document.querySelector('[data-consent-banner]');
                const prefs = document.querySelector('[data-consent-prefs]');
                const $ = (sel) => document.querySelector(sel);
                let decided = @json($decided);

                const log = (msg) => {
                    const li = document.createElement('li');
                    li.textContent = new Date().toLocaleTimeString() + ' ' + msg;
                    $('[data-proto="log"]').prepend(li);
                };
                const lock = () => {
                    const on = (banner.open && config.block) || prefs.open;
                    document.documentElement.classList.toggle('consent-locked', on);
                    $('[data-proto="locked"]').textContent = on ? 'yes' : 'no';
                };
                const render = (state) => {
                    $('[data-proto="decision"]').textContent = state.decision;
                    $('[data-proto="granted"]').textContent = '[' + ['necessary', ...state.granted].join(', ') + ']';
                    $('[data-proto="at"]').textContent = state.at;
                    prefs.querySelectorAll('input[name="categories[]"]').forEach((el) => { el.checked = state.granted.includes(el.value); });
                };
                const dropServerBackdrops = () => document.querySelectorAll('[data-consent-backdrop]').forEach((el) => el.remove());

                const openBanner = () => {
                    dropServerBackdrops();
                    if (banner.open) banner.close();
                    if (config.block) {
                        banner.showModal();
                        banner.querySelector('h2').focus();
                        log('banner showModal() (blocking: focus trapped, page inert)');
                    } else {
                        banner.show();
                        log('banner show() (non-modal: focus stays where it is)');
                    }
                    lock();
                };
                const closeBanner = () => { banner.close(); lock(); log('banner closed'); };
                const openPrefs = () => {
                    dropServerBackdrops();
                    if (prefs.open) prefs.close();
                    prefs.showModal();
                    prefs.querySelector('h2').focus();
                    lock();
                    log('preferences showModal()');
                };
                const closePrefs = () => {
                    prefs.close();
                    lock();
                    log('preferences closed' + (banner.open ? ', back to the banner' : ''));
                    if (banner.open) banner.querySelector('[data-consent-open-prefs]').focus();
                };
                const decide = async (form, submitter) => {
                    if (submitter.value === 'close' && decided) { closeBanner(); return; }
                    const data = new FormData(form, submitter);
                    const response = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    const state = await response.json();
                    log('POST ' + data.get('decision') + ' → ' + JSON.stringify(state.granted));
                    decided = true;
                    render(state);
                    if (prefs.open) prefs.close();
                    if (banner.open) banner.close();
                    lock();
                    banner.querySelector('[data-consent-x]').setAttribute('aria-label', 'Close without changes');
                    banner.querySelector('[data-consent-xhint]').hidden = true;
                    document.dispatchEvent(new CustomEvent('consent:updated', { detail: state }));
                };

                // Upgrade the server-rendered <dialog open> (non-modal, CSS backdrop) to the configured behaviour.
                if (banner.open) openBanner();
                if (prefs.open) openPrefs();

                [banner, prefs].forEach((dialog) => dialog.querySelector('form').addEventListener('submit', (event) => {
                    event.preventDefault();
                    decide(event.target, event.submitter);
                }));
                banner.querySelector('[data-consent-open-prefs]').addEventListener('click', (event) => { event.preventDefault(); openPrefs(); });
                prefs.querySelector('[data-consent-prefs-close]').addEventListener('click', closePrefs);

                // Escape: only modal dialogs receive `cancel`. Blocking banner: same as ×. Preferences: close the panel, not a decision.
                banner.addEventListener('cancel', (event) => { event.preventDefault(); log('banner Escape → same as ×'); banner.querySelector('[data-consent-x]').click(); });
                prefs.addEventListener('cancel', (event) => { event.preventDefault(); log('preferences Escape → close panel only'); closePrefs(); });

                document.addEventListener('click', (event) => {
                    if (!event.target.closest('[data-consent-open]')) return;
                    event.preventDefault();
                    log('consent:open (settings link)');
                    document.dispatchEvent(new CustomEvent('consent:open'));
                });
                document.addEventListener('consent:open', openPrefs);

                document.addEventListener('keydown', (event) => { if (event.key === 'Escape') log('key Escape'); });
                document.addEventListener('focusin', (event) => {
                    const el = event.target;
                    const name = el.getAttribute('aria-label') || el.textContent.trim().slice(0, 28) || el.name || el.type;
                    $('[data-proto="focus"]').textContent = el.tagName.toLowerCase() + ' "' + name + '"' + (el.closest('.proto-panel') ? ' (proto)' : '');
                });
            })();
        </script>
    @endunless
</body>
</html>
