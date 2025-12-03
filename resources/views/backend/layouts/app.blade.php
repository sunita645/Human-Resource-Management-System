<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HR | Dashboard</title>

  <link rel="icon" type="image/x-icon" href="{{ url('public/backend/dist/img/AdminLTELogo.png') }}">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/fontawesome-free/css/all.min.css') }}">

  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">

  <!-- iCheck -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">

  <!-- JQVMap -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/jqvmap/jqvmap.min.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('public/backend/dist/css/adminlte.min.css') }}">

  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

  <!-- Daterangepicker -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/daterangepicker/daterangepicker.css') }}">

  <!-- Summernote -->
  <link rel="stylesheet" href="{{ url('public/backend/plugins/summernote/summernote-bs4.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('backend.layouts._sidebar')

    @yield('content')

    @include('backend.layouts._footer')

</div>

<!-- Scripts -->
<script src="{{ url('public/backend/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{ url('public/backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/sparklines/sparkline.js') }}"></script>
<script src="{{ url('public/backend/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ url('public/backend/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/moment/moment.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ url('public/backend/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ url('public/backend/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ url('public/backend/dist/js/adminlte.js') }}"></script>
<script src="{{ url('public/backend/dist/js/pages/dashboard.js') }}"></script>

@yield('script')

</body>
</html>
