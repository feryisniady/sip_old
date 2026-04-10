<!-- ======= Footer ======= -->
<footer id="footer">


  <div class="footer-top">
    <div class="container">
      <div class="row">

        <div class="col-lg-4 col-md-6 footer-contact">
          <h3>E-PPID</h3>
          <p>Kabupaten Sampang</p>
          <div class="social-links mt-3">
            <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
            <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
            <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
            <!-- <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
              <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a> -->
          </div>
        </div>


        <div class="col-lg-4 col-md-6 footer-links">
          <h4>Informasi</h4>
          <p>
            Raya Pliyang No.20, Pliyan, Tanggumong <br>
            Kec. Sampang,<br>
            Kabupaten Sampang, Jawa Timur <br><br>
            <strong>Phone:</strong> +62 877 55 827 811<br>
            <strong>Email:</strong> sampangkab.go.id<br>
          </p>
        </div>

        <div class="col-lg-4 col-md-6 footer-links">
          <h4>Unit Kerja</h4>
          <div class="row">
            <div class="col-4 ">
              <a href='<?= base_url()?>tik'><img src="<?= base_url() ?>assets/PPID1.png" alt="Girl in a jacket" width="110" height="150"></a>
            </div>
            <div class="col-4">
              <a href='<?= base_url()?>ikp'><img src="<?= base_url() ?>assets/PPID2.png" alt="Girl in a jacket" width="110" height="150"></a>
            </div>
          </div>
          <br>
          <div class="row">
            <div class="col-4">
              <a href='<?= base_url()?>tu'><img src="<?= base_url() ?>assets/PPID3.png" alt="Girl in a jacket" width="110" height="150"></a>
            </div>
            <div class="col-4">
              <a href='<?= base_url()?>statistik'><img src="<?= base_url() ?>assets/PPID4.png" alt="Girl in a jacket" width="110" height="150"></a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="container footer-bottom clearfix">
    <div class="copyright">
      &copy; Copyright <strong><span>Kominfo</span></strong>. Kabupaten Sampang
    </div>
    <div class="credits">
      Designed by <a href="https://sampangkab.go.id/eppid">TIK-Kominfo</a>
    </div>
  </div>
</footer><!-- End Footer -->

<a href="#" class="back-to-top"><i class="ri-arrow-up-line"></i></a>
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?= base_url() ?>assets/vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/php-email-form/validate.js"></script>
<script src="<?= base_url() ?>assets/vendor/waypoints/jquery.waypoints.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/venobox/venobox.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/aos/aos.js"></script>
<script src="https://kit.fontawesome.com/82c60835bc.js"></script>

<!-- Template Main JS File -->
<script src="<?= base_url() ?>assets/js/main.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function() {
    

    if (window.matchMedia("(max-width: 900px)").matches) {
            var bool = true;
        } else {
            var bool = false;
        }
    $(".dttable").DataTable({
      
      // "paging": false,
      //       "searching": false,
      //       "bLengthChange": false,
            responsive: true,
            "scrollX": bool,
    });
  });
</script>

</body>

</html>