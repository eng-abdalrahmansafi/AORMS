<?php

    use App\Http\Controllers\AircraftController;
    use App\Http\Controllers\AirlineController;
    use App\Http\Controllers\AuditLogController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\GateController;
    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\RunwayController;
    use App\Http\Controllers\TrashController;
    use App\Http\Controllers\UserController;
    use Illuminate\Support\Facades\Route;

    /*
    | لا يوجد أي مسار للتسجيل الذاتي (Register) عن قصد – الحسابات يُنشئها مدير النظام فقط (FR-01, FR-04).
    */

// كيانات البيانات الأساسية: اسم المسار => المتحكم
    $masterData = [
        'airlines' => AirlineController::class,
        'aircraft' => AircraftController::class,
        'gates'    => GateController::class,
        'runways'  => RunwayController::class,
    ];

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware(['auth', 'active'])->group(function () use ($masterData) {
        Route::get('/', fn () => redirect()->route('dashboard'));
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // المِلَفّ الشخصي: متاح لجميع الأدوار (FR-03)
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // إدارة المستخدمين والأدوار: مدير النظام فقط (FR-04, FR-05, FR-06)
        Route::middleware('role:admin')->prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::patch('/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('toggle-active');
            Route::patch('/{user}/role', [UserController::class, 'changeRole'])->name('change-role');
        });

        // البيانات الأساسية (FR-07 … FR-10)
        foreach ($masterData as $type => $controller) {
            // العرض: مدير النظام ومنسق العمليات
            Route::middleware('role:admin,coordinator')->group(function () use ($type, $controller) {
                Route::get("/$type", [$controller, 'index'])->name("$type.index");
                Route::get("/$type/{id}", [$controller, 'show'])->whereNumber('id')->name("$type.show");
            });

            // الإضافة والتعديل والحذف: مدير النظام فقط
            Route::middleware('role:admin')->group(function () use ($type, $controller) {
                Route::get("/$type/create", [$controller, 'create'])->name("$type.create");
                Route::post("/$type", [$controller, 'store'])->name("$type.store");
                Route::get("/$type/{id}/edit", [$controller, 'edit'])->whereNumber('id')->name("$type.edit");
                Route::put("/$type/{id}", [$controller, 'update'])->whereNumber('id')->name("$type.update");
                Route::delete("/$type/{id}", [$controller, 'destroy'])->whereNumber('id')->name("$type.destroy");
            });
        }

        // المحذوفات وسجل التدقيق: مدير النظام فقط (FR-11, FR-12)
        Route::middleware('role:admin')->group(function () use ($masterData) {
            Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
            Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])
                ->whereIn('type', array_keys($masterData))->whereNumber('id')->name('trash.restore');
            Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        });
    });
