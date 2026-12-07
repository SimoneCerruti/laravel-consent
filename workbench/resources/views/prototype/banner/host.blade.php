{{-- PROTOTYPE, throwaway: fake host page that mounts one banner variant. Not package code. --}}
@php
    $variants = ['A' => 'Modal dialog, two layers', 'B' => 'Bottom bar + preferences drawer', 'C' => 'Corner card, one layer'];
    $keys = array_keys($variants);
    $i = array_search($variant, $keys, true);
    $prev = $keys[($i + count($keys) - 1) % count($keys)];
    $next = $keys[($i + 1) % count($keys)];
    $url = fn (array $q = []) => route('prototype.banner', array_filter(array_merge(['variant' => $variant, 'nojs' => $nojs ? 1 : null], $q), fn ($v) => $v !== null));
    $openUrl = $url(['open' => 1, 'prefs' => 1]);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PROTOTYPE · Banner UX · {{ $variant }}</title>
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

        /* ---- Shared banner primitives (what the package CSS would ship) ---- */
        :where(.consent-btn) {
            flex: 1 1 0; min-width: 8rem; padding: .7rem 1rem; font: inherit; font-weight: 600; text-align: center; text-decoration: none; cursor: pointer;
            color: var(--consent-accent-fg, #fff); background: var(--consent-accent, #1d4ed8);
            border: 2px solid var(--consent-accent, #1d4ed8); border-radius: var(--consent-radius, .5rem);
        }
        :where(.consent-btn:focus-visible, .consent-x:focus-visible, .consent-switch:focus-visible) { outline: 3px solid #f59e0b; outline-offset: 2px; }
        :where(.consent-x) {
            position: absolute; top: .5rem; right: .5rem; width: 2.25rem; height: 2.25rem; font-size: 1.5rem; line-height: 1; cursor: pointer;
            color: var(--consent-fg, #111827); background: transparent; border: 0; border-radius: 999px;
        }
        :where(.consent-x:hover) { background: rgb(0 0 0 / .06); }
        :where(.consent-hint) { font-size: .875rem; opacity: .8; }
        :where(.consent-cats) { list-style: none; margin: 0; padding: 0; }
        :where(.consent-cats li) { padding: .75rem 0; border-top: 1px solid var(--consent-border, #e5e7eb); }
        :where(.consent-cat-row) { display: flex; justify-content: space-between; align-items: center; gap: 1rem; font-weight: 600; }
        :where(.consent-cats p) { margin: .25rem 0 0; font-size: .875rem; opacity: .8; }
        :where(.consent-switch) {
            appearance: none; flex: none; width: 2.75rem; height: 1.5rem; margin: 0; border-radius: 999px; cursor: pointer;
            background: #9ca3af; position: relative; transition: background .15s;
        }
        :where(.consent-switch)::after { content: ""; position: absolute; top: .2rem; left: .2rem; width: 1.1rem; height: 1.1rem; border-radius: 50%; background: #fff; transition: transform .15s; }
        :where(.consent-switch:checked) { background: var(--consent-accent, #1d4ed8); }
        :where(.consent-switch:checked)::after { transform: translateX(1.25rem); }
        :where(.consent-switch:disabled) { opacity: .5; cursor: not-allowed; }
        :where(.consent-actions) { display: flex; flex-wrap: wrap; gap: .5rem; }

        /* ---- Prototype chrome (obviously not the design) ---- */
        .proto-panel { position: fixed; top: 4.5rem; right: .75rem; z-index: 2147483000; width: 19rem; max-height: 70vh; overflow: auto; padding: .75rem; font: 12px/1.45 ui-monospace, monospace; color: #e5e7eb; background: rgb(17 24 39 / .94); border: 2px dashed #f472b6; border-radius: 8px; }
        .proto-panel b { color: #f9a8d4; }
        .proto-panel a, .proto-panel button { color: #93c5fd; background: none; border: 0; padding: 0; font: inherit; text-decoration: underline; cursor: pointer; }
        .proto-panel ol { margin: .25rem 0 0; padding-left: 1.25rem; }
        .proto-switcher { position: fixed; top: .75rem; left: 50%; transform: translateX(-50%); z-index: 2147483001; display: flex; align-items: center; gap: .5rem; padding: .35rem .5rem; font: 13px/1 ui-monospace, monospace; color: #fff; background: #db2777; border-radius: 999px; box-shadow: 0 6px 20px rgb(0 0 0 / .3); }
        .proto-switcher a { color: #fff; text-decoration: none; padding: .35rem .6rem; border-radius: 999px; background: rgb(255 255 255 / .15); }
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
        @foreach (range(1, 4) as $n)
            <p>Paragraph {{ $n }}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus posuere velit aliquet. Cras mattis consectetur purus sit amet fermentum. Donec ullamcorper nulla non metus auctor fringilla.</p>
        @endforeach
        <p><a href="#">A link inside the page</a>, to see whether keyboard focus can reach it while the banner is open.</p>
    </main>

    <footer class="host-footer">
        <span>© Acme Studio</span>
        <a href="#">Privacy policy</a>
        <a href="{{ $openUrl }}" data-consent-open>Cookie settings</a>
    </footer>

    @include('prototype.banner.variant-'.strtolower($variant))

    <aside class="proto-panel" aria-label="Prototype state">
        <b>PROTOTYPE · Banner UX</b><br>
        variant: <b>{{ $variant }}</b> · {{ $variants[$variant] }}<br>
        JS: <b>{{ $nojs ? 'off' : 'on' }}</b> · <a href="{{ $url(['nojs' => $nojs ? null : 1]) }}">turn {{ $nojs ? 'on' : 'off' }}</a><br>
        decision: <b data-proto="decision">{{ $state['decision'] ?? '— none —' }}</b><br>
        granted: <b data-proto="granted">{{ $decided ? '[necessary'.($granted ? ', '.implode(', ', $granted) : '').']' : '—' }}</b><br>
        at: <span data-proto="at">{{ $state['at'] ?? '—' }}</span><br>
        server rendered banner: {{ $show ? 'visible' : 'hidden' }}{{ $prefs ? ' (preferences)' : '' }}<br>
        focus: <b data-proto="focus">—</b><br>
        <form method="post" action="{{ route('prototype.banner.reset') }}" style="display:inline">
            @csrf
            <input type="hidden" name="variant" value="{{ $variant }}">
            <input type="hidden" name="nojs" value="{{ $nojs ? 1 : '' }}">
            <button>reset decision</button>
        </form>
        @unless ($nojs)
            <ol data-proto="log" reversed></ol>
        @endunless
    </aside>

    @unless (app()->environment('production'))
        <div class="proto-switcher" role="navigation" aria-label="Prototype variant switcher">
            <a href="{{ $url(['variant' => $prev]) }}" data-proto-nav="prev" aria-label="Previous variant">←</a>
            <span>{{ $variant }} ({{ $variants[$variant] }})</span>
            <a href="{{ $url(['variant' => $next]) }}" data-proto-nav="next" aria-label="Next variant">→</a>
        </div>
    @endunless

    @unless ($nojs)
        <script>
            // PROTOTYPE helper: a stand-in for the JS core (window.Consent).
            window.Proto = {
                decided: @json($decided),
                log(msg) {
                    const ol = document.querySelector('[data-proto="log"]');
                    const li = document.createElement('li');
                    li.textContent = new Date().toLocaleTimeString() + ' ' + msg;
                    ol.prepend(li);
                },
                render(state) {
                    document.querySelector('[data-proto="decision"]').textContent = state.decision;
                    document.querySelector('[data-proto="granted"]').textContent = '[' + ['necessary', ...state.granted].join(', ') + ']';
                    document.querySelector('[data-proto="at"]').textContent = state.at;
                },
                async submit(form, submitter) {
                    const data = new FormData(form, submitter);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: data,
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const state = await response.json();
                    this.decided = true;
                    this.render(state);
                    this.log('POST ' + data.get('decision') + ' → ' + JSON.stringify(state.granted));
                    document.dispatchEvent(new CustomEvent('consent:updated', { detail: state }));
                    return state;
                },
                // Sync the switches with the current state before reopening.
                sync(root, granted) {
                    root.querySelectorAll('input[name="categories[]"]').forEach((el) => { el.checked = granted.includes(el.value); });
                },
                granted() {
                    const text = document.querySelector('[data-proto="granted"]').textContent;
                    return text === '—' ? [] : text.replace(/[\[\]]/g, '').split(', ').filter((c) => c !== 'necessary');
                },
            };

            document.addEventListener('click', (event) => {
                if (!event.target.closest('[data-consent-open]')) return;
                event.preventDefault();
                Proto.log('consent:open (settings link)');
                document.dispatchEvent(new CustomEvent('consent:open'));
            });

            document.addEventListener('focusin', (event) => {
                const el = event.target;
                const name = el.getAttribute('aria-label') || el.textContent.trim().slice(0, 30) || el.name || el.type;
                document.querySelector('[data-proto="focus"]').textContent = el.tagName.toLowerCase() + ' "' + name + '"' + (el.closest('.proto-panel, .proto-switcher') ? ' (proto chrome)' : '');
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') Proto.log('key Escape');
                const typing = event.target.closest('input, textarea, [contenteditable]');
                if (typing || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
                const link = document.querySelector('[data-proto-nav="' + (event.key === 'ArrowLeft' ? 'prev' : 'next') + '"]');
                if (link) location.href = link.href;
            });
        </script>
    @endunless
</body>
</html>
