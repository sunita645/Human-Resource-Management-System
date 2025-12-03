<?php

namespace App\Http\Controllers\Backend\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttendanceModel; // your actual model
use Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminAttendanceNotification;

class AttendanceController extends Controller
{
    public function index()
    {
        $employeeId = Auth::id();

        $attendances = AttendanceModel::where('employee_id', $employeeId)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('backend.employee.attendance.list', compact('attendances'));
    }

    // Employee marks their own attendance
    public function markAttendance(Request $request)
    {
        $user = Auth::user();
        $today = now()->format('Y-m-d');

        // Check if attendance already exists
        $existing = AttendanceModel::where('employee_id', $user->id)
                                   ->whereDate('attendance_date', $today)
                                   ->first();

        if ($existing) {
            return response()->json(['message' => 'Attendance already marked for today'], 400);
        }

        // Mark attendance
        $attendance = AttendanceModel::create([
            'employee_id' => $user->id,
            'attendance_date' => $today,
            'status' => 'Present',
        ]);

        // Notify admin
        $adminEmail = 'admin@example.com';
        Mail::to($adminEmail)->send(new AdminAttendanceNotification($user, 'Present'));

        return response()->json(['message' => 'Attendance marked successfully', 'attendance' => $attendance]);
    }

    // Check if attendance already marked today
    public function checkAttendance()
    {
        $user = Auth::user();
        $today = now()->format('Y-m-d');

        $marked = AttendanceModel::where('employee_id', $user->id)
                                 ->whereDate('attendance_date', $today)
                                 ->exists();

        return response()->json(['marked' => $marked]);
    }
}
