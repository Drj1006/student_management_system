<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\EmergencyContactController; 
use App\Http\Controllers\DocumentController; 
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;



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

Route::get('/index', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::resource('students', StudentController::class);

Route::post('students/{student}/guardians', [GuardianController::class, 'store'])->name('students.guardians.store');
Route::delete('guardians/{guardian}', [GuardianController::class, 'destroy'])->name('guardians.destroy');


Route::post('students/{student}/emergency-contacts', [EmergencyContactController::class, 'store'])->name('students.emergency-contacts.store');
Route::delete('emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'destroy'])->name('emergency-contacts.destroy');


Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

Route::resource('courses', CourseController::class)->except('show');

Route::resource('semesters', SemesterController::class)->except('show');

Route::post('students/{student}/enrollments', [EnrollmentController::class, 'store'])->name('students.enrollments.store');
Route::patch('enrollments/{enrollment}/drop', [EnrollmentController::class, 'drop'])->name('enrollments.drop');

Route::get('attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store');
Route::get('attendances/report', [AttendanceController::class, 'report'])->name('attendances.report');

Route::get('results/create', [ResultController::class, 'create'])->name('results.create');
Route::post('results', [ResultController::class, 'store'])->name('results.store');

Route::get('fees/create', [FeeController::class, 'create'])->name('fees.create');
Route::post('fees', [FeeController::class, 'store'])->name('fees.store');

Route::get('students/{student:student_code}/dashboard', [DashboardController::class, 'student'])
    ->name('students.dashboard');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');