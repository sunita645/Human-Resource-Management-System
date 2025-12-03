<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AttendanceModel;
use App\Models\InterviewModel;
use App\Models\JobsModel;
use App\Models\JobHistoryModel;
use App\Models\RegionsModel;
use App\Models\CountriesModel;
use App\Models\LocationsModel;
use App\Models\DepartmentsModel;
use App\Models\ManagerModel;
use App\Models\PayrollModel;
use App\Models\PositionModel;
use Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // -------------------------------------------------------
        // ADMIN / HR PANEL
        // -------------------------------------------------------
        if (Auth::user()->is_role == 1) {

            $data['getEmployeeCount'] = User::count();
            $data['getHRCount'] = User::where('is_role', 1)->count();
            $data['getEMPCount'] = User::where('is_role', 0)->count();

            $data['getTotalJobCount'] = JobsModel::count();
            $data['getJobHCount'] = JobHistoryModel::count();
            $data['getRegionsCount'] = RegionsModel::count();
            $data['TodayRegion'] = RegionsModel::whereDate('created_at', Carbon::today())->count();
            $data['YesterdayRegion'] = RegionsModel::whereDate('created_at', Carbon::yesterday())->count();
            $data['getCountriesCount'] = CountriesModel::count();
            $data['getlocationsCount'] = LocationsModel::count();
            $data['getdepartmentsCount'] = DepartmentsModel::count();
            $data['getmanagerCount'] = ManagerModel::count();
            $data['getpayrollCount'] = PayrollModel::count();
            $data['getpositionCount'] = PositionModel::count();

            // HR attendance summary
            $data['totalAttendance'] = AttendanceModel::count();
            $data['presentCount'] = AttendanceModel::where('status', 'Present')->count();
            $data['absentCount'] = AttendanceModel::where('status', 'Absent')->count();
            $data['leaveCount'] = AttendanceModel::where('status', 'Leave')->count();

            return view('backend.dashboard.list', $data);
        }

        // -------------------------------------------------------
        // EMPLOYEE PANEL
        // -------------------------------------------------------
        if (Auth::user()->is_role == 0) {

            $employeeId = Auth::id();

            // Total Attendance Count
            $data['totalAttendance'] = AttendanceModel::where('employee_id', $employeeId)->count();

            // Leaves Taken Count
            $data['leaveCount'] = AttendanceModel::where('employee_id', $employeeId)
                ->where('status', 'Leave')
                ->count();

            // Upcoming Interviews Count
            $data['scheduledInterviewCount'] = InterviewModel::where('employee_id', $employeeId)
                ->whereDate('interview_date', '>=', Carbon::today())
                ->count();

            // List of upcoming interviews (optional)
            $data['upcomingInterviews'] = InterviewModel::where('employee_id', $employeeId)
                ->whereDate('interview_date', '>=', Carbon::today())
                ->orderBy('interview_date', 'asc')
                ->get();

            return view('backend.employee.dashboard.list', $data);
        }
    }
}
