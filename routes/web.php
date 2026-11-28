<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController as SADashboard;
use App\Http\Controllers\SuperAdmin\FamilyController;
use App\Http\Controllers\SuperAdmin\FamilyUserController;
use App\Http\Controllers\FamilyAdmin\DashboardController as FADashboard;
use App\Http\Controllers\FamilyAdmin\PersonController;
use App\Http\Controllers\FamilyAdmin\RelationshipController;
use App\Http\Controllers\FamilyTreeController;

// ── Publik ────────────────────────────────────────────────────────────────────
Route::get('/', function () {

    if (!auth()->check()) {
        return view('auth.login');
    }
    $user = auth()->user();
    if ($user->hasRole('super_admin')) {
        return redirect()->route('super-admin.dashboard');
    }
    if ($user->hasRole('family_admin')) {
        if ($user->family) {
            return redirect()->route('family-admin.families.show', [
                'slug' => $user->family->slug
            ]);
        }
    }
    abort(403);
});

require __DIR__ . '/auth.php';

Route::get('/tree/{slug}', [FamilyTreeController::class, 'show'])->name('families.show');

// ── Super Admin ───────────────────────────────────────────────────────────────
Route::prefix('super-admin')->name('super-admin.')->middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/', [SADashboard::class, 'index'])->name('dashboard');
    Route::get('families-list', [FamilyController::class, 'list'])->name('families.list');
    Route::resource('families', FamilyController::class);
    Route::resource('families.users', FamilyUserController::class)->shallow();
});

// ── Family Admin ──────────────────────────────────────────────────────────────
Route::prefix('family-admin')->name('family-admin.')->middleware(['auth', 'family_admin'])->group(function () {
    Route::get('/', [FADashboard::class, 'index'])->name('dashboard');

    Route::get('/{slug}', [FamilyTreeController::class, 'show'])->name('families.show');

    // Resource CRUD (untuk halaman panel)
    Route::resource('persons', PersonController::class);

    // API endpoints untuk tree (AJAX) — harus di ATAS resource agar tidak bentrok
    Route::get('persons/{person}/data', [PersonController::class, 'getData'])->name('persons.data');

    Route::get('persons/{person}/spouses', [PersonController::class, 'getSpouses'])->name('persons.spouses');

    // Relationships
    Route::post('relationships', [RelationshipController::class, 'store'])->name('relationships.store');
    Route::delete('relationships/{relationship}', [RelationshipController::class, 'destroy'])->name('relationships.destroy');

    Route::patch('relationships/{relationship}/toggle-divorce', [RelationshipController::class, 'toggleDivorce'])->name('relationships.toggleDivorce');

    Route::patch('marriages/{relationship}/date', [RelationshipController::class, 'updateMarriageDate'])->middleware('auth');

    Route::post('{id}/template', [FamilyTreeController::class, 'saveTemplate'])->name('save-template');
    Route::delete('template/{templateId}', [FamilyTreeController::class, 'deleteTemplate'])->name('delete-template');

    Route::post('template/{templateId}/set-default', [FamilyTreeController::class, 'setDefaultTemplate'])->name('template.set-default');
});
