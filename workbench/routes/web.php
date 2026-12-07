<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * PROTOTYPE, throwaway: configurable banner playground for "Banner UX and accessibility".
 * Lives only on the prototype/banner-ux branch. The query string stands in for
 * config('consent.banner') / config('consent.preferences'). State is kept in the
 * session under `proto_consent` so the no-JS redirect flow is observable. Wipe me.
 */
Route::prefix('prototype/banner')->group(function (): void {
    $categories = [
        'analytics' => ['label' => 'Analytics', 'description' => 'Help us understand how visitors use the site (page views, traffic sources).'],
        'functional' => ['label' => 'Functional', 'description' => 'Remember your preferences, such as language and embedded media.'],
        'marketing' => ['label' => 'Marketing', 'description' => 'Measure ad campaigns and show you relevant ads on other sites.'],
    ];

    // The keys that would be config; carried through every URL and form.
    $configKeys = ['layout', 'y', 'x', 'block', 'flip', 'prefs', 'side', 'nojs'];

    $config = function (Request $request): array {
        $pick = fn (string $key, array $allowed) => in_array($request->query($key), $allowed, true) ? $request->query($key) : $allowed[0];
        $layout = $pick('layout', ['box', 'cloud', 'bar']);

        return [
            'layout' => $layout,
            'y' => $layout === 'bar' ? $pick('y', ['bottom', 'top']) : $pick('y', ['bottom', 'middle', 'top']),
            'x' => $layout === 'bar' ? null : $pick('x', ['right', 'center', 'left']),
            'block' => $request->boolean('block'),
            'flip' => $request->boolean('flip'),
            'prefs' => $pick('prefs', ['box', 'drawer']),
            'side' => $pick('side', ['right', 'left']),
            'nojs' => $request->boolean('nojs'),
        ];
    };

    Route::get('/', function (Request $request) use ($categories, $config) {
        $state = session('proto_consent');

        return view('prototype.banner.host', [
            'config' => $config($request),
            'categories' => $categories,
            'state' => $state,
            'decided' => $state !== null,
            'granted' => $state['granted'] ?? [],
            'showBanner' => $state === null && ! $request->boolean('prefs_open'),
            'showPrefs' => $request->boolean('prefs_open'),
        ]);
    })->name('prototype.banner');

    Route::post('/consent', function (Request $request) use ($categories, $configKeys) {
        $previous = session('proto_consent');
        $keys = array_keys($categories);

        $state = match ($request->input('decision')) {
            'accept_all' => ['decision' => 'accept_all', 'granted' => $keys],
            'reject_all' => ['decision' => 'reject_all', 'granted' => []],
            'custom' => ['decision' => 'custom', 'granted' => array_values(array_intersect($keys, (array) $request->input('categories', [])))],
            'close' => $previous ?? ['decision' => 'reject_all (closed with X)', 'granted' => []],
            default => abort(422),
        };

        $state['at'] = now()->toTimeString();
        session(['proto_consent' => $state]);

        if ($request->expectsJson()) {
            return response()->json($state);
        }

        return redirect()->route('prototype.banner', array_filter($request->only($configKeys)));
    })->name('prototype.banner.consent');

    Route::post('/reset', function (Request $request) use ($configKeys) {
        session()->forget('proto_consent');

        return redirect()->route('prototype.banner', array_filter($request->only($configKeys)));
    })->name('prototype.banner.reset');
});
