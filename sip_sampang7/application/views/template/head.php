<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title>E-PPID</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="https://sampangkab.go.id/sabernova/assets/logosampang.png" rel="icon">
  <link href="https://sampangkab.go.id/sabernova/assets/logosampang.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url() ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha - v2.3.1
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<!-- ======= Header ======= -->
<header id="header" class="fixed-top ">
  <div class="container d-flex align-items-center">

    <h1 class="logo mr-auto"><a href="index.html">PPID SAMPANG</a></h1>

    <nav class="nav-menu d-none d-lg-block">
      <ul>
        <li <?php if (isset($dashboard)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>">Beranda</a></li>
        <li class="drop-down "><a href="">Profil</a>
          <ul>
            <li><a href="<?= base_url() ?>">Seputar PPID</a></li>
            <li <?php if (isset($struktur)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>struktur">Struktur PPID</a></li>
            <li><a href="<?= base_url() ?>assets/sk.pdf" target="_blank">SK PPID</a></li>
            <li><a href="<?= base_url() ?>">Maklumat Pelayanan</a></li>
            <li><a href="<?= base_url() ?>">SOP PPID</a></li>
            <li><a href="<?= base_url() ?>">Regulasi</a></li>
          </ul>
        </li>
        <li class="drop-down "><a href="">Layanan Informasi</a>
          <ul>
            <li><a href="<?= base_url() ?>">Permohonan Informasi</a></li>
            <li><a href="<?= base_url() ?>">Alur Permohonan Informasi</a></li>
            <li><a href="<?= base_url() ?>">Alur Pengajuan Keberatan</a></li>
            <li><a href="<?= base_url() ?>">Alur Penyelesaian Sengketa Informasi</a></li>
          </ul>
        </li>
        <li class="drop-down "><a href="">Daftar Informasi</a>
          <ul>
            <li <?php if (isset($berkala)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>infoberkala">Informasi Publik Secara Berkala</a></li>
            <li <?php if (isset($setiapsaat)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>infosetiapsaat">Informasi Publik Setiap Saat</a></li>
            <li <?php if (isset($sertamerta)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>infosertamerta">Informasi Publik Serta Merta</a></li>
            <li><a href="<?= base_url() ?>">Informasi Dikecualikan</a></li>
            <li><a href="<?= base_url() ?>">Laporan Akses Informasi</a></li>
          </ul>
        </li>
        <li class="drop-down "><a href="">Laporan</a>
          <ul>
            <li><a href="<?= base_url() ?>assets/laporan.pdf" target="_blank">Laporan Tahunan</a></li>
            <li <?php if (isset($center)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>ppidcenter">PPID Center</a></li>
          </ul>
        </li>
        <li <?php if (isset($faq)) { ?>class="active" <?php } ?>><a href="<?= base_url() ?>faq">Dokumentasi</a></li>
      </ul>
    </nav><!-- .nav-menu -->

    <!-- <a href="#about" class="get-started-btn scrollto">Get Started</a> -->

  </div>
</header><!-- End Header -->