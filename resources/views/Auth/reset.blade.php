<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password</title>

   <!-- Google Font: Source Sans Pro -->
   <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('public/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ url('public/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('public/dist/css/adminlte.min.css') }}">
  <!-- page css -->
  <link rel="stylesheet" href="{{ url('public/dist/css/login.css') }}">
</head>
<body class="hold-transition login-page">
<img src="{{url('public/dist/img/clipart338511.png')}}">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="forget" class="h1" style="color: rgb(0, 149, 255);"><b>Reset Password</b></a>
    </div>
    <div class="card-body">
    @include('message')
      <!-- <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p> -->
      <form action="" method="post">
      {{csrf_field()}}
        <div class="input-group mb-3">
        <input type="password" class="form-control" placeholder="Password" id="passwordInput" name="password" required>
          <div class="input-group-append">
            <div class="input-group-text">
            <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
        <input type="password" class="form-control" placeholder="Comfirm Password" id="passwordInput" name="cpassword" required>
          <div class="input-group-append">
            <div class="input-group-text">
            <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Reset</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<script>// Place the script after the input element or within a `DOMContentLoaded` event listener
    document.addEventListener("DOMContentLoaded", () => {
      // Get the input element using its correct ID
      const emailInput = document.getElementById("emailInput");

      // Add event listeners
      emailInput.addEventListener("focus", () => {
        emailInput.style.border = "2px solid #467eb8";
      });

      emailInput.addEventListener("blur", () => {
        emailInput.style.border = ""; // Reset border on blur
      });
    });
</script>
<!-- jQuery -->
<script src="{{ url('public/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ url('public/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ url('public/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
