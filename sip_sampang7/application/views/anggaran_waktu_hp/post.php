
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>
	</ol>
	<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>
	<div class="panel panel-inverse">
		<div class="panel-heading">
				<div class="panel-heading-btn">
					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
				</div>
		</div>
		
		<div class="panel-body">
		
		<?php
			if($this->session->flashdata('sukses')) 
			{
				echo '<div class="alert alert-success">';
				echo $this->session->flashdata('sukses');
				echo '</div>';
			}
				// Error
				echo validation_errors('<div class="alert alert-success">','</div>');
		?>
		
		
		<?php
			echo form_open_multipart($this->uri->segment(1).'/post');
		?>
		<?php 
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
								
			
			<div class="col-xl-12">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<thead>
							<tr>
								<th>Nomor Surat Tugas</th><th>:</th><th><div class="left"><?php echo $y['no_st'];?></div></th>
							</tr>
						</thead>
						<tbody>
							<tr><td>Perihal</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>
							<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
							<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
						</tbody>
					</table>
				</div>		
			</div>
		</div>
			<table id="data-table" class="table table-striped table-bordered nowrap" width="100%">
		<thead>
			<tr>
				<th colspan="5"><center><strong>PERSIAPAN</strong></center></th>	
			</tr>
			<tr>
				<th>No.</th>
				<th>NIP</th>
				<th>NAMA</th>
				<th>JABATAN ST</th>
				<th></th>
				
			</tr>
		</thead>

	<tbody>
		<?php
            $i=1;
            foreach ($record_st as $stp)
             {
        ?>
		<tr>
			<td><?php echo $i;?></td>
			<td>
				<input type="hidden" name="sub_uraian" value="persiapan" />
				<input type="text" name="dalnis" class="form-control" value="<?php echo $stp->nip;?>"/>
			</td>
			<td><input type="text" name="sub_uraian" class="form-control" value="<?php echo pegawai ($stp->nip);?>"/></td>
			<td><input type="text" name="sub_uraian" class="form-control" value="<?php echo $stp->jabatan_st ;?>"/></td>
			<td><?php echo $stp->jabatan_st;?></td>
			
			
		</tr>
		<?php $i++;}?>
	</tbody>	
	</table>	
		
			</form>
							<?php
							}
							?>		
						
		</div>
	</div>