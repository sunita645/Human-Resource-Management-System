@extends('backend.layouts.app')
@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Add Attendance</h1></div>
        <div class="col-sm-6 text-right">
          <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Add Attendance</h3></div>

            <form method="POST" action="{{ route('admin.attendance.store') }}">
              @csrf
              <div class="card-body">

                {{-- Employee --}}
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Employee <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                    <select name="employee_id" class="form-control" required>
                      <option value="">Select Employee</option>
                      @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id')==$employee->id?'selected':'' }}>
                          {{ $employee->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>

                {{-- Date --}}
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Date <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                    <input type="date" name="attendance_date" class="form-control" value="{{ old('attendance_date') }}" required>
                  </div>
                </div>

                {{-- Status --}}
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Status <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                    <select name="status" class="form-control" required>
                      @php
                        $statuses = ['Present','Absent','Leave'];
                      @endphp
                      <option value="">Select Status</option>
                      @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ old('status')==$status?'selected':'' }}>
                          {{ $status }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                </div>

                {{-- Remarks --}}
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Remarks</label>
                  <div class="col-sm-10">
                    <textarea name="remarks" class="form-control" placeholder="Enter remarks">{{ old('remarks') }}</textarea>
                  </div>
                </div>

                {{-- Optional Check-in / Check-out --}}
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Check In</label>
                  <div class="col-sm-4">
                    <input type="time" name="check_in" class="form-control" value="{{ old('check_in') }}">
                  </div>
                  <label class="col-sm-2 col-form-label">Check Out</label>
                  <div class="col-sm-4">
                    <input type="time" name="check_out" class="form-control" value="{{ old('check_out') }}">
                  </div>
                </div>

              </div>

              <div class="card-footer">
                <button type="submit" class="btn btn-primary float-right">Save Attendance</button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
