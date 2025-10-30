<?php

use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn() => view('home'))->name('home');
Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/about', fn() => view('about'))->name('about');
Route::get('/register', fn() => view('register'))->name('register');
Route::get('/blood-request', fn() => view('blood-request'))->name('blood.request')->middleware('auth');
Route::get('/user-dashboard', [DashboardController::class, 'userDashboard'])->middleware(['auth'])->name('user.dashboard');
Route::get('/admin-dashboard', fn() => view('admin-dashboard'))->name('admin.dashboard')->middleware('auth');



// USER ROUTES
Route::get('/user/blood-request/create', [BloodRequestController::class, 'create'])->name('user.bloodrequest.create');
Route::post('/user/blood-request/store', [BloodRequestController::class, 'store'])->name('user.bloodrequest.store');

Route::get('/user/requests', [BloodRequestController::class, 'userRequests'])->name('user.requests')->middleware('auth');

// ADMIN ROUTES
Route::get('/admin/requests', [BloodRequestController::class, 'index'])->name('admin.requests')->middleware('auth');

Route::get('/admin/blood-request/create', [BloodRequestController::class, 'create'])->name('admin.bloodrequest.create');
Route::post('/admin/blood-request/store', [BloodRequestController::class, 'store'])->name('admin.bloodrequest.store');
Route::get('/admin/requests/pdf', [BloodRequestController::class, 'downloadRequestsPDF'])->name('admin.requests.pdf');
// Admin actions
Route::post('/request/{id}/approve', [BloodRequestController::class, 'approve'])->name('blood.approve');
    Route::post('/request/{id}/reject', [BloodRequestController::class, 'reject'])->name('blood.reject');
    Route::post('/request/{id}/fulfill', [BloodRequestController::class, 'fulfill'])->name('blood.fulfill');
    Route::delete('/request/{id}', [BloodRequestController::class, 'destroy'])->name('blood.delete');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/donation/create', [DonationController::class, 'create'])->name('donation.create');
    Route::post('/donation/store', [DonationController::class, 'store'])->name('donation.store');
    Route::get('/donations', [DonationController::class, 'index'])->name('donation.index');
});


Auth::routes(['verify' => true]);
Route::get('/test-mail', function () {
    Mail::raw('This is a test email from Laravel Blood Bank System.', function ($message) {
        $message->to('rehanaakther007@gmail.com')
                ->subject('Test Email - Blood Bank System');
    });

    return 'Mail sent successfully!';
});