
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
				echo form_open_multipart('admin/kode_rekomendasi/edit/'.$kode_rekomendasi->id_rekomen);
					
			?>
				
				
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Kode Rekomendasi</label>
					<input type="text" name="kode" value="<?php echo $kode_rekomendasi->kode ?>" required class="form-control">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Keterangan</label>
					<input type="text" name="ket" value="<?php echo $kode_rekomendasi->ket ?>" required class="form-control">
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