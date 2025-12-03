<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('public/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ url('public/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('public/dist/css/adminlte.css') }}">
  <!-- page css -->
  <link rel="stylesheet" href="{{ url('public/dist/css/login.css') }}">

</head>
<body class="hold-transition login-page" id="b1">
  <img src="{{url('public/dist/img/clipart338511.png')}}" class="img1">
    <div class="login-box">
      <!-- /.login-logo -->
      <div class="card card-outline card-primary">
        <div class="card-header text-center">
          <a href="#" class="h1" style="color: rgb(0, 149, 255);"><b>Login</b></a>
        </div>
        <div class="card-body" id="c1">
         
        <form action="{{url('login')}}" method="post">
            @include('message')
            {{csrf_field()}}
            <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" id="emailInput" name="email" required> 
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-envelope"></span>
                </div>
              </div>
            </div>
            <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" id="passwordInput" name="password" required>
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                </div>
              </div>
            </div>
            <div class="col-8">
                <div class="icheck-primary">
                  <input type="checkbox" id="remember" name="remember">
                  <label for="remember">
                    Remember Me
                  </label>
                </div>
            </div>
            <div class="row">          
              <div class="col-4 mr-3 mb-2 mt-2">
                <button type="submit" class="btn btn-primary btn-block mr-2">Sign In</button>
              </div>
              <!-- /.col -->
            </div>
          

            <!-- <div class="social-auth-links text-center mt-2 mb-3">
              <a href="#" class="btn btn-block btn-primary">
                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
              </a>
              <a href="#" class="btn btn-block btn-danger">
                <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
              </a>
            </div> -->
            <!-- /.social-auth-links -->

            <p class="mb-1">
              <a href="forget"class="text-center">Forgot password?</a>
            </p>
            <p class="mb-0">
              Create new account<a href="register.html" class="text-center"> <u>Register</u></a>
            </p>

          <!-- /.card-body -->
        </form>
      </div>
      <!-- /.card -->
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
    // Ensure this code is either placed after the input element or within a `DOMContentLoaded` event listener

    // Get the password input element
    const passwordInput = document.getElementById("passwordInput");

    // Add event listeners
    passwordInput.addEventListener("focus", () => {
      passwordInput.style.border = "2px solid #467eb8";
    });

    passwordInput.addEventListener("blur", () => {
      passwordInput.style.border = ""; // Reset border on blur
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
