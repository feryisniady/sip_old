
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
					echo form_open_multipart('admin/kode_temuan/tambah');	
				?>
									
				<div class="col-md-6">
					<div class="form-group">
						<label>Kode Temuan</label>
						<input type="text" name="kode" class="form-control" placeholder="Kode Temuan" value="<?php echo set_value('kode') ?>" required>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Keterangan</label>
						<input type="text" name="ket" class="form-control" placeholder="Keterangan" value="<?php echo set_value('ket') ?>" required>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Alternatif Kode Rekomendasi</label>
						<input type="text" name="alternatif" class="form-control" placeholder="Alternatif Kode Rekomendasi" value="<?php echo set_value('alternatif') ?>" required>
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