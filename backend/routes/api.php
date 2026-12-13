<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DoctorReportController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NurseStaffController;
use App\Http\Controllers\SystemConfigController;
use Illuminate\Support\Facades\Route;

Route::get('/articles', [ArticleController::class, 'publicIndex']);
Route::get('/articles/{article}', [ArticleController::class, 'publicShow']);
Route::get('/poli-schedule/today', [PoliController::class, 'todaySchedule']);
Route::get('/polis', [PoliController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/user/change-password', [AuthController::class, 'changePassword']);
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/doctors', [DoctorScheduleController::class, 'adminDoctors']);
    Route::get('/poli', [PoliController::class, 'index']);
    Route::post('/poli', [PoliController::class, 'store']);
    Route::put('/poli/{poli}', [PoliController::class, 'update']);
    Route::delete('/poli/{poli}', [PoliController::class, 'destroy']);

    Route::get('/doctor-schedules', [DoctorScheduleController::class, 'adminIndex']);
    Route::post('/doctor-schedules', [DoctorScheduleController::class, 'adminStore']);
    Route::put('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'adminUpdate']);
    Route::delete('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'adminDestroy']);
    Route::get('/stats/global', [AdminReportController::class, 'globalStats']);
    Route::get('/reports/export-monthly', [AdminReportController::class, 'exportMonthly']);
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index']);
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::post('/users', [AdminUserController::class, 'store']);
    Route::put('/users/{user}', [AdminUserController::class, 'update']);
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);
    Route::get('/system-config', [SystemConfigController::class, 'show']);
    Route::put('/system-config', [SystemConfigController::class, 'update']);
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::post('/articles', [ArticleController::class, 'store']);
    Route::get('/articles/{article}', [ArticleController::class, 'show']);
    Route::put('/articles/{article}', [ArticleController::class, 'update']);
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy']);
});

Route::prefix('patient')->middleware(['auth', 'role:pasien'])->group(function () {
    Route::get('/doctor-schedules', [DoctorScheduleController::class, 'index']);
    Route::post('/doctor-schedules/choose', [DoctorScheduleController::class, 'choose']);
    Route::get('/queues/active', [DoctorScheduleController::class, 'patientActiveQueue']);
    Route::post('/queues/{selection}/cancel', [QueueController::class, 'patientCancelQueue']);
    Route::get('/visits/history', [ExaminationController::class, 'patientVisitHistory']);
});

Route::prefix('nurse')->middleware(['auth', 'role:perawat'])->group(function () {
    Route::post('/queues/{selection}/screening', [ExaminationController::class, 'nurseSaveScreening']);
    Route::get('/queues/{selection}/detail', [ExaminationController::class, 'nurseQueueDetail']);
    Route::get('/staff', [NurseStaffController::class, 'index']);
    Route::post('/staff', [NurseStaffController::class, 'store']);
    Route::put('/staff/{nurseStaff}', [NurseStaffController::class, 'update']);
    Route::delete('/staff/{nurseStaff}', [NurseStaffController::class, 'destroy']);
});

Route::prefix('doctor')->middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/patients', [ExaminationController::class, 'doctorPatients']);
    Route::get('/patients/{patient}/history', [ExaminationController::class, 'doctorPatientHistory']);
    Route::get('/queues/{selection}/detail', [ExaminationController::class, 'doctorQueueDetail']);
    Route::post('/queues/{selection}/examination', [ExaminationController::class, 'doctorSaveExamination']);
    Route::get('/queues/daily-recap', [QueueController::class, 'doctorDailyRecap']);
    Route::get('/stats', [DoctorReportController::class, 'stats']);
    Route::get('/reports/export-monthly', [DoctorReportController::class, 'exportMonthly']);
    Route::get('/schedules', [DoctorScheduleController::class, 'doctorMySchedules']);
});

Route::prefix('pharmacy')->middleware(['auth', 'role:admin,perawat'])->group(function () {
    Route::get('/prescriptions', [ExaminationController::class, 'pharmacyQueue']);
    Route::post('/prescriptions/{prescription}/process', [ExaminationController::class, 'pharmacyProcess']);
});

Route::prefix('queue')->group(function () {
    Route::get('/display/board', [QueueController::class, 'displayBoard']);
    Route::get('/display/tv', [QueueController::class, 'displayTv']);
    Route::get('/', [QueueController::class, 'index'])->middleware('auth');
    Route::get('/stats', [QueueController::class, 'stats'])->middleware('auth');
    Route::post('/session/open', [QueueController::class, 'openSession'])->middleware(['auth', 'role:admin,perawat']);
    Route::post('/session/close', [QueueController::class, 'closeSession'])->middleware(['auth', 'role:admin,perawat']);
    Route::post('/walk-in/register', [QueueController::class, 'registerWalkIn'])->middleware(['auth', 'role:admin,perawat']);
    Route::post('/validate-qr', [QueueController::class, 'validateQr'])->middleware(['auth', 'role:admin,perawat']);
    Route::post('/call-next', [QueueController::class, 'callNext'])->middleware(['auth', 'role:admin,perawat,dokter']);
    Route::post('/{selection}/status', [QueueController::class, 'updateStatus'])->middleware(['auth', 'role:admin,perawat,dokter']);
    Route::get('/{selection}/ticket', [QueueController::class, 'printTicket'])->middleware(['auth', 'role:admin,perawat,pasien']);
});
