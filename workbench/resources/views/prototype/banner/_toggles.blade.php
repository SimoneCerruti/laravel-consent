{{-- PROTOTYPE, throwaway: category switches. Optional categories default off. --}}
<ul class="consent-cats">
    <li>
        <label class="consent-cat-row" for="{{ $id }}-necessary">
            Necessary
            <input class="consent-switch" type="checkbox" role="switch" id="{{ $id }}-necessary" checked disabled aria-describedby="{{ $id }}-necessary-desc">
        </label>
        <p id="{{ $id }}-necessary-desc">Always on. Needed for the site to work, for security and to remember this choice.</p>
    </li>
    @foreach ($categories as $key => $category)
        <li>
            <label class="consent-cat-row" for="{{ $id }}-{{ $key }}">
                {{ $category['label'] }}
                <input class="consent-switch" type="checkbox" role="switch" id="{{ $id }}-{{ $key }}" name="categories[]" value="{{ $key }}" @checked(in_array($key, $granted, true)) aria-describedby="{{ $id }}-{{ $key }}-desc">
            </label>
            @if ($collapsed ?? false)
                <details><summary class="consent-hint">What is this?</summary><p id="{{ $id }}-{{ $key }}-desc">{{ $category['description'] }}</p></details>
            @else
                <p id="{{ $id }}-{{ $key }}-desc">{{ $category['description'] }}</p>
            @endif
        </li>
    @endforeach
</ul>
