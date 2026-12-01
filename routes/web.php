<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', RobotsController::class)->name('robots');

// Every public route exists once per locale: "ar.home" at "/", "en.home" at "/en".
foreach (config('site.locales') as $locale => $options) {
    Route::prefix($options['prefix'])
        ->name("{$locale}.")
        ->middleware(SetLocale::class.":{$locale}")
        ->group(function () {
            Route::get('/', HomeController::class)->name('home');
            Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio');
            Route::get('portfolio/{path}', [PortfolioController::class, 'show'])
                ->where('path', '[a-z0-9\-]+(/[a-z0-9\-]+)*')
                ->name('portfolio.show');
            Route::post('contact', ContactController::class)->middleware('throttle:contact')->name('contact');
        });
}
