<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRequestController;
use App\Http\Controllers\ActionHistoryController;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Middleware\CheckAfk;
use App\Http\Middleware\CheckHSE;
use App\Http\Middleware\CheckManajerSupervisorArea;
use App\Http\Middleware\CheckQSManajer;
use App\Models\Permit;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {


    Route::get('/user', [UserController::class, 'index'])
        ->name('users.index')
        ->middleware(CheckHSE::class)
    ;
    Route::get('/user/request', [UserRequestController::class, 'index'])
        ->name('requests.index')
        ->middleware(CheckHSE::class)
    ;
    Route::get('/permitList', [PermitController::class, 'index'])
        ->name('permits.index');

    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy')
        ->middleware(CheckHSE::class);
    Route::delete('/requests/{id}', [UserRequestController::class, 'destroy'])
        ->name('requests.destroy')
        ->middleware(CheckHSE::class);
    Route::post('/approve-request/{req_id}', [UserRequestController::class, 'approveRequest'])->middleware(CheckHSE::class);

    Route::post('/user', [UserController::class, 'store'])->name('userStore.store');

    Route::get('/welcome', [PermitController::class, 'Dashboard'])
        ->name('dashboard')
    ;

    Route::get('/dashboardDetail', [PermitController::class, 'DashboardDetail'])
        ->name('dashboardDetail')
    ;

    route::get('/AccessDenied', function () {
        return view('accessDenied');
    });

    route::get('/permitList/detail/{permit_id}', [PermitController::class, 'show'])->name('permit.show');
    route::get('/permitList/edit/{permit_id}', [PermitController::class, 'edit'])->name('permit.edit');

    Route::get('/user/edit/{id}', [UserController::class, 'edit'])
        ->name('user.edit')
        ->middleware(CheckHSE::class);
    Route::post('/user/edit/{id}/update', [UserController::class, 'update'])
        ->name('user.update')
        ->middleware(CheckHSE::class);


    route::get('/profile', function () {
        return view('accountSetting');
    })->middleware('auth');
    Route::post('/profile/update-password', [UserController::class, 'updatePassword'])->middleware('auth')->name('profile.updatePassword');

    Route::get('/on-progress', [PermitController::class, 'onProgress'])->name('permits.onProgress');

    Route::post('/permit/{permit_id}/{status}', [PermitController::class, 'updateStatus'])
        ->whereIn('status', ['approve', 'reject'])
        ->name('permit.updateStatus');

    route::get('/email', function () {
        return view('emails.permitSubmitted');
    });

    Route::get('/permitList/detail/{permit_id}/download', function ($permit_id) {
        $permits = Permit::findOrFail($permit_id);

        $pdf = Pdf::loadView('eptw', compact('permits'))->setPaper([0, 0, 1610, 1440]); // Blade untuk PDF
        return $pdf->download("E-PTW $permits->nama_kontraktor $permits->aktivitas $permits->tanggal_pekerjaan_mulai.pdf");
    })->name('permit.download');

    Route::delete('/permits/{id}', [PermitController::class, 'destroy'])
        ->name('permits.destroy')
        ->middleware(CheckHSE::class);

    Route::post('/update-permit/{id}', [PermitController::class, 'update'])->name('update-permit')
        ->middleware(CheckHSE::class);

    Route::get('/api/permits/active', function () {
        $today = now()->toDateString();

        // Ambil data pekerjaan yang sedang berlangsung
        $activeAreas = DB::table('permits')
            ->where('status_pekerjaan', 1)
            ->where('status_permit', 1)
            ->select('area', 'aktivitas', 'durasi_pekerjaan', 'nama_kontraktor')
            ->get();

        return response()->json($activeAreas);
    });

    Route::get('/maps/Pulogadung/Lantai1', function () {
        return view('maps1Pg');
    });

    Route::get('/maps/Pulogadung/Lantai2', function () {
        return view('maps2Pg');
    });

    Route::get('/maps/Pulogadung/Lantai3', function () {
        return view('maps3Pg');
    });

    Route::get('/maps/Pulogadung/Outdoor', function () {
        return view('mapsOutdoorPg');
    });

    Route::get('/maps/Cikarang/Lantai1', function () {
        return view('maps1Ckr');
    });

    Route::get('/maps/Cikarang/Lantai2', function () {
        return view('maps2Ckr');
    });

    Route::get('/maps/Cikarang/Lantai3', function () {
        return view('maps3Ckr');
    });

    Route::get('/maps/Cikarang/Lantai4', function () {
        return view('maps4Ckr');
    });

    Route::get('/maps/Cikarang/Outdoor', function () {
        return view('mapsOutdoorCkr');
    });

    Route::get('/history', [ActionHistoryController::class, 'index'])->name('history.index');

    Route::post('/refresh-status', [App\Http\Controllers\PermitController::class, 'refreshStatusPekerjaan'])->name('permits.refresh');

    Route::post('/permit/terminate/{id}', [PermitController::class, 'terminateWork'])->name('permit.terminate');

});

Route::get('/permit', [PermitController::class, 'create']);
Route::post('/permit', [PermitController::class, 'store'])->name('permit.store');

Route::get('/createAccount', [UserRequestController::class, 'create']);
Route::post('/createAccount', [UserRequestController::class, 'store'])->name('userRequest.store');

route::get('/success', function () {
    return view('reqAccountSuccess');
});

route::get('/failed', function () {
    return view('reqAccountFailed');
});

route::get('/waiting', function () {
    return view('reqAccountWaiting');
});
