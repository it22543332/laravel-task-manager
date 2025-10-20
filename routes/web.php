<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AttachmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// authentication routes
require __DIR__.'/auth.php';


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    Route::resource('tasks', TaskController::class);
    Route::resource('categories', CategoryController::class);
    Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('tasks.comments.store');
    Route::post('tasks/{task}/attachments', [AttachmentController::class, 'store'])->name('tasks.attachments.store');
});

// Admin Dashboard Route
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard'); // make sure this blade file exists
})->name('admin.dashboard')->middleware('auth');

// User Dashboard Route
Route::get('/user/dashboard', function () {
    return view('user.dashboard'); // make sure this blade file exists
})->name('user.dashboard')->middleware('auth');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class,'admin'])->name('admin.dashboard')->middleware('is_admin');
    Route::get('/user/dashboard', [DashboardController::class,'user'])->name('user.dashboard');
});
