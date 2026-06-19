<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ContractBuilder;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractExportController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🌐 مسارات زوار المنصة العامة (مفتوحة للجميع بدون تسجيل دخول)
// 1. عند فتح الموقع مباشرة تظهر صفحة إنشاء عقد جديد الطبيعية
Route::get('/', [ContractController::class, 'create'])->name('contracts.create');
// Route::post('/contracts/store', [ContractController::class, 'store'])->name('contracts.store'); 

// 🔥 2. مسار استعراض العقد (متاح للكل بدون تسجيل دخول)

Route::get('/contracts/{id}', [ContractController::class, 'show'])->name('contracts.show');
 // 2. مسارات مخصصة للتحميل والتصدير
    Route::get('contracts/{id}/download', [ContractController::class, 'download'])->name('contracts.download');
    Route::get('contracts/{id}/export', [ContractController::class, 'export'])->name('contracts.export');
    Route::get('contracts/show/{id}', [ContractExportController::class, 'exportPdf'])->name('contract.export_pdf');

// 🔑 مسارات بوابة التحقق (متاحة للزوار فقط الذين لم يسجلوا دخولهم بعد)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 🚪 مسار تسجيل الخروج بأمان
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// 🔒 مجموعة مسارات الإدارة المحمية (تطلب التحقق Authentication)
Route::middleware(['auth'])->group(function () {
    
    // 1. رابط لوحة الإدارة الرئيسي الخاص بك بـ Livewire على رابط /contacts
    Route::get('/contacts', \App\Livewire\ContractManagement::class)->name('contracts.livewire');
    
   

    // 3. الـ Resource لوحة التحكم (مستثنى منه الـ show)
    Route::resource('contracts', ContractController::class)->except(['show']); 
});

Route::get('/clear-everything', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    return "تم تنظيف كاش السيرفر بنجاح!";
});