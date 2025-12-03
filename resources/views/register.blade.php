<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Human Resources | Register</title>
<link rel="icon" type="image/x-icon" href="{{url('public/backend/dist/img/AdminLTELogo.png')}}">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('public/backend/dist/css/adminlte.min.css') }}">

  <style>
    .form-control::placeholder {
      color: #999;
      font-weight: 300;
    }
    .toggle-password {
      cursor: pointer;
    }
    .duplicate_message, .error-text {
      color: red;
      font-size: 0.9em;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Human</b>Resources</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Register</p>

      <form action="{{ url('register_post') }}" method="post">
        @csrf

        <!-- Name -->
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Name" name="name" value="{{ old('name') }}" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <span class="error-text">{{ $errors->first('name') }}</span>

        <!-- Email -->
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}" onblur="duplicateEmail(this)" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
          </div>
        </div>
        <span class="duplicate_message"></span>
        <span class="error-text">{{ $errors->first('email') }}</span>

        <!-- Password -->
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-eye toggle-password" onclick="togglePassword('password')"></span>
            </div>
          </div>
        </div>
        <span class="error-text">{{ $errors->first('password') }}</span>

        <!-- Confirm Password -->
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Confirm Password" name="confirm_password" id="confirm_password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password')"></span>
            </div>
          </div>
        </div>
        <span class="error-text">{{ $errors->first('confirm_password') }}</span>

        <!-- Submit -->
        <div class="row">
          <div class="col-4 ml-auto">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </div>
        </div>
      </form>

      <p class="mt-3 mb-1"><a href="{{ url('forgot-password') }}">I forgot my password</a></p>
      <p class="mb-0"><a href="{{ url('/') }}" class="text-center">Sign In</a></p>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="{{ url('public/backend/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ url('public/backend/dist/js/adminlte.min.js') }}"></script>

<script>
  function togglePassword(id) {
    var field = document.getElementById(id);
    if (field.type === "password") {
      field.type = "text";
    } else {
      field.type = "password";
    }
  }

  function duplicateEmail(element) {
    var email = $(element).val();
    $.ajax({
      type: "POST",
      url: '{{ url("checkemail") }}',
      data: {
        email: email,
        _token: '{{ csrf_token() }}'
      },
      dataType: "json",
      success: function (res) {
        if (res.exists) {
          $('.duplicate_message').html("That email is already taken. Try another.");
        } else {
          $('.duplicate_message').html("");
        }
      }
    });
  }
</script>
</body>
</html>
