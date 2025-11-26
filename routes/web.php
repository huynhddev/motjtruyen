<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\YoutubeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', [StoryController::class, 'index']);
Route::post('/crawl', [StoryController::class, 'crawl']);
Route::post('/convert', [VideoController::class, 'convertToAudio']);
Route::post('/create-video', [VideoController::class, 'createVideo']);
// Route::post('/upload', [YoutubeController::class, 'upload']);


Route::get('/video-test', [VideoController::class, 'showTestPage']);
Route::post('/video-test', [VideoController::class, 'convertToVideo']);

Route::view('/test-video', 'test-video');
Route::post('/generate-video', [VideoController::class, 'generate'])->name('generate.video');


Route::get('/upload-file-to-youtube', [YoutubeController::class, 'uploadVideo']);
Route::get('/youtube/callback', [YoutubeController::class, 'authorizeYoutube']);
