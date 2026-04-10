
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
							<th>Nama Unit Kerja</th><th>:</th><th><div class="left"><?php echo mst_unit_kerja($y['nama_unit_kerja']);?></div></th>
						</tr>
					</thead>
					<tbody>
						<tr><td>Nomor Surat Tugas</td><td>:</td><td><?php echo $y['no_st'];?></td></tr>
						<tr><td>Kegiatan</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>
						<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
						<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
					</tbody>
				</table>
			</div>		
		</div>
	</div>
	<div class="row row-space-10 m-b-20">			
		<?php
			//Reviu PKA
			$id_st    =  $this->uri->segment(3);
			$tujuan_satker    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM pka_audit_dalnis  WHERE id_st = '". $id_st."' "; 
			$query 	= $this->db->query($sql);
			if($query->num_rows == 0)
			{
			   echo " <div class='col-lg-4 col-sm-6'>
						<div class='note note-warning note-with-right-icon m-b-10'>
							<div class='note-content text-right'>
								<h4><b>Note</b></h4>
									<p>Ketua Tim Belum mengirimkan Konsep Pengajuan PKA Audit kepada Anda. Harap Anda menghubungi Ketua Tim Anda</p>
							</div>
							<div class='note-icon'><i class='fa fa-frown'></i></div>
						</div>
						</div>
					" ;
			}
			 else
				 {
					echo " 
						<div class='col-lg-3 col-sm-6'>
							<div class='widget widget-stats bg-gradient-teal m-b-10'>
								<div class='stats-icon stats-icon-lg'><i class='fa fa-globe fa-fw'></i></div>
								<div class='stats-content'>
									<div class='stats-number'>KM 3</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Reviu Program Kerja Audit (PKA)
									<div class='stats-link'><a href='".base_url()."no_pka_audit/dalnis/$id_st/$tujuan_satker/$tahun'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					" ;
				 }
		?>
		
		<?php
			// KM 4
			$id_st    =  $this->uri->segment(3);
			$tujuan_satker    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st, status FROM pka_audit_dalnis_fix  WHERE id_st = '$id_st' AND status='2' "; 
			$query 	= $this->db->query($sql);
			if($query->num_rows == 0)
			{
			   echo " " ;
			}
			 else
				 {
					echo " 
						<div class='col-lg-3 col-sm-6'>
							<div class='widget widget-stats bg-gradient-teal m-b-10'>
								<div class='stats-icon stats-icon-lg'><i class='fa fa-globe fa-fw'></i></div>
								<div class='stats-content'>
									<div class='stats-number'>KM 4</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									LEMBAR PERENCANAAN PENGAWASAN
									<div class='stats-link'><a href='".base_url()."km4/data/$id_st/$tujuan_satker/$tahun'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					" ;
				 }
		?>
		
		
		<?php
			// KM 4
			$id_st    =  $this->uri->segment(3);
			$tujuan_satker    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st, status FROM pka_audit_dalnis_fix  WHERE id_st = '$id_st' "; 
			$query 	= $this->db->query($sql);
			if($query->num_rows == 0)
			{
			   echo " " ;
			}
			 else
				 {
					echo " 
						<div class='col-lg-3 col-sm-6'>
							<div class='widget widget-stats bg-gradient-teal m-b-10'>
								<div class='stats-icon stats-icon-lg'><i class='fa fa-globe fa-fw'></i></div>
								<div class='stats-content'>
									<div class='stats-number'>KM 6</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									NOTULENSI KESEPAKATAN
									<div class='stats-link'><a href='".base_url()."km6/data/$id_st/$tujuan_satker/$tahun'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					" ;
				 }
		?>
		
	
			
		</div>
	</div>