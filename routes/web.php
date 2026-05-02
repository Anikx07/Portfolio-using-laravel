<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPortfolioController;
use App\Http\Controllers\Admin\AdminSkillController;
use App\Http\Controllers\Admin\AdminPublicationController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminExperienceController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{slug}', [PortfolioController::class, 'show'])->name('show');
});

Route::get('/skills', [SkillController::class, 'index'])->name('skills');
Route::get('/publications', [PublicationController::class, 'index'])->name('publications');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');

Route::prefix('contact')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// ── AJAX ──────────────────────────────────────────────────────────────────────
Route::prefix('api/v1')->name('api.')->group(function () {
    Route::get('/portfolio/filter', [PortfolioController::class, 'filter'])->name('portfolio.filter');
    Route::get('/portfolio', [PortfolioController::class, 'apiIndex'])->name('portfolio.index');
    Route::get('/portfolio/{slug}', [PortfolioController::class, 'apiShow'])->name('portfolio.show');
    Route::get('/skills', [SkillController::class, 'apiIndex'])->name('skills.index');
});

// ── Login (no Breeze, no packages) ───────────────────────────────────────────
Route::get('/login', function () {
    return Auth::check() ? redirect()->route('admin.dashboard') : view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// ── Admin (login required) ────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('portfolio', AdminPortfolioController::class);
    Route::patch('portfolio/{portfolio}/toggle-status', [AdminPortfolioController::class, 'toggleStatus'])
        ->name('portfolio.toggle-status');
    Route::resource('skills', AdminSkillController::class);
    Route::resource('publications', AdminPublicationController::class);
    Route::resource('experiences', AdminExperienceController::class);
    Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
    Route::patch('messages/{message}/read', [AdminMessageController::class, 'markRead'])->name('messages.read');
});
