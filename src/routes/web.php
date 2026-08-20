<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\AdminController;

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


Route::middleware('auth')->group(function (){
    Route::get('/attendance', [AttendanceController::class, 'time']);
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])
        ->name('attendance.clockIn');
    Route::post('/attendance/break-in', [AttendanceController::class, 'breakIn'])
        ->name('attendance.breakIn');
    Route::post('/attendance/break-out', [AttendanceController::class, 'breakOut'])
        ->name('attendance.breakOut');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])
        ->name('attendance.clockOut');
    Route::get('/attendance/list', [ListController::class, 'attendList'])
        ->name('attendList');
    Route::get('/attendance/detail/{attendance_id}', [ListController::class, 'detail'])
        ->name('detail');
    Route::post('/attendance/detail/{attendance_id}', [ListController::class, 'apply'])
        ->name('apply');
    Route::get('/stamp_correction_request/list', [ListController::class, 'applyList'])
        ->name('applyList');
    Route::get('/apply/detail/{application_id}', [ListController::class, 'applyDetail'])
        ->name('applyDetail');
});
Route::get('/admin/login', [UserController::class, 'loginAdmin'])->name('admin.login');
Route::post('/admin/login', [UserController::class, 'authAdmin']);
Route::middleware('auth', 'can:isAdmin')->prefix('admin')->group(function(){
    Route::get('/attendance/list', [AdminController::class, 'dailyAttendance'])
        ->name('attendListAdmin');
    Route::get('/attendance/{attendance_id}', [AdminController::class, 'detailAdmin'])
        ->name('detailAdmin');
    Route::get('/staff/list', [AdminController::class, 'staff'])
        ->name('staff');
    Route::get('/attendance/staff/{user_id}', [AdminController::class, 'specificAttendance'])
        ->name('specificAttendance');
    Route::get('/stamp_correction_request/list', [AdminController::class, 'applyListAdmin'])
        ->name('applyListAdmin');
    Route::get('/stamp_correction_request/approve/{attendance_correct_request_id}', [AdminController::class, 'approval'])
        ->name('approval');
    Route::post('/stamp_correction_request/approve/{attendance_correct_request_id}', [AdminController::class, 'approveStamp'])
        ->name('approveStamp');
});