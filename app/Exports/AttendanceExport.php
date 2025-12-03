<?php

namespace App\Exports;

use App\Models\AttendanceModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return AttendanceModel::with('employee')->get()->map(function($attendance) {
            return [
                'Employee Name' => $attendance->employee->name,
                'Date' => $attendance->attendance_date,
                'Status' => $attendance->status,
                'Check In' => $attendance->check_in,
                'Check Out' => $attendance->check_out,
            ];
        });
    }

    public function headings(): array
    {
        return ['Employee Name', 'Date', 'Status', 'Check In', 'Check Out'];
    }
}
