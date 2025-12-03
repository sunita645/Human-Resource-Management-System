<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttendanceModel;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $attendances = AttendanceModel::getRecord($request);
        return view('backend.attendance.list', compact('attendances'));
    }

    public function add()
    {
        $employees = User::where('is_role', 0)->get();
        return view('backend.attendance.add', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Leave',
        ]);

        AttendanceModel::updateOrCreate(
            [
                'employee_id' => $request->employee_id,
                'attendance_date' => $request->attendance_date,
            ],
            [
                'status' => ucfirst(strtolower($request->status)),
                'check_in' => $request->check_in ?? null,
                'check_out' => $request->check_out ?? null,
                'remarks' => $request->remarks ?? null,
            ]
        );

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance saved successfully.');
    }

    public function edit($id)
    {
        $attendance = AttendanceModel::findOrFail($id);
        $employees = User::where('is_role', 0)->get();
        return view('backend.attendance.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, $id)
    {
        $attendance = AttendanceModel::findOrFail($id);

        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Leave',
        ]);

        $attendance->update([
            'employee_id' => $request->employee_id,
            'attendance_date' => $request->attendance_date,
            'status' => ucfirst(strtolower($request->status)),
            'check_in' => $request->check_in ?? null,
            'check_out' => $request->check_out ?? null,
            'remarks' => $request->remarks ?? null,
        ]);

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance updated successfully.');
    }

    public function delete($id)
    {
        $attendance = AttendanceModel::findOrFail($id);
        $attendance->delete();

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new AttendanceExport, 'Attendance.xlsx');
    }
}
