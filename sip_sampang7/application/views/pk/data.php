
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
			if($this->session->userdata('level')==11)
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
				$id_st  =  $this->uri->segment(3);
		?>
		
	<div class="col-xl-6">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table m-b-0">
					<thead>
						<tr>
							<th>Nomor Surat Tugas</th><th>:</th><th><div class="left"><?php echo $y['no_st'];?></div></th>
						</tr>
					</thead>
					<tbody>
						<tr><td>Kegiatan</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>
						<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
						<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
					</tbody>
				</table>
			</div>		
		</div>
	</div>
	
	<div class="row row-space-10 m-b-20">			
		<div class="col-lg-6 col-sm-6">
			<div class="widget widget-stats bg-gradient-teal m-b-10">
				<div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
				<div class="stats-content">
					<div class="stats-number">KM 3 (Pengajuan)</div>
					<div class="stats-progress progress">
						<div class="progress-bar" style="width: 100%;"></div>
					</div>
					TUJUAN PROGRAM KERJA PENGAWASAN
					<div class="stats-link"><a href="<?php echo base_url().'pka_tujuan/data/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a></div>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-sm-6">
			<div class="widget widget-stats bg-gradient-teal m-b-10">
				<div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
				<div class="stats-content">
					<div class="stats-number">KM (</div>
					<div class="stats-progress progress">
						<div class="progress-bar" style="width: 100%;"></div>
					</div>
					PROGRAM KERJA PERENCANAAN PENGAWASAN
					<div class="stats-link"><a href="javascript:;">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a></div>
				</div>
			</div>
		</div>
<?php
}
?>
					
					
		</div>
	</div>