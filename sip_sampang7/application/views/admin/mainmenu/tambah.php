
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
					echo form_open_multipart('admin/mainmenu/tambah');
				
					$aktif=array(1=>'Aktif',2=>'Tidak Aktif');
					$class_aktif    ="class='form-control' id='aktif'";
					
					
					?>
									
				<div class="col-md-6">
					<div class="form-group">
						<label>Nama Main Menu</label>
						<input type="text" name="nama_mainmenu" class="form-control" placeholder="Nama Main Menu" value="<?php echo set_value('nama_mainmenu') ?>" required>
					</div>
				</div>
		
				<div class="col-md-6">
					<div class="form-group form-group-lg">
						<label>Icon</label>
						<select name="icon" class="form-control">
							<option value="ion-ios-pulse">ion-ios-pulse</option>
							<option value="ion-ios-calendar bg-green">ion-ios-calendar bg-green</option>
							<option value="ion-ios-nutrition bg-blue">ion-ios-nutrition bg-blue</option>
							<option value="ion-ios-color-filter bg-indigo">ion-ios-color-filter bg-indigo</option>
							<option value="ion-ios-calendar bg-pink">ion-ios-calendar bg-pink</option>
							<option value="ion-ios-cog">ion-ios-cog</option>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group form-group-lg">
					<label>Status</label>
						<?php echo form_dropdown('aktif',$aktif,'',$class_aktif);?>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Link</label>
						<input type="text" name="link" class="form-control" placeholder="Link" value="<?php echo set_value('link') ?>" required>
					</div>
				</div>
		
				<div class="col-md-6">
					<div class="form-group form-group-lg">
					<label>Level</label>
						<?php echo buatcombo('level','level','','nama_level','id_level','',''); ?>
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