@extends('backend.layouts.app')
@section('content')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Employees</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Add</a></li>
              <li class="breadcrumb-item active">Employees</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Add Employees</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{url('admin/employees/add')}}" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="card-body">

                  <!-- Existing fields -->
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">First Name <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" value="{{old('name')}}" name="name" class="form-control" required placeholder="Enter First Name" >
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Last Name</label>
                    <div class="col-sm-10">
                      <input type="text" value="{{old('last_name')}}" name="last_name" class="form-control" placeholder="Enter Last Name" >
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Email ID <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="email" value="{{old('email')}}" name="email" class="form-control" required placeholder="Enter Email ID">
                      <span style="color:red">{{$errors->first('email')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Password <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="password" value="" name="password" class="form-control" required placeholder="Enter Password">
                      <span style="color:red">{{$errors->first('password')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Phone Number</label>
                    <div class="col-sm-10">
                      <input type="number" value="{{old('phone_number')}}" name="phone_number" class="form-control" placeholder="Enter Phone Number">
                      <span style="color:red">{{$errors->first('phone_number')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Profile Image</label>
                    <div class="col-sm-10">
                      <input type="file" name="profile_image" class="form-control">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Hire Date <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="date" value="{{old('hire_date')}}" name="hire_date" class="form-control" required placeholder="Enter Hire Date">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Job Title <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <select class="form-control" name="job_id" required>
                        <option value="">Select Job Title</option>
                        @foreach ($getJobs as $value_job)
                          <option value="{{$value_job->id}}">{{$value_job->job_title}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Salary <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="number" value="{{old('salary')}}" name="salary" class="form-control" required placeholder="Enter Salary">
                      <span style="color:red">{{$errors->first('salary')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Commission PCT <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <input type="number" value="{{old('commission_pct')}}" name="commission_pct" class="form-control" required placeholder="Enter Commission PCT">
                      <span style="color:red">{{$errors->first('commission_pct')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Manager Name <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <select class="form-control" name="manager_id" required>
                        <option value="">Select Manager Name</option>
                        @foreach ($getManager as $value_m)
                          <option value="{{$value_m->id}}">{{$value_m->manager_name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Department Name <span style="color:red;">*</span></label>
                    <div class="col-sm-10">
                      <select class="form-control" name="department_id" required>
                        <option value="">Select Department Title</option>
                        @foreach ($getDepartments as $value_d)
                          <option value="{{$value_d->id}}">{{$value_d->department_name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Position Name <span style="color:red">*</span></label>
                    <div class="col-sm-10">
                      <select class="form-control" name="position_id" required>
                        <option value="">Select Position Name</option>
                        @foreach ($getPosition as $value_p)
                          <option value="{{$value_p->id}}">{{$value_p->position_name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <!-- Admin-only fields start -->
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview Status</label>
                    <div class="col-sm-10">
                      <select name="interview" class="form-control">
                        <option value="0" {{ old('interview') == '0' ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ old('interview') == '1' ? 'selected' : '' }}>cancel</option>
                        <option value="2" {{ old('interview') == '2' ? 'selected' : '' }}>Completed</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview Location</label>
                    <div class="col-sm-10">
                      <input type="text" name="interview_location" value="{{ old('interview_location') }}" class="form-control" placeholder="Enter Interview Location">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview Time</label>
                    <div class="col-sm-10">
                      <input type="datetime-local" name="interview_time" value="{{ old('interview_time') }}" class="form-control">
                    </div>
                  </div>
                  <!-- Admin-only fields end -->

                </div>
                <div class="card-footer">
                  <a href="{{url('admin/employees')}}" class="btn btn-default">Back</a>
                  <button type="submit" class="btn btn-primary float-right">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
  <!-- /.content-wrapper -->
@endsection
