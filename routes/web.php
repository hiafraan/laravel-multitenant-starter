<?php

use App\Http\Controllers\NoteController;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PermissionCategoryController;

Route::get('/', function () {
    return view('frontend.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/main-dashboard', function (\Illuminate\Http\Request $request) {
        $mainDomain = env('APP_MAIN_DOMAIN');
        $scheme = $request->getScheme();

        if ($request->getHost() !== $mainDomain) {
            $url = $request->fullUrl();
            $redirectUrl = preg_replace(
                '/^https?:\/\/[^\/]+/',
                $scheme . '://' . $mainDomain,
                $url
            );
            return redirect()->to($redirectUrl);
        }

        $user = Auth::user();
        $plan = $user->tenant?->subscription?->plan;

        return view('frontend.dashboard', compact('plan'));
    })->name('frontend.dashboard');
});

$mainDomain = env('APP_MAIN_DOMAIN');

// Tenant subdomain routes
Route::domain("{tenant}.$mainDomain")->middleware(['auth', 'tenant'])->group(function () {
    Route::get('/dashboard', [NoteController::class, 'index'])->name('dashboard');

    // roles
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::post('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/delete/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::post('/roles/get', [RoleController::class, 'getRole'])->name('roles.get');

    // permission routes
    Route::get('/permissions', [PermissionController::class, 'index'])->name('roles.permissions.index');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('roles.permissions.store');
    Route::delete('/permissions/delete/{id}', [PermissionController::class, 'destroy'])->name('roles.permissions.destroy');
    Route::post('/permissions/update/{id}', [PermissionController::class, 'update'])->name('roles.permissions.update');
    Route::post('/permissions/get', [PermissionController::class, 'getPermission'])->name('roles.permissions.get');

    //permissions category routes
    Route::get('/permission-categories', [PermissionCategoryController::class, 'index'])->name('roles.permission_categories.index');
    Route::post('/permission-categories', [PermissionCategoryController::class, 'store'])->name('roles.permission_categories.store');
    Route::delete('/permission-categories/delete/{id}', [PermissionCategoryController::class, 'destroy'])->name('roles.permission_categories.destroy');
    Route::post('/permission-categories/update/{id}', [PermissionCategoryController::class, 'update'])->name('roles.permission_categories.update');
    Route::post('/permission-categories/get', [PermissionCategoryController::class, 'getPermissionCategory'])->name('roles.permission_categories.get');

    // role permission
    Route::get('/role/{roleId}/permissions', [RoleController::class, 'rolePermissions'])->name('role.permissions');
    Route::post('/role/{roleId}/update-permissions', [RoleController::class, 'updateRolePermissions'])->name('role.update_permissions');

    // profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
