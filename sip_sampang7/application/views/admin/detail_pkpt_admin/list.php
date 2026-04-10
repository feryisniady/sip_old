
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo $title;?></li>
	</ol>
	<h1 class="page-header"><small><?php echo $title;?></small></h1>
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
			$id_pkpt          =  $this->uri->segment(4);
		?>
		<div class="col-xl-6">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<thead>
							<tr>
								<th>Nomor PKPT</th><th>:</th><th><div class="left"><?php echo $y['no_pkpt'];?></div></th>
							</tr>
						</thead>
						<tbody>
							<tr><td>Tanggal PKPT</td><td>:</td><td><?php echo tgl_indo($y['tgl_pkpt']);?></td></tr>
							<tr><td>Tahun</td><td>:</td><td><?php echo $y['tahun'];?></td></tr>
							
						</tbody>
					</table>
				</div>		
			</div>
		</div>
		<p>
		<a href="<?php echo base_url('admin/detail_pkpt_admin/tambah/'.$y['id_pkpt']) ?>" class="btn btn-primary">
			<i class="fa fa-plus"></i> Tambah Kegiatan</a>
		</p>
		
			<hr>
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No.</th>
						<th>PELAKSANA KEGIATAN</th>
						<th>KEGIATAN</th>
						<th>SATKER</th>
						<th>RENCANA</th>
						<th>EDIT/HAPUS</th>	
						<th>STATUS PENUGASAN</th>	
					</tr>
				</thead>
				<tbody>
						<?php 	$i=1; foreach ($record as $r)
							{
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $r->title;?></td>
							<td><?php echo $r->description;?></td>
							<td><?php echo satker($r->tujuan);?></td>
							<td><?php echo tgl_indo ($r->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo ($r->end);?></td>
							<td>
								<div align="center">
									<a href="<?php echo base_url('admin/detail_pkpt_admin/edit/'.$r->ID) ?>"class="btn btn-warning m-r-5 m-b-5"><i class="fa fa-edit"></i></a>
									<?php include('delete.php') ?>
								</div>
							</td>
							
							<td>
								<?php if(CariJmltim_penugasan($r->ID) == 0) { ?> 
									<a href="<?php echo base_url('admin/pkpt_pegawai_admin/post/'.$r->ID.'/'.$r->id_pkpt) ?>"class="btn btn-success btn-sm"><i class="glyphicon glyphicon-user">Setup Tim</i></i></a>
												
												
									<?php } else {echo " 
											<span class='label label-warning'>Terdapat Tim Penugasan</span>
											";} 
									?>	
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