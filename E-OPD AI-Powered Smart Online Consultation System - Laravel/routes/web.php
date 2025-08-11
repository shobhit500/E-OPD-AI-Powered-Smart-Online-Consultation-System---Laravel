<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\LoginController;
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/consultation', [ConsultationController::class, 'index'])->name('consultation');
Route::post('/consultation', [ConsultationController::class, 'submit'])->name('consultation.submit');
Route::get('/consultation-result', [ConsultationController::class, 'result'])->name('consultation.result');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('/privacy-policy', [PolicyController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PolicyController::class, 'terms'])->name('terms');




Route::get('login',function(){
   return view('admin.login');
})->name('login');

Route::post('login', [LoginController::class, 'login'])->name('admin.login.submit');




Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions');

    Route::get('/contacts', [ContactAdminController::class, 'index'])->name('contacts');

    Route::get('/content', [ContentController::class, 'index'])->name('content');
    Route::post('/content', [ContentController::class, 'update'])->name('content.update');

    
    
});



