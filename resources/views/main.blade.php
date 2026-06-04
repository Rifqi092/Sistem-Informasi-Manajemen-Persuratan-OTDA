<!-- HEADER -->
@include('layouts.header');
<!-- SIDEBAR -->
@include('layouts.menu');

<main class="main-content position-relative border-radius-lg ">
  <div class="container-fluid py-4">
    <!-- NAVBAR -->
    
   @include('layouts.navbar')
  
    <!-- Entry-->
    @yield('container')
    <!-- Button Scroll to Top -->
<button id="scrollToTopBtn" class="btn btn-primary rounded-circle" style="display: none; position: fixed; bottom: 20px; right: 20px; z-index: 1000; width: 50px; height: 50px;">
  <i class="fa fa-arrow-up"></i>
</button>

  </div>

</main>

<!-- footer -->


<!-- js -->
@include('layouts.js')

</body>

</html>