{{-- PROTOTYPE: carry the playground "config" through no-JS POST + redirect. --}}
@foreach (['layout', 'y', 'x', 'prefs', 'side'] as $key)
    @if ($config[$key] !== null)
        <input type="hidden" name="{{ $key }}" value="{{ $config[$key] }}">
    @endif
@endforeach
@foreach (['block', 'flip', 'nojs'] as $key)
    <input type="hidden" name="{{ $key }}" value="{{ $config[$key] ? 1 : '' }}">
@endforeach
