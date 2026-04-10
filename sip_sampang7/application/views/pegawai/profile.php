
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo $title;?></li>
	</ol>
	<h1 class="page-header"><small><?php echo $title;?></small></h1>
	<div class="panel panel-inverse">
		<div class="panel-heading"></div>
		<div class="panel-body">
				
				
			<?php echo form_open('pegawai/profile'); ?>
			<!-- begin profile -->
			<div class="profile">
				<div class="profile-header">
					<div class="profile-header-cover"></div>
					<div class="profile-header-content">
						<div class="profile-header-img">
							<img src="<?php echo base_url('assets/upload/image/'.$this->session->userdata('gambar')); ?>"/>
						</div>
						<div class="profile-header-info">
							<h4 class="mt-0 mb-1"><?php echo $this->session->userdata('nama');?></h4>
							<p class="mb-2">NIP.<?php echo $this->session->userdata('nip');?></p>
							<a href="" class="btn btn-xs btn-yellow">Edit Profile</a>
						</div>
					</div>
					<ul class="profile-header-tab nav nav-tabs">
						<li class="nav-item"><a href="#profile-post" class="nav-link active" data-toggle="tab">Biodata Pegawai</a></li>
						<li class="nav-item"><a href="#profile-friends" class="nav-link" data-toggle="tab">Biodata Pribadi</a></li>
					</ul>
					<!-- END profile-header-tab -->
				</div>
			</div>
			<div class="profile-content">
				<div class="tab-content p-0">
					<div class="tab-pane fade show active" id="profile-post">
						Biodata Pegawai
						<hr>
						<br>
							<table class="table table-bordered">
							  <tr>
								<td width="12">1.</td>
								<td width="116">NIP</td>
								<td width="5">:</td>
								<td><?php echo inputan('text', 'nip','','NIP ..', 1, $r['nip'],'');?></td>
								<td width="130" rowspan="5">	
									<div class="center">
									<img src="<?php echo base_url('assets/upload/image/'.$this->session->userdata('gambar')); ?>" alt="" width="150" height="150" class="media-object rounded"/>	
									</div>
								</td>
							  </tr>
							  <tr>
								<td>2.</td>
								<td>Nama</td>
								<td>:</td>
								<td><?php echo inputan('text', 'nama','','Nama ..', 1, $r['nama'],'');?></td>
							  </tr>
							  <tr>
								<td>3.</td>
								<td>Password Baru </td>
								<td>:</td>
								<td><?php echo inputan('text', 'password','','Password ..', 1, '','');?></td>
							  </tr>
							  <tr>
								<td>4.</td>
								<td>Jabatan Pegawai</td>
								<td>:</td>
								<td><?php echo jabatan_pegawai($r['jabatan_pegawai']) ;?></td>
							  </tr>
							  <tr>
								<td>5.</td>
								<td>Unit Kerja</td>
								<td>:</td>
								<td><?php echo $r['unit'] ;?></td>
							  </tr>
							  <tr>
								<td>6.</td>
								<td>Bagian Kerja </td>
								<td>:</td>
								<td><?php echo mst_unit_kerja($r['bagian']) ;?></td>
								<td></td>
							  </tr>
							  <tr>
								<td>7.</td>
								<td>Level Akses </td>
								<td>:</td>
								<td><?php echo level ($r['level']) ;?></td>
								<td></td>
							  </tr>
							  <tr>
								<td>8.</td>
								<td>Status</td>
								<td>:</td>
								<td><?php echo status_aktif($r['status']) ;?></td>
								<td></td>
							  </tr>
							</table>
							
							<div class="form-group row m-b-10">
								<div class="col-lg-9 col-xl-12">
									<button type="submit" name="submit" class="btn btn-info"><i class="fa fa-check bigger-110"></i>Simpan</button>
								</div>
							</div>		
						
					</form>
					</div>
					
					<!-- begin #profile-friends tab -->
					<div class="tab-pane fade" id="profile-friends">
						<div class="row row-space-12">
						Biodata Pribadi
						<hr>
						<br>
							<table class="table table-bordered">
							  <tr>
								<td width="12">1.</td>
								<td width="150">NIK/NO.KTP</td>
								<td width="5">:</td>
								<td><?php echo $r['nik'] ;?></td>
							  </tr>
							  <tr>
								<td>2.</td>
								<td>Tempat Tanggal Lahir</td>
								<td>:</td>
								<td><?php echo $r['tempat_lahir'] ;?>,<?php echo tgl_indo($r['tanggal_lahir']) ;?></td>
							  </tr>
							  <tr>
								<td>3.</td>
								<td>Alamat</td>
								<td>:</td>
								<td><?php echo $r['alamat'] ;?></td>
							  </tr>
							  <tr>
								<td>4.</td>
								<td>Agama</td>
								<td>:</td>
								<td><?php echo mst_agama ($r['agama']) ;?></td>
							  </tr>
							  <tr>
								<td>5.</td>
								<td>Golongan Darah</td>
								<td>:</td>
								<td><?php echo mst_golongan_darah ($r['golongan_darah']) ;?></td>
							  </tr>
							  <tr>
								<td>6.</td>
								<td>Status Pernikahan</td>
								<td>:</td>
								<td><?php echo mst_status_pernikahan ($r['status_pernikahan']) ;?></td>
							  </tr>
							  <tr>
								<td>7.</td>
								<td>No. NPWP</td>
								<td>:</td>
								<td><?php echo $r['npwp'] ;?></td>
							  </tr>
							  <tr>
								<td>8.</td>
								<td>No. Telp</td>
								<td>:</td>
								<td><?php echo $r['no_telp'] ;?></td>
							  </tr>
							</table>	
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>