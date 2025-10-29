<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\PitakaController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\ChapterController;
use App\Http\Controllers\Api\BookmarkController;
use App\Http\Controllers\Api\ReadingHistoryController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\DictionaryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\UserSettingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Pitaka & Collections (public)
Route::get('/pitakas', [PitakaController::class, 'index']);
Route::get('/pitakas/{id}', [PitakaController::class, 'show']);
Route::get('/collections', [PitakaController::class, 'collections']);
Route::get('/collections/{id}', [PitakaController::class, 'collectionShow']);

// Books (public)
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/popular', [BookController::class, 'popular']);
Route::get('/books/recent', [BookController::class, 'recent']);
Route::get('/books/{id}/chapters', [BookController::class, 'chapters']);

// Chapters (public)
Route::get('/chapters/{id}', [ChapterController::class, 'show']);
Route::get('/chapters/{id}/verses', [ChapterController::class, 'verses']);

// Search (public)
Route::get('/search', [SearchController::class, 'search']);
Route::get('/search/suggestions', [SearchController::class, 'suggestions']);
Route::get('/search/popular', [SearchController::class, 'popularSearches']);

// Dictionary (public)
Route::get('/dictionary', [DictionaryController::class, 'search']);
Route::get('/dictionary/{id}', [DictionaryController::class, 'show']);
Route::get('/dictionary/exact', [DictionaryController::class, 'exact']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);

    // User Settings
    Route::get('/user/settings', [UserSettingController::class, 'show']);
    Route::put('/user/settings', [UserSettingController::class, 'update']);

    // Bookmarks
    Route::get('/bookmarks', [BookmarkController::class, 'index']);
    Route::post('/bookmarks', [BookmarkController::class, 'store']);
    Route::put('/bookmarks/{id}', [BookmarkController::class, 'update']);
    Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy']);

    // Reading History
    Route::get('/reading-history', [ReadingHistoryController::class, 'index']);
    Route::post('/reading-history', [ReadingHistoryController::class, 'store']);
    Route::get('/reading-history/{bookId}', [ReadingHistoryController::class, 'show']);
    Route::get('/reading-history/stats/user', [ReadingHistoryController::class, 'stats']);

    // Comments
    Route::post('/comments', [CommentController::class, 'store']);
    Route::put('/comments/{id}', [CommentController::class, 'update']);
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
    Route::post('/comments/{id}/like', [CommentController::class, 'like']);

    // Admin routes
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/comments/pending', [CommentController::class, 'pending']);
        Route::post('/comments/{id}/approve', [CommentController::class, 'approve']);
    });
});

// Comments (public read)
Route::get('/books/{bookId}/comments', [CommentController::class, 'index']);
