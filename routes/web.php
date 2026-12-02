<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services.index')->name('services.index');
Route::get('/projects', fn () => config('site.show_projects') ? view('projects') : abort(404))->name('projects');
Route::view('/privacy-policy', 'legal.privacy')->name('privacy');
Route::view('/terms-and-conditions', 'legal.terms')->name('terms');
Route::get('/search', SearchController::class)->name('search');
Route::view('/contact', 'contact')->name('contact');
Route::get('/thank-you', fn () => session('form_submitted') ? view('thank-you') : redirect()->route('contact'))->name('thank-you');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

Route::get('/sitemap.xml', function () {
    $routes = ['home', 'about', 'services.index', 'privacy', 'terms', 'contact'];
    if (config('site.show_projects')) {
        $routes[] = 'projects';
    }
    $urls = array_map(fn ($r) => route($r), $routes);

    return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
})->name('sitemap');
