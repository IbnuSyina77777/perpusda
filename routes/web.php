<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
})->name('login.post');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        // Books (except show, which is accessible to all)
        Route::get('books/export', [BookController::class, 'export'])->name('books.export');
        Route::post('books/import', [BookController::class, 'import'])->name('books.import');
        Route::resource('books', BookController::class)->except(['show']);

        // Categories
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

        // Members
        Route::get('members/export', [MemberController::class, 'export'])->name('members.export');
        Route::post('members/import', [MemberController::class, 'import'])->name('members.import');
        Route::resource('members', MemberController::class);

        // Borrowings
        Route::resource('borrowings', BorrowingController::class)->only(['index', 'create', 'store']);
        Route::post('borrowings/{id}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');

        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');

        // Settings
        Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    });

    // Siswa & Guru routes
    Route::get('catalog', [BookController::class, 'catalog'])->name('catalog');
    Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('my-borrowings', [BorrowingController::class, 'myBorrowings'])->name('my-borrowings');
});
