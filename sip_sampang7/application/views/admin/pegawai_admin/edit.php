
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>
	</ol>
	<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>
	<div class="panel panel-inverse">
		<div class="panel-heading"></div>
		
		<div class="panel-body">
			<?php
				if($this->session->userdata('level')==1)
					{
					  
			?>
				
			<?php
				// Error
				if(isset($error)) {
					echo '<div class="alert alert-warning">';
					echo $error;
					echo '</div>';
				}
				// Validasi
				echo validation_errors('<div class="alert alert-success">','</div>');

				// Form
				echo form_open_multipart('admin/pegawai_admin/edit/'.$pegawai->id_pegawai);	
				$status=array(1=>'Aktif',2=>'Tidak Aktif');
				$class_status    ="class='form-control' id='status'";
				
			?>
			
			<p> <strong>Biodata Pegawai</strong></p>	
			<hr>
			<table class="table table-bordered">
				<tr>
					<td width="240">NIP</td><td>
						<input type="text" name="nip" class="form-control" value="<?php echo $pegawai->nip ?>" required>	
					</td>
				</tr>
				<tr>
					<td width="240">Nama Tanpa Gelar</td><td>
						<input type="text" name="nama" class="form-control" value="<?php echo $pegawai->nama ?>" required>	
					</td>
				</tr>
				<tr>
					<td width="240">Gelar Belakang</td><td>
						<input type="text" name="gelar_belakang" class="form-control" value="<?php echo $pegawai->gelar_belakang; ?>">		
					</td>
				</tr>
				<tr>
					<td width="240">Gelar Depan</td><td>
						<input type="text" name="gelar_depan" class="form-control" value="<?php echo $pegawai->gelar_depan ?>">	
					</td>
				</tr>
				<tr>
					<td width="240">Golongan</td><td>
						<?php echo editcombo('golongan','mst_golongan','','golongan','id_golongan','','',$pegawai->golongan); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Unit Kerja</td><td>
						<?php echo editcombo('unit','mst_unit_kerja','','nama_unit_kerja','nama_unit_kerja','','',$pegawai->unit); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Jabatan Pegawai</td><td>
						<?php echo editcombo('jabatan_pegawai','jabatan_pegawai','','nama_jabatan','nama_jabatan','','',$pegawai->jabatan_pegawai); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Bagian</td><td>
						<?php echo editcombo('bagian','mst_unit_kerja','','nama_unit_kerja','id_mst_unit_kerja','','',$pegawai->bagian); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Level Akses</td><td>
						<?php echo editcombo('level','level','','nama_level','id_level','','',$pegawai->level); ?>
					</td>
				</tr>
				<tr> 
					<td width="240">Status Aktif</td><td>
						<?php echo editcombo('status','status_aktif','','status_aktif','id_status_aktif','','',$pegawai->status); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Upload Foto</td><td>
						<input type="file" name="gambar" class="form-control">
					</td>
				</tr>
		
			</table>
			
			<p> <strong>Biodata Pribadi</strong></p>	
			<hr>
			<table class="table table-bordered">
				<tr>
					<td width="240">NIK/NO.KTP</td><td>
						<input type="text" name="nik" value="<?php echo $pegawai->nik ?>" class="form-control">	
					</td>
				</tr>
				<tr>
					<td width="240">Tempat Lahir</td><td>
						<input type="text" name="tempat_lahir" class="form-control" value="<?php echo $pegawai->tempat_lahir ?>" >	
					</td>
				</tr>
				<tr>
					<td width="240">Tanggal Lahir</td><td>
						<input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $pegawai->tanggal_lahir ?>" >		
					</td>
				</tr>
				<tr>
					<td width="240">Alamat</td><td>
						<textarea name="alamat" class="form-control"><?php echo $pegawai->alamat ?></textarea>
					</td>
				</tr>
				<tr>
					<td width="240">Agama</td><td>
						<?php echo editcombo('agama','mst_agama','','agama','id_agama','','',$pegawai->agama); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Golongan Darah</td><td>
						<?php echo editcombo('golongan_darah','mst_golongan_darah','','golongan_darah','id_golongan_darah','','',$pegawai->golongan_darah); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Status Pernikahan</td><td>
						<?php echo editcombo('status_pernikahan','mst_status_pernikahan','','status_pernikahan','id_status_pernikahan','','',$pegawai->status_pernikahan); ?>
					</td>
				</tr>
				<tr>
					<td width="240">No. NPWP</td><td>
						<input type="text" name="npwp" class="form-control" value="<?php echo $pegawai->npwp ?>" >	
					</td>
				</tr>
				<tr>
					<td width="240">No. Telp</td><td>
						<input type="text" name="no_telp" class="form-control" value="<?php echo $pegawai->no_telp ?>" >							
					</td>
				</tr>
				<tr>
					<td width="240"></td><td>
						<input type="submit" name="submit" value="Simpan Data" class="btn btn-success btn-lg">	
					</td>
				</tr>
			</table>
	</form>
	<?php
		}
		?>
			
			
		</div>
	</div>