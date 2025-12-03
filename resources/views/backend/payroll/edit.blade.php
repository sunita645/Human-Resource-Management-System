 @extends('backend.layouts.app')
@section('content')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Pay Roll</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Edit</a></li>
              <li class="breadcrumb-item active">Pay Roll</li>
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
                <h3 class="card-title">Edit Pay Roll</h3>
              </div>

               <form class="form-horizontal" method="post" accept="{{url('admin/payroll/edit/'.$getRecord->id)}}" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="card-body">

                     <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Employee Name <span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                        <select class="form-control" name="employee_id">
                            <option value="">Select Employees Name</option>
                          @foreach ($getEmployee as $value_employee)
                          <option {{($value_employee->id == $getRecord->employee_id) ? 'selected': ''}} value="{{$value_employee->id}}">{{$value_employee->name}}</option>
                              
                          @endforeach
                        </select>
                    </div>
                  </div>


                   <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Number Of Day Work<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                    <input type="number" value="{{$getRecord->number_of_day_work}}" name="number_of_day_work" class="form-control" required placeholder="Enter Number Of Day Work">
                    </div>
                  </div>

                   <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Bonus<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->bonus}}" name="bonus" class="form-control" required placeholder="Enter Bonus">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Overtime<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->overtime}}" name="overtime" class="form-control" required placeholder="Enter Overtime">
                    </div>
                  </div>

                   <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Gross Salary<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->gross_salary}}" name="gross_salary" class="form-control" required placeholder="Enter Gross Salary">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Cash Advance<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->cash_advance}}" name="cash_advance" class="form-control" required placeholder="Enter Cash Advance">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Late Hours<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->late_hours}}" name="late_hours" class="form-control" required placeholder="Enter Late Hours">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Absent Days<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->absent_days}}" name="absent_days" class="form-control" required placeholder="Enter Absent Days">
                    </div>
                  </div>

                   <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">SSS contribution<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="text" value="{{$getRecord->sss_contribution}}" name="sss_contribution" class="form-control" required placeholder="Enter SSS contribution">
                    </div>
                  </div>

                   <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Philhealth<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="text" value="{{$getRecord->philhealth}}" name="philhealth" class="form-control" required placeholder="Enter philhealth">
                    </div>
                  </div>

                    <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Total Deductions<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="text" value="{{$getRecord->total_deductions}}" name="total_deductions" class="form-control" required placeholder="Enter Total Deductions">
                    </div>
                  </div>

                  
                    <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Netpay<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->netpay}}" name="netpay" class="form-control" required placeholder="Enter Netpay">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-2 col-form-lable">Payroll Monthly<span style="color:red;">*</span>
                    </label>
                    <div class="col-sm-10">
                      <input type="number" value="{{$getRecord->payroll_monthly}}" name="payroll_monthly" class="form-control" required placeholder="Enter Payroll Monthly">
                    </div>
                  </div>


                </div>

                  <div class="card-footer">

                  <a href="{{url('admin/payroll')}}" class="btn btn-default">Back</a>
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