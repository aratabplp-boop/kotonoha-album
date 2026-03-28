<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/garden', function () {
    $speakers = Illuminate\Support\Facades\Auth::user()->speakers()->latest()->get();
    return view('garden', compact('speakers'));
})->middleware(['auth', 'verified'])->name('garden');


Route::get('/dashboard', function () {
    return redirect()->route('garden');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');

    Route::resource('speakers', \App\Http\Controllers\SpeakerController::class);

    // インタビュー関連のルーティング
    Route::get('/interview', [\App\Http\Controllers\InterviewController::class, 'create'])->name('interview.create');
    Route::get('/daijoubu', [\App\Http\Controllers\InterviewController::class, 'create'])->name('daijoubu.create')->defaults('room_type', 'daijoubu');
    Route::get('/arigatou', [\App\Http\Controllers\InterviewController::class, 'create'])->name('arigatou.create')->defaults('room_type', 'arigatou');
    Route::post('/interview/room', [\App\Http\Controllers\InterviewController::class, 'show'])->name('interview.show');
    Route::post('/interview/store', [\App\Http\Controllers\InterviewController::class, 'store'])->name('interview.store');
    Route::post('/interview/update-status/{id}', [\App\Http\Controllers\InterviewController::class, 'updateStatus'])->name('interview.update_status');

    // アルバム関連
    Route::get('/album', [\App\Http\Controllers\AlbumController::class, 'index'])->name('album.index');
    Route::post('/album/{kotonoha}/toggle-favorite', [\App\Http\Controllers\AlbumController::class, 'toggleFavorite'])->name('album.toggle-favorite');

    // 各ルームのビュー表示
    Route::get('/kirari', function() { return view('rooms.kirari'); })->name('kirari.create');
    Route::get('/quiz', function() { return view('rooms.quiz'); })->name('quiz.create');
    Route::get('/timeletter', function() { return view('rooms.timeletter'); })->name('timeletter.create');
    Route::get('/unei', function() { return view('unei'); })->name('unei');
    Route::get('/tips', function() { return view('tips'); })->name('tips');
});

require __DIR__ . '/auth.php';
