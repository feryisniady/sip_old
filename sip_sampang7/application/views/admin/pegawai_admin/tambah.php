
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo $title;?></li>
	</ol>
	<h1 class="page-header"><small><?php echo $title;?></small></h1>
	<div class="panel panel-inverse">
		<div class="panel-heading"></div>
		<div class="panel-body">
			<?php if($this->session->userdata('level')==1) { ?>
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
				echo form_open_multipart('admin/pegawai_admin/tambah');
				$status=array(1=>'Aktif',2=>'Tidak Aktif');
				$class_status    ="class='form-control' id='status'";
			?>
			
			<p> <strong>Biodata Pegawai</strong></p>	
			<hr>
			<table class="table table-bordered">
				<tr>
					<td width="240">NIP</td><td>
						<input type="text" name="nip" class="form-control" placeholder="NIP" value="<?php echo set_value('nip') ?>" required>	
					</td>
				</tr>
				<tr>
					<td width="240">Nama Tanpa Gelar</td><td>
						<input type="text" name="nama" class="form-control" placeholder="Nama" value="<?php echo set_value('nama') ?>" required>	
					</td>
				</tr>
				<tr>
					<td width="240">Gelar Belakang</td><td>
						<input type="text" name="gelar_belakang" class="form-control" placeholder="Gelar Belakang" value="<?php echo set_value('gelar_belakang') ?>">		
					</td>
				</tr>
				<tr>
					<td width="240">Gelar Depan</td><td>
						<input type="text" name="gelar_depan" class="form-control" placeholder="Gelar Depan" value="<?php echo set_value('gelar_depan') ?>">	
					</td>
				</tr>
				<tr>
					<td width="240">Golongan</td><td>
						<?php echo buatcombo('golongan','mst_golongan','','golongan','id_golongan','',''); ?>	
					</td>
				</tr>
				<tr>
					<td width="240">Unit Kerja</td><td>
						<select name="unit" class="form-control">
							<option value="Inspektorat Daerah">Inspektorat Daerah</option>
							<option value="Sekretariat Inspektorat Daerah">Sekretariat Inspektorat Daerah</option>
							<option value="Inspektur Pembantu Wilayah I">Inspektur Pembantu Wilayah I</option>
							<option value="Inspektur Pembantu Wilayah II">Inspektur Pembantu Wilayah II</option>
							<option value="Inspektur Pembantu Wilayah III">Inspektur Pembantu Wilayah III</option>
							<option value="Inspektur Pembantu Bidang Investigatif">Inspektur Pembantu Bidang Investigatif</option>
						</select>	
					</td>
				</tr>
				<tr>
					<td width="240">Jabatan Pegawai</td><td>
						<select name="jabatan_pegawai" class="form-control">
							<?php foreach($jabatan_pegawai as $jabatan_pegawai) { ?>
							<option value="<?php echo $jabatan_pegawai->nama_jabatan ?>">
							<?php echo $jabatan_pegawai->nama_jabatan ?></option>
							<?php } ?>
						</select>
					</td>
				</tr>
				<tr>
					<td width="240">Bagian</td><td>
						<select name="bagian" class="form-control">
						<?php foreach($unit_kerja as $unit_kerja) { ?>
						<option value="<?php echo $unit_kerja->id_mst_unit_kerja ?>">
						<?php echo $unit_kerja->nama_unit_kerja ?></option>
						<?php } ?>
					</select>
					</td>
				</tr>
				<tr>
					<td width="240">Password</td><td>
						<input type="text" name="password" placeholder="Password" value="<?php echo set_value('password') ?>" required class="form-control">
					</td>
				</tr>
				<tr>
					<td width="240">Level Akses</td><td>
						<select name="level" class="form-control">
						<?php foreach($level as $level) { ?>
						<option value="<?php echo $level->id_level ?>">
						<?php echo $level->nama_level ?></option>
						<?php } ?>
					</select>
					</td>
				</tr>
				<tr>
					<td width="240">Status Aktif</td><td>
						<?php echo form_dropdown('status',$status,'',$class_status);?>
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
						<input type="text" name="nik" placeholder="NIK/NO.KTP" value="<?php echo set_value('nik') ?>" class="form-control">	
					</td>
				</tr>
				<tr>
					<td width="240">Tempat Lahir</td><td>
						<input type="text" name="tempat_lahir" class="form-control" placeholder="Tempat Lahir" value="<?php echo set_value('tempat_lahir') ?>" >	
					</td>
				</tr>
				<tr>
					<td width="240">Tanggal Lahir</td><td>
						<input type="date" name="tanggal_lahir" class="form-control" placeholder="Tanggal Lahir" value="<?php echo set_value('tanggal_lahir') ?>" >		
					</td>
				</tr>
				<tr>
					<td width="240">Alamat</td><td>
						<textarea name="alamat" class="form-control"></textarea>
					</td>
				</tr>
				<tr>
					<td width="240">Agama</td><td>
						<?php echo buatcombo('agama','mst_agama','','agama','id_agama','',''); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Golongan Darah</td><td>
						<?php echo buatcombo('golongan_darah','mst_golongan_darah','','golongan_darah','id_golongan_darah','',''); ?>
					</td>
				</tr>
				<tr>
					<td width="240">Status Pernikahan</td><td>
						<?php echo buatcombo('status_pernikahan','mst_status_pernikahan','','status_pernikahan','id_status_pernikahan','',''); ?>
					</td>
				</tr>
				<tr>
					<td width="240">No. NPWP</td><td>
						<input type="text" name="npwp" placeholder="No. NPWP" value="<?php echo set_value('npwp') ?>"  class="form-control">	
					</td>
				</tr>
				<tr>
					<td width="240">No. Telp</td><td>
						<input type="text" name="no_telp" placeholder="Nomor Telp" value="<?php echo set_value('no_telp') ?>"  class="form-control">		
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