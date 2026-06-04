<?php
session_start(); // Start the session
include 'connection.php';

$data = mysqli_query($con, "SELECT * FROM tb_admin");
$rowCount = mysqli_num_rows($data);


if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $result = mysqli_query($con, "SELECT * FROM tb_admin WHERE username='$username'");
  $cek = mysqli_num_rows($result);
  list(, $u, $p) = mysqli_fetch_array($result);

  if ($cek != 0 && $password == $p) { // Assuming plain text for demonstration; use password_verify() if hashed
    $_SESSION['username'] = $u;
    $_SESSION['status'] = 'login';
    $_SESSION['login_success'] = true; // Set session variable for successful login SweetAlert
    header('Location: ' . $_SERVER['PHP_SELF']); // Reload to trigger SweetAlert
    exit;
  } else {
    $_SESSION['login_error'] = true; // Set session variable for failed login SweetAlert
    header('Location: ' . $_SERVER['PHP_SELF']); // Reload to trigger SweetAlert
    exit;
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <title>
    Argon Dashboard 3 by Creative Tim
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="">


  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class="card-header pb-0 text-start">
                  <h4 class="font-weight-bolder">Sign In</h4>
                  <p class="mb-0">Enter your email and password to sign in</p>
                </div>
                <div class="card-body">
                  <form class="user" method="post">
                    <div class="mb-3">
                      <input type="username" name="username" class="form-control form-control-user"
                        placeholder="Username..">
                    </div>
                    <div class="mb-3">
                      <input type="password" name="password" class="form-control form-control-user"
                        placeholder="Password...">
                    </div>
                    <div class="text-center">
                      <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" name="login">Sign
                        in</button>
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                  <p class="mb-4 text-sm mx-auto">
                    Jika tidak punya minta Admin Untuk menambahkan
                  </p>
                </div>
              </div>
            </div>

            <div
              class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div
                class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signin-ill.jpg');
          background-size: cover;">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative">"Attention is the new currency"</h4>
                <p class="text-white position-relative">The more effortless the writing looks, the more effort the
                  writer actually put into the process.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php if (isset($_SESSION['login_success'])): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Login Successful!',
        text: 'Redirecting to the dashboard...',
        showConfirmButton: false,
        timer: 2000
      }).then(() => {
        window.location.href = 'admin/?page=dashboard';
      });
    </script>
    <?php unset($_SESSION['login_success']); // Clear session variable after showing alert ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['login_error'])): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Login Failed!',
        text: 'Incorrect username or password. Please try again.',
        showConfirmButton: true
      });
    </script>
    <?php unset($_SESSION['login_error']); // Clear session variable after showing alert ?>
  <?php endif; ?>

  <!--   Core JS Files   -->
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
</body>