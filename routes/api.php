<?php

use App\Http\Controllers\Api\NormalizedResourceController;
use App\Http\Controllers\Api\CapaianController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\KerjasamaBentukController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\PencairanDanaController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReferenceController;
use App\Http\Controllers\Api\RealisasiController;
use App\Http\Controllers\Api\RepositoryController;
use App\Http\Controllers\Api\SqlServerReferenceController;
use App\Http\Controllers\Api\SubunitController;
use App\Http\Controllers\Api\TargetKerjasamaController;
use App\Http\Controllers\Api\ValidasiKerjasamaController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [DashboardController::class, 'index']);
Route::get('capaian', [CapaianController::class, 'index']);
Route::get('laporan', [LaporanController::class, 'index']);

Route::get('references', [ReferenceController::class, 'resources']);
Route::get('references/{resource}', [ReferenceController::class, 'index']);
Route::get('referensi', [ReferenceController::class, 'resources']);
Route::get('referensi/{resource}', [ReferenceController::class, 'index']);

Route::get('repository/mydata', [RepositoryController::class, 'myData']);
Route::get('kerjasama-lampiran/{lampiran}/download', [RepositoryController::class, 'downloadLampiran'])
    ->name('kerjasama-lampiran.download');
Route::get('repository/{repository}/bentuk-kegiatan', [KerjasamaBentukController::class, 'byRepository']);
Route::post('repository/{repository}/bentuk-kegiatan', [KerjasamaBentukController::class, 'storeForRepository']);
Route::put('repository/{repository}/bentuk-kegiatan/{bentuk}', [KerjasamaBentukController::class, 'updateForRepository']);
Route::patch('repository/{repository}/bentuk-kegiatan/{bentuk}', [KerjasamaBentukController::class, 'updateForRepository']);
Route::delete('repository/{repository}/bentuk-kegiatan/{bentuk}', [KerjasamaBentukController::class, 'destroyForRepository']);
Route::patch('repository/{repository}/validasi', [RepositoryController::class, 'validasi']);
Route::post('repository/{repository}/validasi', [RepositoryController::class, 'validasi']);
Route::apiResource('repository', RepositoryController::class);
Route::apiResource('repositories', RepositoryController::class);
Route::apiResource('kerjasama-bentuk', KerjasamaBentukController::class);
Route::apiResource('bentuk-kerjasama', KerjasamaBentukController::class)->parameters(['bentuk-kerjasama' => 'kerjasamaBentuk']);

Route::apiResource('target-kerjasama', TargetKerjasamaController::class);
Route::apiResource('realisasi', RealisasiController::class);
Route::apiResource('pencairan', PencairanDanaController::class);
Route::apiResource('pencairan-dana', PencairanDanaController::class);

Route::apiResource('subunit', SubunitController::class)->only(['index', 'show']);
Route::get('profile/{user}', [ProfileController::class, 'show']);
Route::put('profile/{user}', [ProfileController::class, 'update']);
Route::patch('profile/{user}', [ProfileController::class, 'update']);

Route::apiResource('validasi-kerjasama', ValidasiKerjasamaController::class)->only(['index', 'show', 'update']);
Route::post('validasi-kerjasama/{repository}/approve', [ValidasiKerjasamaController::class, 'approve']);
Route::post('validasi-kerjasama/{repository}/reject', [ValidasiKerjasamaController::class, 'reject']);

Route::prefix('normalized')->group(function (): void {
    Route::get('/', [NormalizedResourceController::class, 'resources']);

    Route::get('{resource}', [NormalizedResourceController::class, 'index']);
    Route::post('{resource}', [NormalizedResourceController::class, 'store']);
    Route::get('{resource}/{id}', [NormalizedResourceController::class, 'show']);
    Route::put('{resource}/{id}', [NormalizedResourceController::class, 'update']);
    Route::patch('{resource}/{id}', [NormalizedResourceController::class, 'update']);
    Route::delete('{resource}/{id}', [NormalizedResourceController::class, 'destroy']);
});

Route::post('sso/users/sync', [NormalizedResourceController::class, 'syncSsoUser']);

Route::prefix('sql-server')->group(function (): void {
    Route::get('health', [SqlServerReferenceController::class, 'health']);
    Route::get('resources', [SqlServerReferenceController::class, 'resources']);
    Route::post('sync/bentuk-kegiatan', [SqlServerReferenceController::class, 'syncBentukKegiatan']);
    Route::get('{resource}/options', [SqlServerReferenceController::class, 'options']);
    Route::get('{resource}', [SqlServerReferenceController::class, 'index']);
});
