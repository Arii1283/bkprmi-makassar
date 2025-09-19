<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\DashboardController;
use App\Models\News;

// Route untuk halaman utama
Route::get('/', function () {
    $latestNews = News::published()
        ->latest('published_at')
        ->take(6)
        ->get();

    return view('index', compact('latestNews'));
})->name('home');

// Route untuk menampilkan detail berita (publik)
Route::get('/artikel/{news:slug}', [NewsController::class, 'showPublic'])
    ->name('news.show.public');

// Route untuk dashboard (perlu login)
Route::middleware(['auth'])->group(function () {
    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Berita
    Route::resource('news', NewsController::class);
    
        // CRUD Lembaga
        Route::resource('institutions', App\Http\Controllers\InstitutionController::class);

        // Route tambahan untuk lembaga
        Route::patch('institutions/{institution}/toggle-status', [App\Http\Controllers\InstitutionController::class, 'toggleStatus'])->name('institutions.toggle-status');

    // Route tambahan untuk berita
    Route::prefix('news')->name('news.')->group(function () {
        Route::patch('/{news}/toggle-status', [NewsController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::delete('/{news}/force-delete', [NewsController::class, 'forceDelete'])
            ->name('force-delete');
    });
});

// Route testing untuk debug berita
Route::get('/test-news', function () {
    $allNews = News::all();
    $publishedNews = News::published()->get();

    return response()->json([
        'total_news' => $allNews->count(),
        'published_news' => $publishedNews->count(),
        'all_news' => $allNews->map->only(['id','title','status','published_at','created_at','deleted_at']),
        'published_news_detail' => $publishedNews->map->only(['id','title','status','published_at','created_at','deleted_at']),
        'scope_published_query' => News::published()->toSql(),
        'scope_draft_query' => News::draft()->toSql(),
    ]);
});

// Route untuk contoh penggunaan status badge
Route::get('/status-badge-examples', function () {
    return view('news.example-usage');
})->name('status.badge.examples');

require __DIR__.'/auth.php';
