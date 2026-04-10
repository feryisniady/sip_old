<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3 id='berkala'>150</h3>

              <p>Info Berkala</p>
            </div>
            <div class="icon">
              <i class="fas fa-archive"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3  id='setiap'>53</h3>

              <p>Info Setiap Saat</p>
            </div>
            <div class="icon">
              <i class="fas fa-archive"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3 id='serta'>44</h3>

              <p>Info Serta Merta</p>
            </div>
            <div class="icon">
              <i class="fas fa-archive"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3 id='ppid'>65</h3>

              <p>PPID Center</p>
            </div>
            <div class="icon">
              <i class="fas fa-archive"></i>
            </div>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <div class="row">
        <div class="col-md-8">
          <div class="card card-primary">
            <div class="card-header">
              <h4 class="text-center mt-1">Daftar Informasi</h4>
            </div>
            <div class="card-body">
              <button type="button" class="btn btn-primary float-left mb-2" data-toggle="modal" data-target="#tableinformasi"><i class="fas fa-plus"></i> Tambah Informasi</button>
              <table class="table responsive-table" id="mytable" width='100%'>
                <thead class="text-center">
                  <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <!-- <th>Tanggal</th> -->
                    <th>Keterangan</th>
                    <th>Menu</th>
                    <!-- <th>Unit Kerja</th> -->
                    <th>File</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-4">
          <div class="card card-primary">
            <div class="card-header">
              <h4 class="text-center mt-1">Daftar Menu</h4>
            </div>
            <div class="card-body">
              <button type="button" class="btn btn-primary float-left mb-2" data-toggle="modal" data-target="#tablemenu"><i class="fas fa-plus"></i> Tambah Menu</button>
              <table class="table responsive-table" id="mytable2" width='100%'>
                <thead class="text-center">
                  <tr>
                    <th>Menu</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
        </div>
        <!-- /.col -->
      </div>
    </div>
    <!-- /.row -->
  </section>

  <form role="form" id="tambahinformasi" method="post" data-form-validate="true" autocomplete="off" enctype='multipart/form-data'>
    <div class="modal fade" id="tableinformasi" style="background: rgba(0, 0, 0, 0.5);">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="judulinformasi">Tambah Informasi</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label for="exampleInputEmail1">Jenis</label>
                  <input type="hidden" id='idinformasi' name="idinformasi">
                  <select class="form-control select2" id="namainformasi" name="namainformasi">
                    <option value="Informasi Publik Secara Berkala">Informasi Publik Secara Berkala</option>
                    <option value="Informasi Publik Setiap Saat">Informasi Publik Setiap Saat</option>
                    <option value="Informasi Publik Serta Merta">Informasi Publik Serta Merta</option>
                    <option value="PPID Center">PPID Center</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Judul</label>
                  <input type="text" class="form-control" id='judul' name="judul">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="exampleInputEmail1">Unit Kerja</label>
                  <select class="form-control select2" id="unit_kerja" name="unit_kerja">
                    <option value="Bidang Pengaduan dan Penyelesaian Sengketa">Bidang Pengaduan dan Penyelesaian Sengketa</option>
                    <option value="Bidang Dokumentasi dan Arsip">Bidang Dokumentasi dan Arsip</option>
                    <option value="Bidang Pelayanan Informasi">Bidang Pelayanan Informasi</option>
                    <option value="Bidang Pengelola Informasi">Bidang Pengelola Informasi</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Tanggal</label>
                  <input type="text" class="form-control" id='tanggal_berkas' name="tanggal_berkas">
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Keterangan</label>
              <!-- <input type="textarea" rows="3" class="form-control" id='ketinformasi' name="ketinformasi"> -->
              <textarea class="form-control" rows="3" placeholder="Enter ..." id='ketinformasi' name="ketinformasi"></textarea>
            </div>
            <div class="form-group">
              <label for="gambar">Berkas</label>
              <div class="input-group">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="gambar" name='gambar'>
                  <label class="custom-file-label" for="gambar">Pilih File</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button class="btn btn-primary" id="btn_informasi"><i class="fas fa-save"></i> Simpan</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
  </form>

  <form role="form" id="tambahmenu" method="post" data-form-validate="true" autocomplete="off" enctype='multipart/form-data'>
    <div class="modal fade" id="tablemenu" style="background: rgba(0, 0, 0, 0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="judulmenu">Tambah Menu</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Jenis</label>
              <input type="hidden" id='idmenu' name="idmenu">
              <select class="form-control select2" id="namamenu" name="namamenu">
                <option value="Informasi Publik Secara Berkala">Informasi Publik Secara Berkala</option>
                <option value="Informasi Publik Setiap Saat">Informasi Publik Setiap Saat</option>
                <option value="Informasi Publik Serta Merta">Informasi Publik Serta Merta</option>
                <option value="PPID Center">PPID Center</option>
              </select>
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Menu</label>
              <input type="text" class="form-control" id='menu' name="menu">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button class="btn btn-primary" id="btn_menu"><i class="fas fa-save"></i> Simpan</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
  </form>

  <form id="formhapus" method="post">
    <div class="modal fade" id="ModalHapus" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" style="background: rgba(0, 0, 0, 0.5);">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Hapus Data</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="tipehapus" class="form-control">
            <input type="hidden" id="id" class="form-control">
            <strong>Apakah Anda Yakin Untuk Menghapus Data Ini?</strong>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button class="btn btn-danger" id="btn_hapus"><i class="fas fa-trash"></i> Hapus</button>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content -->
  </form>