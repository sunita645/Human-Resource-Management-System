<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;

class InterviewController extends Controller
{
    public function interview()
    {
        // Logged-in employee details
        $getRecord = User::find(Auth::id());

        return view('backend.employee.interview.list', compact('getRecord'));
    }
}
