
<body>


  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center" style="height: 0px;padding: 0px;">


  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Pricing Section ======= -->
    <section id="why-us" class="why-us section-bg">
      <div class="container-fluid" data-aos="fade-up">

        <div class="row">

          <div class="col-lg-12 d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1">

            <div class="content">
              <h3 class="text-center"> <strong>Informasi Publik Secara Berkala</strong></h3>

            </div>
            <br>
            <div class="accordion-list">
              <ul>
                <?php
                $i = 1;
                foreach($menu as $row){
                  ?>
                <li>
                  <a data-toggle="collapse" class="collapse" href="#accordion-list-<?= $i?>"><span>0<?= $i?></span> <?= $row->menu ?> <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                  <div id="accordion-list-<?= $i?>" class="collapse" data-parent=".accordion-list">
                    <br>
                    <table class="table dttable">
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
                        <?php foreach($list as $row2){
                          if($row2->menu == $row->menu){
                          ?>
                        <tr>
                          <th class="text-center">1</th>
                          <td><?= $row2->judul?></td>
                          <td><?= $row2->keterangan?></td>
                          <td><?= $row2->unit_kerja?></td>
                          <td><a class="btn btn-info btn-sm" href="<?= base_url().'upload/'.$row2->file?>" target="_blank">Berkas</a></td>
                        </tr>
                        <?php }}?>
                      </tbody>
                    </table>
                  </div>
                </li>
                <?php $i++;}?>

              </ul>
            </div>

          </div>

        </div>

      </div>
    </section>
  </main><!-- End #main -->
