<?php

use Illuminate\Support\Facades\Route;

/*
| Each website is served from the root of its own domain when one is set
| (CAREERSENSE_DOMAIN / BMCONNECT_DOMAIN), otherwise under a path prefix
| ("/careersense", "/bmconnect") for local development.
*/
$websites = [
    'careersense' => config('careersense.domain'),
    'bmconnect' => config('bmconnect.domain'),
];

foreach ($websites as $website => $domain) {
    if ($domain) {
        Route::domain('www.'.$domain)->group(function () use ($domain) {
            Route::get('/{any?}', fn () => redirect()->away('https://'.$domain.request()->getRequestUri(), 301))->where('any', '.*');
        });

        Route::domain($domain)->name($website.'.')->group(base_path('routes/'.$website.'.php'));
    } else {
        Route::prefix($website)->name($website.'.')->group(base_path('routes/'.$website.'.php'));
    }
}

Route::get('/', fn () => redirect()->route('careersense.home'));
