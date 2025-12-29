<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('landing');
});

// --- قسم الطالب ---

// صفحة تسجيل الدخول (عرض فقط - GET)
Route::get('/student', function () {
    return view('login');
})->name('student.login');

// صفحة إنشاء الحساب (عرض الفورم - GET)
Route::get('/register', function () {
    return view('register');
})->name('student.register.form');

// رابط الحفظ (يجب أن يكون POST لأنه يحفظ داتا)
Route::post('/register', [AuthController::class, 'registerStudent'])->name('student.register.submit');


// --- قسم المسؤول ---
Route::get('/admin', function () {
    return view('admin-login');
});

Route::get('/admin/register', function () {
    return view('admin-register');
});

Route::post('/admin/register', [AuthController::class, 'registerAdmin'])->name('admin.register.submit');// استقبال بيانات تسجيل الدخول (POST)
Route::post('/student/login', [AuthController::class, 'loginStudent'])->name('student.login.submit');

// صفحة الداشبورد (التي تظهر بعد الدخول)
Route::get('/student/dashboard', [AuthController::class, 'showDashboard'])->name('student.dashboard');

// رابط تسجيل الخروج
Route::get('/student/logout', [AuthController::class, 'logout'])->name('student.logout');
Route::post('/student/scan', [App\Http\Controllers\AuthController::class, 'processScan'])->name('student.scan');
Route::delete('/student/scan/{id}', [App\Http\Controllers\AuthController::class, 'deleteScan'])->name('student.scan.delete');
// رابط لفتح الصفحة
Route::get('/student/subscribe', [App\Http\Controllers\AuthController::class, 'showSubscriptionPage'])->name('student.subscribe');

// رابط لإرسال بيانات الدفع
Route::post('/student/subscribe/process', [App\Http\Controllers\AuthController::class, 'processSubscription'])->name('student.subscribe.process');