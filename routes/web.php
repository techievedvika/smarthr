<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Modules\CompanyDashboardController;
use App\Http\Controllers\Modules\EmployeeDashboardController;
use App\Http\Controllers\Modules\HrDashboardController;
use App\Http\Controllers\Modules\SuperAdminDashboardController;
use App\Http\Controllers\Modules\RoleController;
use App\Http\Controllers\Modules\DashboardController;
use App\Http\Controllers\Modules\EmployeeController;
use App\Http\Controllers\Modules\CompanySettingController;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/register', [HomeController::class, 'register'])->name('register');

Route::post('/admin_login', [AuthController::class, 'admin_login'])->middleware('throttle:10,1')->name('admin_login');
Route::post('/register_submit', [AuthController::class, 'register_submit'])->middleware('throttle:5,1')->name('register_submit');
Route::get('/verify-email/{token}', [AuthController::class, 'verify_email'])->name('verify_email');
Route::post('/resend-verification', [AuthController::class, 'resend_verification'])->middleware('throttle:3,1')->name('resend_verification');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('hrorbit.auth');

Route::get('/forgot-password', [AuthController::class, 'forgot_password'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'send_password_reset'])->middleware('throttle:3,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'reset_password'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'update_password'])->middleware('throttle:5,1')->name('password.update');

Route::get('/setup-password/{token}', [AuthController::class, 'setup_password'])->name('setup_password');
Route::post('/setup-password/{token}', [AuthController::class, 'setup_password_store'])->name('setup_password_store');


Route::middleware('hrorbit.auth')->prefix('modules')->group(function () {

     Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::redirect('/super-admin/dashboard', '/modules/dashboard')->name('superadmin.dashboard');
    Route::redirect('/company/dashboard', '/modules/dashboard')->name('company.dashboard');
    Route::redirect('/hr/dashboard', '/modules/dashboard')->name('hr.dashboard');
    Route::redirect('/employee/dashboard', '/modules/dashboard')->name('employee.dashboard');

    Route::middleware('permission:departments.view')->group(function () {
        Route::get('/departments', [EmployeeController::class, 'department'])->name('employee.department');
        Route::post('/departments/data', [EmployeeController::class, 'get_department_data'])->name('departments.data');
        Route::post('/departments/store', [EmployeeController::class, 'department_store'])->middleware('permission:departments.manage')->name('departments.store');
        Route::put('/departments/update/{id}', [EmployeeController::class, 'department_update'])->middleware('permission:departments.manage')->name('departments.update');
        Route::delete('/departments/delete/{id}', [EmployeeController::class, 'department_delete'])->middleware('permission:departments.manage')->name('departments.delete');
    });

    Route::middleware('permission:designations.view')->group(function () {
        Route::get('/designations', [EmployeeController::class, 'designation'])->name('employee.designation');
        Route::post('/designations/data', [EmployeeController::class, 'get_designation_data'])->name('designations.data');
        Route::post('/designations/store', [EmployeeController::class, 'designation_store'])->middleware('permission:designations.manage')->name('designations.store');
        Route::put('/designations/update/{id}', [EmployeeController::class, 'designation_update'])->middleware('permission:designations.manage')->name('designations.update');
        Route::delete('/designations/delete/{id}', [EmployeeController::class, 'designation_delete'])->middleware('permission:designations.manage')->name('designations.delete');
    });


    Route::get('/employee', [EmployeeController::class, 'employee'])->middleware('permission:employees.view_all')->name('employees.view_all');
    Route::post('/employees/data', [EmployeeController::class, 'get_employee_data'])->middleware('permission:employees.view_all')->name('employees.data');
    Route::get('/employees', [EmployeeController::class, 'employees'])->middleware('permission:employees.view_all')->name('employee.list');
    Route::post('/employees/store', [EmployeeController::class, 'employee_store'])->middleware('permission:employees.create')->name('employees.store');
    Route::put('/employees/update/{id}', [EmployeeController::class, 'employee_update'])->middleware('permission:employees.edit')->name('employees.update');
    Route::delete('/employees/delete/{id}', [EmployeeController::class, 'employee_delete'])->middleware('permission:employees.delete')->name('employees.delete');


});


    Route::middleware('hrorbit.auth')->controller(RoleController::class)->prefix('modules')->group(function () {

        Route::get('/role', 'role')->middleware('permission:company.roles.view')->name('role');
        Route::match(['get', 'post'], '/get_role_data', 'get_role_data')->middleware('permission:company.roles.view')->name('get_role_data');
        Route::post('/role_store', 'role_store')->middleware('permission:company.roles.create')->name('role_store');
        Route::post('/role_update', 'role_update')->middleware('permission:company.roles.edit')->name('role_update');
        Route::post('/role_status', 'role_status')->middleware('permission:company.roles.delete')->name('role_status');

        Route::middleware('permission:company.roles.permissions')->group(function () {
            Route::get('/role-permissions', 'role_permissions')->name('role_permissions');
            Route::post('/get_permission_data', 'get_permission_data')->name('get_permission_data');
            Route::post('/insert_role_permission', 'insert_role_permission')->name('insert_role_permission');
        });

        Route::middleware('permission:company.roles.manage')->group(function () {
            Route::get('/role-management', 'role_management')->name('role_management');
            Route::post('/get_role_management_data', 'get_role_management_data')->name('get_role_management_data');
            Route::post('/save_role_management', 'save_role_management')->name('save_role_management');
        });

        Route::middleware('permission:company.profile.manage')->controller(CompanySettingController::class)->prefix('company-settings')->group(function () {
            Route::get('/', 'company_settings')->name('company.settings');
            Route::put('/update', 'update_company_settings')->name('company.settings.update');
        });

    });