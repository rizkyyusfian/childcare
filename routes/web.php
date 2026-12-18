<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeFullController;
use App\Http\Controllers\RegisterChildController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ChildManagementController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ScheduleAllController;
use App\Http\Controllers\ScheduleChildController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ValidationTransactionController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\PaymentUserController;
use App\Http\Controllers\ReportDetailController;
use App\Http\Controllers\NannyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DataChildController;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['middleware'=>'PreventBackHistory'])->group(function () {
    Auth::routes();
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::group(['prefix'=>'admin', 'middleware'=>['isAdmin','auth','PreventBackHistory']], function(){
        Route::get('dashboard',[AdminController::class,'index'])->name('admin.dashboard');
        Route::get('profile',[AdminController::class,'profile'])->name('admin.profile');
        Route::get('settings',[AdminController::class,'settings'])->name('admin.settings');
        Route::resource('employee', EmployeeController::class);
        Route::resource('nanny', NannyController::class);
        Route::resource('transaction', ValidationTransactionController::class);
        Route::post('update-profile-info',[AdminController::class,'updateInfo'])->name('adminUpdateInfo');
        Route::post('change-profile-picture',[AdminController::class,'updatePicture'])->name('adminPictureUpdate');
        Route::post('change-password',[AdminController::class,'changePassword'])->name('adminChangePassword');
});

Route::group(['prefix'=>'employee', 'middleware'=>['isEmployee','auth','PreventBackHistory']], function(){
    Route::get('dashboard',[EmployeeFullController::class,'index'])->name('employee.dashboard');
    Route::get('profile',[EmployeeFullController::class,'profile'])->name('employee.profile');
    Route::get('settings',[EmployeeFullController::class,'settings'])->name('employee.settings');
    Route::resource('attendance', AttendanceController::class);
    Route::resource('child', ChildManagementController::class);
    Route::resource('schedule', ScheduleChildController::class);
    Route::resource('childDetail', ChildController::class);
    Route::resource('parent', ParentController::class);

});

Route::group(['prefix'=>'user', 'middleware'=>['isUser','auth','PreventBackHistory']], function(){
    Route::get('dashboard',[UserController::class,'index'])->name('user.dashboard');
    Route::get('profile',[UserController::class,'profile'])->name('user.profile');
    Route::resource('childfull', DataChildController::class);
    Route::get('settings',[UserController::class,'settings'])->name('user.settings');
    // Route::get('registerChild',[RegisterChildController::class,'registerChild'])->name('user.registerChild');
    Route::resource('registerChild', RegisterChildController::class);
    Route::resource('', UserController::class);
    Route::resource('transaction', TransactionController::class);
    Route::resource('payment', PaymentUserController::class);
    Route::resource('schedule', ScheduleAllController::class);
    Route::resource('report', ReportController::class);
    Route::resource('reportDetail', ReportDetailController::class);
});

Route::middleware(['auth', 'isUser'])->post('/registerChild/InputForm', [RegisterChildController::class, 'InputForm'])->name('registerChild.InputForm');
Route::middleware(['auth', 'isUser'])->post('/registerChild/Entrusted', [RegisterChildController::class, 'Entrusted'])->name('registerChild.Entrusted');
Route::middleware(['auth', 'isUser'])->post('/payment/uploadTf', [PaymentUserController::class, 'uploadTf'])->name('payment.uploadTf');
Route::middleware(['auth', 'isAdmin'])->post('/employee/InputForm', [EmployeeController::class, 'InputForm'])->name('employee.InputForm');
Route::middleware(['auth', 'isAdmin'])->post('/nanny/InputNanny', [NannyController::class, 'InputNanny'])->name('nanny.InputNanny');
Route::middleware(['auth', 'isAdmin'])->post('/transaction/Approve', [ValidationTransactionController::class, 'Approve'])->name('transaction.Approve');
Route::middleware(['auth', 'isEmployee'])->post('/attendance/InputForm', [AttendanceController::class, 'InputForm'])->name('attendance.InputForm');
Route::middleware(['auth', 'isEmployee'])->post('/schedule/InputForm', [ScheduleChildController::class, 'InputForm'])->name('schedule.InputForm');
Route::middleware(['auth', 'isEmployee'])->post('/employee/childDetail/InputForm', [ChildController::class, 'InputForm'])->name('childDetail.InputForm');
Route::middleware(['auth', 'isEmployee'])->post('/employee/childDetail/InputFormACtivity', [ChildController::class, 'InputFormACtivity'])->name('childDetail.InputFormACtivity');
Route::middleware(['auth', 'isUser'])->get('/cctv',[UserController::class,'cctv'])->name('user.cctv');
