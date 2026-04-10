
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
				echo form_open_multipart('admin/mainmenu/edit/'.$mainmenu->id_mainmenu);
				$aktif=array(1=>'Aktif',2=>'Tidak Aktif');
				$class_aktif    ="class='form-control' id='aktif'";
				
			?>
				
				
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Nama Main Menu</label>
					<input type="text" name="nama_mainmenu" value="<?php echo $mainmenu->nama_mainmenu ?>" required class="form-control">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Icon</label>
					<input type="text" name="icon" value="<?php echo $mainmenu->icon ?>" required class="form-control">
				</div>
			</div>
			
			<div class="col-md-6">
				<div class="form-group form-group-lg">
				<label>Aktif</label>
				<?php echo form_dropdown('aktif',$aktif,$mainmenu->aktif,"class='form-control'"); ?>
				</div>
			</div>
			
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Link</label>
					<input type="text" name="link" value="<?php echo $mainmenu->link ?>" required class="form-control">
				</div>
			</div>

		<div class="col-md-6">
			<div class="form-group form-group-lg">
			<label>Level</label>
				<?php echo editcombo('level','level','','nama_level','id_level','','',$mainmenu->level); ?>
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