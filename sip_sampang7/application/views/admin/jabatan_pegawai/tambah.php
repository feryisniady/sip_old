
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo $title;?></li>
	</ol>
	<h1 class="page-header"><small><?php echo $title;?></small></h1>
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
					echo validation_errors('<div class="alert alert-success">','</div>');
					echo form_open_multipart('admin/jabatan_pegawai/tambah');	
				?>
									
				<div class="col-md-6">
					<div class="form-group form-group-lg">
						<label>Unit Kerja</label>
						<select name="id_mst_unit_kerja" class="form-control">
						<?php foreach($mst_unit_kerja as $mst_unit_kerja) { ?>
						<option value="<?php echo $mst_unit_kerja->id_mst_unit_kerja ?>">
						<?php echo $mst_unit_kerja->nama_unit_kerja ?></option>
						<?php } ?>
						</select>
					</div>
				</div>
				
				
				<div class="col-md-6">
					<div class="form-group form-group-lg">
						<label>Jabatan Pegawai</label>
						<select name="nama_jabatan" class="form-control">
							<option value="Inspektur Daerah">Inspektur Daerah</option>
							<option value="Sekretaris Inspektorat Daerah">Sekretaris Inspektorat Daerah</option>
							<option value="Kepala Inspektur Pembantu Wilayah I">Kepala Inspektur Pembantu Wilayah I</option>
							<option value="Kepala Inspektur Pembantu Wilayah II">Kepala Inspektur Pembantu Wilayah II</option>
							<option value="Kepala Inspektur Pembantu Wilayah III">Kepala Inspektur Pembantu Wilayah III</option>
							<option value="Kepala Inspektur Pembantu Bidang Investigatif">Kepala Inspektur Pembantu Bidang Investigatif</option>
							<option value="Kepala Sub Bagian Program, Evaluasi dan Pelaporan">Kepala Sub Bagian Program, Evaluasi dan Pelaporan</option>
							<option value="Kepala Sub Bagian Umum dan Keuangan">Kepala Sub Bagian Umum dan Keuangan</option>
							<option value="Bendahara">Bendahara</option>
							<option value="Analis Perencanaan, Evaluasi dan Pelaporan">Analis Perencanaan, Evaluasi dan Pelaporan</option>
							<option value="Penata Laporan Keuangan">Penata Laporan Keuangan</option>	
							<option value="Pengolah Data">Pengolah Data</option>	
							<option value="Pengadministrasi Umum">Pengadministrasi Umum</option>	
							<option value="Auditor Kepegawaian">Auditor Kepegawaian</option>	
							<option value="Auditor">Auditor</option>	
						</select>
					</div>
				</div>
					
				<div class="col-md-6">
					<div class="form-group">
						<input type="submit" name="submit" value="Simpan Data" class="btn btn-success btn-lg">
					</div>
				</div>
				
			</form>

		<?php
		}
		?>	
		</div>
	</div>