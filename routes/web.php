<?php

use App\Http\Controllers\ShortcutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'welcome'])->name('welcome');

Auth::routes();

Route::resource('/shortcuts', ShortcutController::class)->name('*','shortcuts');
Route::get('/shortcuts/{shortcut}/tweets', [ShortcutController::class, 'tweets'])->name('shortcuts.tweets');
Route::resource('/comments', CommentController::class);

Route::get('/@{username}', [App\Http\Controllers\HomeController::class, 'profile'])->name('profile');
Route::get('/@{username}/edit', [App\Http\Controllers\HomeController::class, 'edit'])->name('edit_profile');
Route::post('/user/edit', [App\Http\Controllers\HomeController::class, 'update'])->name('update_profile');

Route::post('/like-short/{id}',[ShortcutController::class,'likeShort'])->name('like.short');
Route::post('/unlike-short/{id}',[ShortcutController::class,'unlikeShort'])->name('unlike.short');

Route::get('/search', [App\Http\Controllers\HomeController::class, 'search'])->name('search');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Tweet Routes
Route::resource('/tweets', TweetController::class)->name('*','tweets');
Route::post('/like-tweet/{id}', [TweetController::class, 'likeTweet'])->name('like.tweet');
Route::post('/unlike-tweet/{id}', [TweetController::class, 'unlikeTweet'])->name('unlike.tweet');
Route::post('/retweet/{id}', [TweetController::class, 'retweet'])->name('retweet');
Route::post('/unretweet/{id}', [TweetController::class, 'unretweet'])->name('unretweet');
Route::post('/tweets/{tweet}/comments', [TweetController::class, 'storeComment'])->name('tweets.comments.store');
