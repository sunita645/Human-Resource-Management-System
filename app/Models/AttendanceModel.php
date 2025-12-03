<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceModel extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'employee_id',
        'attendance_date',
        'status',
        'check_in',
        'check_out',
        'remarks',
    ];

    // Relationship with User
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Get attendance records with optional filters
    public static function getRecord($request = null)
    {
        $query = self::with('employee')->orderBy('attendance_date', 'desc');

        if ($request) {
            if (!empty($request->employee_name)) {
                $query->whereHas('employee', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->employee_name . '%');
                });
            }

            if (!empty($request->status)) {
                $query->where('status', $request->status);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween('attendance_date', [$request->start_date, $request->end_date]);
            }
        }

        return $query->paginate(20);
    }
}
