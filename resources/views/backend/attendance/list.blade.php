@extends('backend.layouts.app')
@section('content')

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Attendance</h1>
                </div>

                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.attendance.export') }}" class="btn btn-success">Excel Export</a>
                    <a href="{{ route('admin.attendance.add') }}" class="btn btn-primary">Add Attendance</a>
                </div>

            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            {{-- Search Box --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Search Attendance</h3>
                </div>

                <form action="" method="get">
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-md-3">
                                <label>Employee Name</label>
                                <input type="text" name="employee_name" class="form-control"
                                    value="{{ Request()->employee_name }}" placeholder="Employee Name">
                            </div>

                            <div class="form-group col-md-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="Present" {{ Request()->status=='Present' ? 'selected' : '' }}>Present</option>
                                    <option value="Absent" {{ Request()->status=='Absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="Leave"  {{ Request()->status=='Leave'  ? 'selected' : '' }}>Leave</option>
                                </select>
                            </div>

                            <div class="form-group col-md-3">
                                <label>Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ Request()->start_date }}">
                            </div>

                            <div class="form-group col-md-3">
                                <label>End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ Request()->end_date }}">
                            </div>

                            <div class="form-group col-md-2 mt-4">
                                <button class="btn btn-primary" type="submit">Search</button>
                                <a href="{{ url('admin/attendance') }}" class="btn btn-success">Reset</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
            {{-- End Search Box --}}

            @include('_message')

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Attendance List</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($attendances as $value)

                                @php
                                    // Detect the correct class based on Bootstrap version
                                    $isBootstrap5 = class_exists('Illuminate\\Support\\Str') ? true : false;

                                    $colorMap = [
                                        'Present' => $isBootstrap5 ? 'bg-success' : 'badge-success',
                                        'Absent'  => $isBootstrap5 ? 'bg-danger'  : 'badge-danger',
                                        'Leave'   => $isBootstrap5 ? 'bg-warning' : 'badge-warning',
                                    ];
                                @endphp

                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td>{{ $value->employee->name ?? 'N/A' }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->attendance_date)) }}</td>

                                    <td>
                                        <span class="badge {{ $colorMap[$value->status] ?? 'bg-secondary' }}">
                                            {{ $value->status }}
                                        </span>
                                    </td>

                                    <td>{{ $value->check_in ?? '-' }}</td>
                                    <td>{{ $value->check_out ?? '-' }}</td>
                                    <td>{{ $value->remarks ?? '-' }}</td>

                                    <td>
                                        <a href="{{ url('admin/attendance/edit/'.$value->id) }}"
                                            class="btn btn-primary">Edit</a>

                                        <a href="{{ url('admin/attendance/delete/'.$value->id) }}"
                                            class="btn btn-danger"
                                            onclick="return confirm('Are you sure want to delete?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center">No Records Found</td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                    <div class="p-3" style="float: right;">
                        {!! $attendances->appends(request()->except('page'))->links() !!}
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
