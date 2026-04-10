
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
				// Validasi
				echo validation_errors('<div class="alert alert-success">','</div>');

				// Form
				echo form_open_multipart('admin/kode_temuan/edit/'.$kode_temuan->id_temu);
					$level=array(1=>'Super Admin', 2=>'Inspektur',3=>'Ses Itkab', 4=>'Irban I',5=>'Irban II', 6=>'Irban III',
									7=>'Admin Program Evalap',8=>'Admin Umum',9=>'Staff',10=>'Auditor');
					$class      ="class='form-control' id='level'";
					
					$aktif=array(1=>'Aktif',2=>'Tidak Aktif');
					$class_aktif    ="class='form-control' id='aktif'";
				
			?>
				
				
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Kode Temuan</label>
					<input type="text" name="kode" value="<?php echo $kode_temuan->kode ?>" required class="form-control">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Keterangan</label>
					<input type="text" name="ket" value="<?php echo $kode_temuan->ket ?>" required class="form-control">
				</div>
			</div>
			
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Alternatif Kode Rekomendasi</label>
					<input type="text" name="alternatif" value="<?php echo $kode_temuan->alternatif ?>" required class="form-control">
				</div>
			</div>

		
		<div class="col-md-12">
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