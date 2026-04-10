<body>


  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center" style="height: 0px;padding: 0px;">


  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Pricing Section ======= -->
    <section id="why-us" class="why-us section-bg">
      <div class="container-fluid" data-aos="fade-up">

        <div class="row">

          <div class="col-lg-12 d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1 pr-5 pl-5" >

            <div class="content">
              <h3 class="text-center"> <strong>Bidang Dokumentasi dan Arsip</strong></h3>

            </div>
            <br>
            <table class="table dttable table-bordered table-striped">
              <thead>
                <tr class="text-center">
                  <th scope="col">Nomor</th>
                  <th scope="col">Judul</th>
                  <th scope="col">Keterangan</th>
                  <th scope="col">Unit Kerja</th>
                  <th scope="col">Akses Informasi</th>
                </tr>
              </thead>
              <tbody>
                <?php $i=0;foreach ($list as $row2) {
                  $i++;
                ?>
                    <tr>
                      <th class="text-center"><?= $i ?></th>
                      <td><?= $row2->judul ?></td>
                      <td><?= $row2->keterangan ?></td>
                      <td class="text-center"><?= $row2->unit_kerja ?></td>
                      <td class="text-center"><a class="btn btn-info btn-sm" href="<?= base_url() . 'upload/' . $row2->file ?>" target="_blank"><i class="fas fa-file"></i></a></td>
                    </tr>
                <?php 
                } ?>
              </tbody>
            </table>


          </div>

        </div>

      </div>
    </section>
  </main><!-- End #main -->