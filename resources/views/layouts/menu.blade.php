<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 "
  id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
      aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand m-0" href="#"
      target="_blank">
      <img src="/img/logopem.png" width="26px" height="26px" class="navbar-brand-img h-100"
        alt="main_logo">
      <span class="ms-1 font-weight-bold">Biro Pemerintahan</span>
    </a>
  </div>
  {{-- admin --}}
  @if(auth()->user()->level == User::ADMIN)
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Dashboard") ? 'active' :'' }} " href="/">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>
      
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Surat</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Masuk") ? 'active' :'' }}" href="/suratmasuk">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-email-83 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Masuk</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Keluar") ? 'active' :'' }}" href="/suratkeluar">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-send text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Keluar</span>
        </a>
      </li>
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Kedinasan</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Perintah Tugas") ? 'active' :'' }}" href="/suratperintah">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-world-2 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Perintah Tugas</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Perjalanan Dinas") ? 'active' :'' }}" href="/suratperjalanan">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-plane text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Perjalanan Dinas</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Laporan Perjalanan Dinas") ? 'active' :'' }}" href="/laporansurat">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-flag text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Laporan Dinas</span>
        </a>
      </li>
      
      {{-- <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Reservasi</h6>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Reservasi Aula") ? 'active' :'' }}" href="/reservasis">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-istanbul text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Reservasi</span>
        </a>
      </li> --}}
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Misc</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Staff") ? 'active' :'' }}" href="/staffs">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-badge text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Staff</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Bagian") ? 'active' :'' }}" href="/bagians">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-support-16 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Bagian</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Kota") ? 'active' :'' }}" href="/kotas">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-map-big text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Kota</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Kategori") ? 'active' :'' }}" href="/kategoris">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-clone text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Kategori</span>
        </a>
      </li>
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Akun</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "User") ? 'active' :'' }}" href="/user">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-circle-08 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">User</span>
        </a>
      </li>

    
   
      
      
      <!-- <li class="nav-item">
        <a class="nav-link " href="../pages/billing.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-credit-card text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Billing</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/virtual-reality.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-app text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Virtual Reality</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/rtl.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-world-2 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">RTL</span>
        </a>
      </li> -->
      <!-- <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/profile.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Profile</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/sign-in.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign In</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/sign-up.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-collection text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign Up</span>
        </a>
      </li> -->

    </ul>
  </div>
  @endif
  
  

{{-- Staff --}}
  @if(auth()->user()->level == User::STAFF)
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Dashboard") ? 'active' :'' }} " href="/">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>
      
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Surat</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Masuk") ? 'active' :'' }}" href="/suratmasuk">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-email-83 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Masuk</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ ($title === "Surat Keluar") ? 'active' :'' }}" href="/suratkeluar">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-send text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Surat Keluar</span>
        </a>
      </li> 
      
      <!-- <li class="nav-item">
        <a class="nav-link " href="../pages/billing.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-credit-card text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Billing</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/virtual-reality.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-app text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Virtual Reality</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/rtl.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-world-2 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">RTL</span>
        </a>
      </li> -->
      <!-- <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/profile.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Profile</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/sign-in.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign In</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="../pages/sign-up.html">
          <div
            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-collection text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign Up</span>
        </a>
      </li> -->

    </ul>
  </div>
  @endif

  <div class="sidenav-footer mx-3 ">
    {{-- <a class="btn btn-primary btn-sm mb-0 w-100" href="https://www.creative-tim.com/product/argon-dashboard-pro?ref=sidebarfree" type="button">Upgrade to pro</a> --}}
    <a class="mt-3 btn btn-primary btn-sm mb-0 w-100" href="/logout" type="button">Logout</a>
  </div>

</aside>