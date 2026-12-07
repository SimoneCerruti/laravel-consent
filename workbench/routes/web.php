<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * PROTOTYPE, throwaway: banner UX variants for "Banner UX and accessibility".
 * Lives only on the prototype/banner-ux branch. State is kept in the session
 * under `proto_consent` so the no-JS redirect flow is observable. Wipe me.
 */
Route::prefix('prototype/banner')->group(function (): void {
    $categories = [
        'analytics' => ['label' => 'Analytics', 'description' => 'Help us understand how visitors use the site (page views, traffic sources).'],
        'functional' => ['label' => 'Functional', 'description' => 'Remember your preferences, such as language and embedded media.'],
        'marketing' => ['label' => 'Marketing', 'description' => 'Measure ad campaigns and show you relevant ads on other sites.'],
    ];

    Route::get('/', function (Request $request) use ($categories) {
        $variant = in_array($request->query('variant'), ['A', 'B', 'C'], true) ? $request->query('variant') : 'A';
        $state = session('proto_consent');

        return view('prototype.banner.host', [
            'variant' => $variant,
            'nojs' => $request->boolean('nojs'),
            'categories' => $categories,
            'state' => $state,
            'decided' => $state !== null,
            'granted' => $state['granted'] ?? [],
            'show' => $state === null || $request->boolean('open'),
            'prefs' => $request->boolean('prefs'),
        ]);
    })->name('prototype.banner');

    Route::post('/consent', function (Request $request) use ($categories) {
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

        return redirect()->route('prototype.banner', array_filter($request->only('variant', 'nojs')));
    })->name('prototype.banner.consent');

    Route::post('/reset', function (Request $request) {
        session()->forget('proto_consent');

        return redirect()->route('prototype.banner', array_filter($request->only('variant', 'nojs')));
    })->name('prototype.banner.reset');
});
