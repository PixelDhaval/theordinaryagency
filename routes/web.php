<?php

use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WorkController;
use App\Support\ServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/process', 'process')->name('process');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactSubmissionController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

foreach (ServiceCatalog::retiredSlugs() as $retiredSlug => $destination) {
    Route::permanentRedirect('/services/'.$retiredSlug, $destination);
}

Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/industries/manufacturing', [LandingPageController::class, 'manufacturing'])->name('industries.manufacturing');
Route::get('/website-development-company-ahmedabad', [LandingPageController::class, 'ahmedabad'])->name('locations.ahmedabad');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/work', [WorkController::class, 'index'])->name('work');
Route::get('/work/{slug}', [WorkController::class, 'show'])->name('work.show');

Route::get('/blog', [JournalController::class, 'index'])->name('journal');
Route::get('/blog/{slug}', [JournalController::class, 'show'])->name('journal.show');

Route::get('/journal/{slug?}', function (Request $request, ?string $slug = null): RedirectResponse {
    $destination = $slug === null ? route('journal') : route('journal.show', $slug);
    $query = $request->getQueryString();

    return redirect()->to($destination.($query ? '?'.$query : ''), 301);
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::view('noor-te-nakhra', 'noor-te-nakhra')->name('noor-te-nakhra');
Route::view('logo-portfolio', 'logo-portfolio.index')->name('logo-portfolio');
