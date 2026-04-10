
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
			if($this->session->userdata('level')==1)
			{  
		?>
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
		
		<p>
			<a href="<?php echo base_url('admin/pegawai_admin/tambah') ?>" class="btn btn-primary">
			<i class="fa fa-plus"></i> Tambah Pegawai</a>
			
			<a href="<?php echo base_url('admin/pegawai_admin/cetak') ?>" class="btn btn-success">
			<i class="fa fa-print"></i> Cetak</a>
				
		</p>
	
			<hr>
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No.</th>
						<th></th>
						<th>NAMA</th>
						<th>UNIT KERJA</th>
						<th>JABATAN</th>
						<th>LEVEL</th>
						<th>STATUS</th>	
						<th>EDIT/HAPUS</th>	
					</tr>
				</thead>
				<tbody>
						<?php 	$i=1; foreach ($pegawai as $r)
							{
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td width="1%" class="with-img">
								<img src="<?php echo base_url('assets/upload/image/'.$r->gambar) ?>" class="img-rounded height-30" />
							</td>
							<td><?php echo $r->nama;?><br>NIP.<?php echo $r->nip;?>
							<br><?php echo mst_pangkat($r->golongan);?>&nbsp;(<?php echo mst_golongan($r->golongan);?>)		
							</td>
							<td> <?php echo $r->unit;?></td>
							<td><?php echo $r->jabatan_pegawai;?></td>
							<td><?php echo $r->nama_level ?></td>
							<td><?php echo status_aktif($r->status); ?>
							</td>
							<td>
								<div align="center">
									<a href="<?php echo base_url('admin/pegawai_admin/edit/'.$r->id_pegawai) ?>"class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
									<?php include('delete.php') ?>
								</div>
							</td>
						</tr>
						<?php $i++;}?>
					</tbody>
			</table>
					<?php
						}
					?>
		</div>
	</div>