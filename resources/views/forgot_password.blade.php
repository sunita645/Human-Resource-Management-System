<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Human Resources | Forgot Password</title>
<link rel="icon" type="image/x-icon" href="{{url('public/backend/dist/img/AdminLTELogo.png')}}">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{url('public/backend/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{url('public/backendplugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url('public/backend/dist/css/adminlte.min.css')}}">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href=""><b>Human</b>Resources</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    @include('_message')
    <div class="card-body login-card-body">
      <p class="login-box-msg">Forgot Password</p>

     <form action="{{ url('forgot-password/post') }}" method="POST">
    {{ csrf_field() }}
    <div class="input-group mb-3">
        <input type="email" class="form-control" placeholder="Email" name="email">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-envelope"></span>
            </div>
        </div>
    </div>
    <span style="color:red;">{{ $errors->first('email') }}</span>

    <div class="row">
        <div class="col-4 offset-8">
            <button type="submit" class="btn btn-primary btn-block">Forgot</button>
        </div>
    </div>
</form>


   
      <!-- /.social-auth-links -->

      <p class="mb-1">
        <a href="{{url('/')}}">Sign Out</a>
      </p>
      <p class="mb-0">
        <a href="{{url('register')}}" class="text-center">Register a new membership</a>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{url('public/backend/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{url('public/backend/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{url('public/backend/dist/js/adminlte.min.js')}}"></script>
</body>
</html>
