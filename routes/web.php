<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/cv', [PortfolioController::class, 'cv'])->name('cv.download');
Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');
Route::post('/contact', [PortfolioController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/locale/{locale}', function (string $locale, Request $request) {
    if (! in_array($locale, ['en', 'id'], true)) {
        abort(404);
    }

    Session::put('locale', $locale);
    App::setLocale($locale);

    $fragment = (string) $request->query('fragment', '');
    $hash = preg_match('/^[a-z0-9-]{1,40}$/', $fragment) ? '#'.$fragment : '';

    return redirect()->to(route('home').$hash);
})->name('locale.switch');
