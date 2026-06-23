<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

// ─── الصفحة الرئيسية ─────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

// ─── Google Auth ──────────────────────────────────────────────
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/auth/google/callback', function () {
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = \App\Models\User::updateOrCreate(
            ['email' => $googleUser->email],
            [
                'name'     => $googleUser->name,
                'password' => bcrypt(rand(10000, 99999)),
                'role'     => 'user',
            ]
        );

        auth()->login($user);

        return redirect()->route('home');
    } catch (\Exception $e) {
        return redirect()->route('login')->withErrors(['email' => 'فشل تسجيل الدخول بـ Google']);
    }
});

// ─── Guest فقط ───────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);

    Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
});

// ─── Logout ──────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── User العادي ─────────────────────────────────────────────
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/home', function () {
        return view('web.home');
    })->name('home');
});

// ─── Admin فقط ───────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('dashboard');

    // Categories
    Route::resource('/categories', CategoryController::class)
        ->names([
            'index'   => 'categories.index',
            'create'  => 'categories.create',
            'store'   => 'categories.store',
            'show'    => 'categories.show',
            'edit'    => 'categories.edit',
            'update'  => 'categories.update',
            'destroy' => 'categories.destroy',
        ]);

    // Products
    Route::resource('/products', ProductController::class)
        ->names([
            'index'   => 'products.index',
            'create'  => 'products.create',
            'store'   => 'products.store',
            'show'    => 'products.show',
            'edit'    => 'products.edit',
            'update'  => 'products.update',
            'destroy' => 'products.destroy',
        ]);

});