<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\JobsModel;
use App\Models\ManagerModel;
use App\Models\DepartmentsModel;
use App\Models\PositionModel;

use Str;
use Hash;
use Mail;
use App\Mail\EmployeesNewCreateMail;

class EmployeesController extends Controller
{
    public function index(Request $request)
    {
        $data['getRecord'] = User::getRecord();
        return view('backend.employees.list', $data);
    }

    public function add(Request $request)
    {
        $data['getPosition'] = PositionModel::all();
        $data['getDepartments'] = DepartmentsModel::all();
        $data['getManager'] = ManagerModel::all();
        $data['getJobs'] = JobsModel::all();
        return view('backend.employees.add', $data);
    }

    public function add_post(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'password' => 'required',
            'email' => 'required|unique:users',
            'hire_date' => 'required',
            'job_id' => 'required',
            'salary' => 'required',
            'commission_pct' => 'required',
            'manager_id' => 'required',
            'department_id' => 'required',
            'interview_location' => 'nullable|string',
            'interview_time' => 'nullable|date',
            'interview_status' => 'nullable|in:0,1,2',
        ]);

        $user = new User;
        $user->name = trim($request->name);
        $user->last_name = trim($request->last_name);
        $user->email = trim($request->email);
        $user->phone_number = trim($request->phone_number);
        $user->hire_date = trim($request->hire_date);
        $user->job_id = trim($request->job_id);
        $user->salary = trim($request->salary);
        $user->commission_pct = trim($request->commission_pct);
        $user->manager_id = trim($request->manager_id);
        $user->department_id = trim($request->department_id);
        $user->position_id = trim($request->position_id);
        $user->is_role = 0; // 0 = Employees

        // Admin-only fields
        $user->interview_location = $request->interview_location;
        $user->interview_time = $request->interview_time;
        $user->interview_status = $request->interview_status ?? 1;

        // Password
        $random_password = $request->password;
        $user->password = Hash::make($random_password);

        // Profile Image
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = Str::random(30) . '.' . $file->getClientOriginalExtension();
            $file->move('upload/', $filename);
            $user->profile_image = $filename;
        }

        $user->save();
        $user->random_password = $random_password;

        // Send email
        Mail::to($user->email)->send(new EmployeesNewCreateMail($user));

        return redirect('admin/employees')->with('success', 'Employee successfully registered.');
    }

    public function view($id)
    {
        $data['getRecord'] = User::find($id);
        return view('backend.employees.view', $data);
    }

    public function edit($id)
    {
        $data['getPosition'] = PositionModel::all();
        $data['getDepartments'] = DepartmentsModel::all();
        $data['getManager'] = ManagerModel::all();
        $data['getJobs'] = JobsModel::all();
        $data['getRecord'] = User::find($id);
        return view('backend.employees.edit', $data);
    }

    public function edit_update($id, Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|unique:users,email,' . $id,
            'interview_status' => 'nullable|in:0,1,2',
        ]);

        $user = User::find($id);
        $user->name = trim($request->name);
        $user->last_name = trim($request->last_name);
        $user->email = trim($request->email);
        $user->phone_number = trim($request->phone_number);
        $user->hire_date = trim($request->hire_date);
        $user->job_id = trim($request->job_id);
        $user->salary = trim($request->salary);
        $user->commission_pct = trim($request->commission_pct);
        $user->manager_id = trim($request->manager_id);
        $user->department_id = trim($request->department_id);
        $user->position_id = trim($request->position_id);
        $user->is_role = 0; // 0 = Employees

        // Admin-only fields
        $user->interview_location = $request->interview_location;
        $user->interview_time = $request->interview_time;
        $user->interview_status = $request->interview_status ?? $user->interview_status;

        // Password
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        // Profile Image
        if ($request->hasFile('profile_image')) {
            if (!empty($user->profile_image) && file_exists('upload/' . $user->profile_image)) {
                unlink('upload/' . $user->profile_image);
            }
            $file = $request->file('profile_image');
            $filename = Str::random(30) . '.' . $file->getClientOriginalExtension();
            $file->move('upload/', $filename);
            $user->profile_image = $filename;
        }
        $user->save();

        return redirect('admin/employees')->with('success', 'Employee successfully updated.');
    }

    public function delete($id)
    {
        $recordDelete = User::find($id);
        $recordDelete->delete();
        return redirect()->back()->with('error', 'Record successfully deleted');
    }
}
