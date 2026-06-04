<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <title>
    Magang
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .background-container {
      background-image: url('https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/Coat_of_arms_of_South_Kalimantan.svg/1200px-Coat_of_arms_of_South_Kalimantan.svg.png');
      background-size: 50%;
      /* Mengurangi ukuran logo */
      background-repeat: no-repeat;
      /* Menghindari pengulangan gambar */
      background-position: center;
      /* Memusatkan gambar */
      padding: 20px;
      /* Menambahkan jarak ke tepi layer */
      height: 100%;
      /* Menyesuaikan tinggi layer */
    }
  </style>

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
                  <h4 class="font-weight-bolder">Login</h4>
                  <p class="mb-0">Masukkan Username dan Password Anda</p>
                </div>
                <div class="card-body">
                  @if($errors->any())
            <div class="text-danger" role="alert">
            {{ $errors->first() }}
            </div>
          @endif
                  <form action="/login" method="post">
                    @csrf
                    <div class="mb-3">
                      <input type="username" name="username" class="form-control form-control-user"
                        placeholder="Username..">
                    </div>
                    <div class="mb-3">
                      <input type="password" name="password" class="form-control form-control-user"
                        placeholder="Password...">
                    </div>
                    <div class="text-center">
                      <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">Sign
                        in</button>
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1">

                </div>
              </div>
            </div>

            <div
              class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div
                class="background-container position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative">"Selamat Datang Di Web Biro
                  Pemerintahan"</h4>
                <p class="text-white position-relative">Tempat di mana pelayanan dan dedikasi bertemu untuk membangun
                  masa depan yang lebih baik</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>


  <!--   Core JS Files   -->
  <script src="js/core/popper.min.js"></script>
  <script src="js/core/bootstrap.min.js"></script>
  <script src="js/plugins/perfect-scrollbar.min.js"></script>
  <script src="js/plugins/smooth-scrollbar.min.js"></script>

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../public/assets/js/argon-dashboard.min.js?v=2.1.0"></script>
</body>