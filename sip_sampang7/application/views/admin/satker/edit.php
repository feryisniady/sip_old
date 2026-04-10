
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
				echo form_open_multipart('admin/satker/edit/'.$satker->id_satker);
				
			?>
				
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Nama Satker Auditi</label>
					<input type="text" name="nama_satker" value="<?php echo $satker->nama_satker ?>" required class="form-control">
				</div>
			</div>
			<div class="col-md-6">
					<div class="form-group form-group-lg">
						<label>Inspektorat Pembina</label>
						<select name="binaan" class="form-control">
							<option value="Inspektorat Pembantu Wilayah I">Inspektorat Pembantu Wilayah I</option>
							<option value="Inspektorat Pembantu Wilayah II">Inspektorat Pembantu Wilayah II</option>
							<option value="Inspektorat Pembantu Wilayah III">Inspektorat Pembantu Wilayah III</option>
						</select>
					</div>
				</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Alamat Auditi</label>					
					<textarea name="alamat_auditi" class="form-control"><?php echo $satker->alamat_auditi ?></textarea>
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