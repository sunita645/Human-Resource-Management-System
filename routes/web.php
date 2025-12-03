<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\{
    DashboardController,
    EmployeesController,
    JobsController,
    JobHistoryController,
    JobGradesController,
    AttendanceController,
    RegionsController,
    CountriesController,
    LocationController,
    DepartmentsController,
    ManagerController,
    MyAccountController,
    PayrollController,
    PositionController,
    InterviewController
};

// Auth Routes
Route::get('/',[AuthController::class,'index']);
Route::get('register',[AuthController::class,'register']);
Route::post('register_post',[AuthController::class,'register_post']);
Route::post('login_post',[AuthController::class,'login_post']);
Route::get('forgot-password',[AuthController::class,'forgot_password']);
Route::post('forgot-password/post',[AuthController::class,'forgot_password_post']);
Route::post('checkemail',[AuthController::class,'checkemail']);
Route::get('logout',[AuthController::class,'logout']);

// Admin Routes
Route::group(['middleware'=>'admin'],function(){

    Route::get('admin/dashboard',[DashboardController::class,'dashboard']);

    // Employees
    Route::get('admin/employees',[EmployeesController::class,'index']);
    Route::get('admin/employees/add',[EmployeesController::class,'add']);
    Route::post('admin/employees/add',[EmployeesController::class,'add_post']);
    Route::get('admin/employees/view/{id}',[EmployeesController::class,'view']);
    Route::get('admin/employees/edit/{id}',[EmployeesController::class,'edit']);
    Route::post('admin/employees/edit/{id}',[EmployeesController::class,'edit_update']);
    Route::get('admin/employees/delete/{id}',[EmployeesController::class,'delete']);
    Route::get('admin/employees/image_delete/{id}',[EmployeesController::class,'image_delete']);

    // Jobs
    Route::get('admin/jobs',[JobsController::class,'index']);
    Route::get('admin/jobs/add',[JobsController::class,'add']);
    Route::post('admin/jobs/add',[JobsController::class,'add_post']);
    Route::get('admin/jobs/view/{id}',[JobsController::class,'view']);
    Route::get('admin/jobs/edit/{id}',[JobsController::class,'edit']);
    Route::post('admin/jobs/edit/{id}',[JobsController::class,'edit_update']);
    Route::get('admin/jobs/delete/{id}',[JobsController::class,'delete']);
    Route::get('admin/jobs_export',[JobsController::class,'jobs_export']);

    // Job History
    Route::get('admin/job_history',[JobHistoryController::class,'index']);
    Route::get('admin/job_history/add',[JobHistoryController::class,'add']);
    Route::post('admin/job_history/add',[JobHistoryController::class,'add_post']);
    Route::get('admin/job_history/edit/{id}',[JobHistoryController::class,'edit']);
    Route::post('admin/job_history/edit/{id}',[JobHistoryController::class,'edit_update']);
    Route::get('admin/job_history/delete/{id}',[JobHistoryController::class,'delete']);
    Route::get('admin/job_history_export',[JobHistoryController::class,'job_history_export']);

    // Job Grades
    Route::get('admin/job_grades',[JobGradesController::class,'index']);
    Route::get('admin/job_grades/add',[JobGradesController::class,'add']);
    Route::post('admin/job_grades/add',[JobGradesController::class,'add_post']);
    Route::get('admin/job_grades/edit/{id}',[JobGradesController::class,'edit']);
    Route::post('admin/job_grades/edit/{id}',[JobGradesController::class,'edit_update']);
    Route::get('admin/job_grades/delete/{id}',[JobGradesController::class,'delete']);

    // Attendance
    Route::get('admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance.index');
Route::get('admin/attendance/add', [AttendanceController::class, 'add'])->name('admin.attendance.add');
Route::post('admin/attendance/store', [AttendanceController::class, 'store'])->name('admin.attendance.store');
Route::get('admin/attendance/edit/{id}', [AttendanceController::class, 'edit'])->name('admin.attendance.edit');
Route::post('admin/attendance/update/{id}', [AttendanceController::class, 'update'])->name('admin.attendance.update');
Route::get('admin/attendance/delete/{id}', [AttendanceController::class, 'delete'])->name('admin.attendance.delete');
Route::get('admin/attendance/export', [AttendanceController::class, 'export'])->name('admin.attendance.export');


    // Regions
    Route::get('admin/regions',[RegionsController::class,'index']);
    Route::get('admin/regions/add',[RegionsController::class,'add']);
    Route::post('admin/regions/add',[RegionsController::class,'add_post']);
    Route::get('admin/regions/edit/{id}',[RegionsController::class,'edit']);
    Route::post('admin/regions/edit/{id}',[RegionsController::class,'update_edit']);
    Route::get('admin/regions/delete/{id}',[RegionsController::class,'delete']);

    // Countries
    Route::get('admin/countries',[CountriesController::class,'index']);
    Route::get('admin/countries/add',[CountriesController::class,'add']);
    Route::post('admin/countries/add',[CountriesController::class,'add_post']);
    Route::get('admin/countries/edit/{id}',[CountriesController::class,'edit']);
    Route::post('admin/countries/edit/{id}',[CountriesController::class,'edit_update']);
    Route::get('admin/countries/delete/{id}',[CountriesController::class,'delete']);
    Route::get('admin/countries_export',[CountriesController::class,'countries_export']);

    // Locations
    Route::get('admin/locations',[LocationController::class,'index']);
    Route::get('admin/locations/add',[LocationController::class,'add']);
    Route::post('admin/locations/add',[LocationController::class,'add_post']);
    Route::get('admin/locations/edit/{id}',[LocationController::class,'edit']);
    Route::post('admin/locations/edit/{id}',[LocationController::class,'edit_update']);
    Route::get('admin/locations/delete/{id}',[LocationController::class,'delete']);
    Route::get('admin/locations_export',[LocationController::class,'locations_export']);

    // Departments
    Route::get('admin/departments',[DepartmentsController::class,'index']);
    Route::get('admin/departments/add',[DepartmentsController::class,'add']);
    Route::post('admin/departments/add',[DepartmentsController::class,'add_post']);
    Route::get('admin/departments/edit/{id}',[DepartmentsController::class,'edit']);
    Route::post('admin/departments/edit/{id}',[DepartmentsController::class,'edit_update']);
    Route::get('admin/departments/delete/{id}',[DepartmentsController::class,'delete']);
    Route::get('admin/departments_export',[DepartmentsController::class,'departments_export']);

    // Manager
    Route::get('admin/manager',[ManagerController::class,'index']);
    Route::get('admin/manager/add',[ManagerController::class,'add']);
    Route::post('admin/manager/add',[ManagerController::class,'add_post']);
    Route::get('admin/manager/edit/{id}',[ManagerController::class,'edit']);
    Route::post('admin/manager/edit/{id}',[ManagerController::class,'edit_update']);
    Route::get('admin/manager/delete/{id}',[ManagerController::class,'delete']);
    Route::get('admin/manager_export',[ManagerController::class,'manager_export']);

    // My Account
    Route::get('admin/my_account',[MyAccountController::class,'my_account']);
    Route::post('admin/my_account/update',[MyAccountController::class,'edit_update']);

    // Payroll
    Route::get('admin/payroll',[PayrollController::class,'index']);
    Route::get('admin/payroll/add',[PayrollController::class,'add']);
    Route::post('admin/payroll/add',[PayrollController::class,'insert_add']);
    Route::get('admin/payroll/view/{id}',[PayrollController::class,'view']);
    Route::get('admin/payroll/edit/{id}',[PayrollController::class,'edit']);
    Route::post('admin/payroll/edit/{id}',[PayrollController::class,'update']);
    Route::get('admin/payroll/delete/{id}',[PayrollController::class,'delete']);
    Route::get('admin/payroll_export',[PayrollController::class,'payroll_export']);

    // Positions
    Route::get('admin/position',[PositionController::class,'index']);
    Route::get('admin/position/add',[PositionController::class,'add']);
    Route::post('admin/position/add',[PositionController::class,'insert_add']);
    Route::get('admin/position/edit/{id}',[PositionController::class,'edit']);
    Route::post('admin/position/edit/{id}',[PositionController::class,'edit_update']);
    Route::get('admin/position/delete/{id}',[PositionController::class,'delete']);
    Route::get('admin/position_export',[PositionController::class,'Position_export']);

    Route::get('employee/interview', [InterviewController::class, 'index'])->name('employee.interview.index');
Route::post('employee/interview/update/{id}', [InterviewController::class, 'update'])->name('employee.interview.update');
});



// Employee Routes
Route::group(['middleware'=> 'employee'],function(){
    Route::get('employee/dashboard',[DashboardController::class,'dashboard']);
    Route::get('employee/my_account',[MyAccountController::class,'employee_my_account']);
    Route::post('employee/my_account/update',[MyAccountController::class,'employee_my_account_update']);
    Route::get('employee/interview',[InterviewController::class,'interview']);
    // Employee Attendance Panel
   // Route::get('employee/attendance', [AttendanceController::class, 'employeeIndex']);

});

use App\Http\Controllers\Backend\Employee\AttendanceController as EmployeeAttendanceController;

Route::middleware(['auth', 'employee'])->group(function () {

    // View attendance page
    Route::get('/employee/attendance', [EmployeeAttendanceController::class, 'index'])
        ->name('employee.attendance');

    // Check if attendance is marked today
    Route::get('/employee/attendance/check', [EmployeeAttendanceController::class, 'checkAttendance'])
        ->name('attendance.check');

    // Mark attendance
    Route::post('/employee/attendance/mark', [EmployeeAttendanceController::class, 'markAttendance'])
        ->name('attendance.mark');

});

