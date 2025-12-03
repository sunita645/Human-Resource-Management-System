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
              <li class="breadcrumb-item"><a href="#">Edit</a></li>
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
                <h3 class="card-title">Edit Employees</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{url('admin/employees/edit/'.$getRecord->id)}}" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">First Name <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="text" value="{{$getRecord->name}}" name="name" class="form-control" required placeholder="Enter First Name" >
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Last Name <span style="color:red;"></span>
                    </label>
                    <div class="col-sm-10">
                      <input type="text" value="{{$getRecord->last_name}}" name="last_name" class="form-control"  placeholder="Enter Last Name" >
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Email ID <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="email" value="{{$getRecord->email}}" name="email" class="form-control" required placeholder="Enter Email ID" >
                      <span style="color:red">{{$errors->first('email')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Password <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="password" value="" name="password" class="form-control" placeholder="Enter Password" >
                      <span style="color:red">{{$errors->first('password')}}</span>
                      (Leave blank if you are not changing the password)
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Phone Number <span style="color:red;"></span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->phone_number}}" name="phone_number" class="form-control"  placeholder="Enter Phone Number">
                      <span style="color:red">{{$errors->first('phone_number')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Profile Image <span style="color:red;"></span>
                    </label>
                    <div class="col-sm-10">
                      <input type="file" name="profile_image" class="form-control">
                      @if (!empty($getRecord->profile_image) && file_exists('upload/'.$getRecord->profile_image))
                         <img src="{{url('upload/'.$getRecord->profile_image)}}" style="height:80px; width:80px;">
                      @endif
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Hire Date <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="date" value="{{$getRecord->hire_date}}" name="hire_date" class="form-control" required placeholder="Enter Hire Date" >
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Job Title <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <select class="form-control" name="job_id" required>
                       @foreach ($getJobs as $value_job)
                          <option {{($value_job->id == $getRecord->job_id) ? 'selected' : ''}} value="{{$value_job->id}}">{{$value_job->job_title}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Salary <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->salary}}" name="salary" class="form-control" required placeholder="Enter Salary">
                      <span style="color:red">{{$errors->first('salary')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Commission PCT <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->commission_pct }}" name="commission_pct" class="form-control" required placeholder="Enter Commission PCT ">
                      <span style="color:red">{{$errors->first('commission_pct')}}</span>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Manager Name <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <select class="form-control" name="manager_id" required>
                        <option value="">Select Manager Name</option>
                        @foreach ($getManager as $value_m)
                          <option {{($value_m->id == $getRecord->manager_id) ? 'selected' : ''}} value="{{$value_m->id}}">{{$value_m->manager_name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable"> Department Name <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <select class="form-control" name="department_id" required>
                        <option value="">Select Department Title</option>
                        @foreach ($getDepartments as $value_d)
                          <option {{($value_d->id == $getRecord->department_id) ? 'selected' : ''}} value="{{$value_d->id}}">{{$value_d->department_name}}</option>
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
                            <option {{($value_p->id == $getRecord->position_id) ? 'selected' : ''}} value="{{$value_p->id}}">{{$value_p->position_name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <!-- Interview Status -->
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview<span style="color:red">*</span></label>
                    <div class="col-sm-10">
                      <select class="form-control" name="interview" required>
                        <option value="">Select Interview</option>
                        <option {{($getRecord->interview == '0')? 'selected':''}} value="0">Cancel</option>
                        <option {{($getRecord->interview == '1')? 'selected':''}} value="1">Pending</option>
                        <option {{($getRecord->interview == '2')? 'selected':''}} value="2">Completed</option>
                      </select>
                    </div>
                  </div>

                  <!-- Admin-only fields -->
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview Location</label>
                    <div class="col-sm-10">
                      <input type="text" name="interview_location" value="{{ old('interview_location', $getRecord->interview_location) }}" class="form-control" placeholder="Enter Interview Location">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Interview Time</label>
                    <div class="col-sm-10">
                      <input type="datetime-local" name="interview_time" value="{{ old('interview_time', $getRecord->interview_time ? date('Y-m-d\TH:i', strtotime($getRecord->interview_time)) : '') }}" class="form-control">
                    </div>
                  </div>

                </div>
                <div class="card-footer">
                  <a href="{{url('admin/employees')}}" class="btn btn-default">Back</a>
                  <button type="submit" class="btn btn-primary float-right">Update</button>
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
