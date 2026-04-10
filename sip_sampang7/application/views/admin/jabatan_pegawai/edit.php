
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
				if(isset($error)) 
				{
					echo '<div class="alert alert-warning">'; echo $error; echo '</div>';
				}
				echo validation_errors('<div class="alert alert-success">','</div>');

				echo form_open_multipart('admin/jabatan_pegawai/edit/'.$jabatan_pegawai->id_jabatan_pegawai);		
			?>
				
				<div class="col-md-6">
					<div class="form-group">
					<label>Unit Kerja</label>
					<select name="id_mst_unit_kerja" class="form-control">
						<?php foreach($mst_unit_kerja as $mst_unit_kerja) { ?>
						<option value="<?php echo $mst_unit_kerja->id_mst_unit_kerja ?>" 
						<?php if($jabatan_pegawai->id_mst_unit_kerja == $mst_unit_kerja->id_mst_unit_kerja) { echo "selected"; } ?>
						>
						<?php echo $mst_unit_kerja->nama_unit_kerja ?></option>
						<?php } ?>
					</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group form-group-lg">
						<label>Jabatan Pegawai</label>
						<input type="text" name="nama_jabatan" value="<?php echo $jabatan_pegawai->nama_jabatan ?>" required class="form-control">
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