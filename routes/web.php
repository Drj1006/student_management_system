<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\EmergencyContactController; 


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

Route::resource('students', StudentController::class);

Route::post('students/{student}/guardians', [GuardianController::class, 'store'])->name('students.guardians.store');
Route::delete('guardians/{guardian}', [GuardianController::class, 'destroy'])->name('guardians.destroy');


Route::post('students/{student}/emergency-contacts', [EmergencyContactController::class, 'store'])->name('students.emergency-contacts.store');
Route::delete('emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'destroy'])->name('emergency-contacts.destroy');

use App\Http\Controllers\DocumentController; // upore

Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
