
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
				echo form_open_multipart('admin/detail_pkpt_admin/edit/'.$pkpt->ID);
			?>
				
				
			<div class="col-md-6">
				<div class="form-group">
				<label>Pelaksana Kegiatan</label>
				<select name="title" class="form-control">
					<?php foreach($unit_kerja as $unit_kerja) { ?>
					<option value="<?php echo $unit_kerja->nama_unit_kerja ?>" 
					<?php if($pkpt->title == $unit_kerja->nama_unit_kerja) { echo "selected"; } ?>
					>
					<?php echo $unit_kerja->nama_unit_kerja ?></option>
					<?php } ?>
				</select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Nama Kegiatan</label>
					<input type="text" name="description" value="<?php echo $pkpt->description ?>" required class="form-control">
					
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
				<label>Jenis Kegiatan</label>
				<select name="jenis" class="form-control">
					<?php foreach($mst_kegiatan as $mst_kegiatan) { ?>
					<option value="<?php echo $mst_kegiatan->id_kegiatan ?>" 
					<?php if($pkpt->jenis == $mst_kegiatan->id_kegiatan) { echo "selected"; } ?>
					>
					<?php echo $mst_kegiatan->jenis ?></option>
					<?php } ?>
				</select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
				<label>Nama Auditi</label>
				<select name="tujuan" class="form-control">
					<?php foreach($satker as $satker) { ?>
					<option value="<?php echo $satker->id_satker ?>" 
					<?php if($pkpt->tujuan == $satker->id_satker) { echo "selected"; } ?>
					>
					<?php echo $satker->nama_satker ?></option>
					<?php } ?>
				</select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Tanggal Mulai</label>
					<input id="datetime-local" type="datetime-local" name="start" id="start" value="<?php echo $pkpt->start ?>" required class="form-control">
					<p>Keterangan : Jam Menit Harus = 00:01</p>
					
				</div>
			</div>
			
			
			<div class="col-md-6">
				<div class="form-group form-group-lg">
					<label>Tanggal Akhir</label>
					<input id="datetime-local1" type="datetime-local" name="end" value="<?php echo $pkpt->end ?>" required class="form-control">
					<p>Keterangan : Jam Menit Harus = 23:01</p>
				</div>
			</div>
			<div class="col-md-6">
					<div class="form-group form-group-lg">
                        <label>Warna Kegiatan</label>
						<input id="color" name="color" type="color"  value="<?php echo $pkpt->color ?>" class="form-control">
						<input name="id_pkpt" type="hidden"  value="<?php echo $pkpt->id_pkpt ?>" class="form-control">
                    </div>
                 </div>
			
			
		
		
		<div class="col-md-12">
			<div class="form-group">
			<input type="submit" name="submit" value="Simpan Data" class="btn btn-success btn-lg">
			<input type="reset" name="reset" value="Reset" class="btn btn-default btn-lg">
			</div>
		</div>
	</form>
	<?php
		}
		?>
			
			
		</div>
	</div>