 <!--   Core JS Files   -->
 <script src="/assets/jquery/jquery.min.js"></script>
 <script src="/js/core/popper.min.js"></script>
  <script src="/js/core/bootstrap.min.js"></script>
  <script src="/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="/js/plugins/chartjs.min.js"></script>
<script src="/assets/datatables/jquery.dataTables.min.js"></script>
<script src="/assets/datatables/dataTables.bootstrap4.min.js"></script>
<script src="/js/main.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src='/assets/fullcalendar-5.11.5/lib/main.js'></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<script>
  $(document).ready(function() {
    // Inisialisasi datepicker untuk semua input dengan class 'datepicker'
    $('.datepicker').datepicker({
      format: 'yyyy-mm-dd', // Format tanggal (ubah jika perlu)
      autoclose: true,
      todayHighlight: true
    });
  });


</script>
<script>
  // Ambil referensi tombol
  const scrollToTopBtn = document.getElementById('scrollToTopBtn');

  // Fungsi untuk menampilkan tombol jika scroll cukup jauh
  window.onscroll = function() {
      if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
          scrollToTopBtn.style.display = "block"; // Tampilkan tombol
      } else {
          scrollToTopBtn.style.display = "none"; // Sembunyikan tombol
      }
  };

  // Fungsi untuk menggulir ke atas saat tombol diklik
  scrollToTopBtn.onclick = function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
  };
</script>





  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
  