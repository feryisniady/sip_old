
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
		
	<div class="col-xl-12">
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
		<div class="col-lg-3 col-sm-6">
			<div class="widget widget-stats bg-gradient-teal m-b-10">
				<div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
				<div class="stats-content">
					<div class="stats-number">KM 1</div>
					<div class="stats-progress progress">
						<div class="progress-bar" style="width: 100%;"></div>
					</div>
					Kartu Penugasan
					<div class="stats-link">
						<a href="<?php echo base_url().'kartu_penugasan/data/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>">View Detail<i class="fa fa-arrow-alt-circle-right"></i></a>
					</div>
				</div>
			</div>
		</div>
		
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM kartu_penugasan  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KM 2</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Formulir Anggaran Waktu Audit
									<div class='stats-link'><a href='".base_url()."anggaran_waktu/data/$id_st/$tujuan/$tahun'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					
					
					
					" ;
				 }
		?>
		
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM kartu_penugasan  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KM 3</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Program Kerja Audit (PKA)
									<div class='stats-link'><a href='".base_url()."no_pka_audit/data/$id_st/$tujuan/$tahun'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					
					
					
					" ;
				 }
		?>
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM pka_audit_dalnis_fix  WHERE id_st = '". $id_st."' "; 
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
									Check List Penyelesaian Penugasan Perencanaan Pengawasan
									<div class='stats-link'><a href='".base_url()."km4/cetak_kt/$id_st/$tujuan/$tahun' target='blank'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					
					
					
					
					" ;
				 }
		?>
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM pka_audit_dalnis_fix  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KM 5</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Pernyataan Independensi dan Integritas
									<div class='stats-link'><a href='".base_url()."st/km5/$id_st/$tujuan/$tahun' target='blank'>View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					" ;
				 }
		?>
		
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM rekomendasi_fix  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KKA Anggota</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Temuan & Rekomendasi Anggota Tim
									<div class='stats-link'><a href='".base_url()."no_pka_audit/ketua/$id_st/$tujuan/$tahun' >View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					" ;
				 }
		?>
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM rekomendasi_fix  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KM 8</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Notisi Pemeriksaan
									<div class='stats-link'><a href='".base_url()."no_pka_audit/notisi_ketua/$id_st/$tujuan/$tahun' >View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					" ;
				 }
		?>
		
		<?php
			$id_st    =  $this->uri->segment(3);
			$tujuan    =  $this->uri->segment(4);
			$tahun    =  $this->uri->segment(5);
			$sql 	= "SELECT id_st FROM rekomendasi_fix  WHERE id_st = '". $id_st."' "; 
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
									<div class='stats-number'>KM 9</div>
									<div class='stats-progress progress'>
										<div class='progress-bar' style='width: 100%;'></div>
									</div>
									Berita Acara
									<div class='stats-link'><a href='".base_url()."no_pka_audit/berita_acara/$id_st/$tujuan/$tahun' >View Detail <i class='fa fa-arrow-alt-circle-right'></i></a></div>
								</div>
							</div>
						</div>
					" ;
				 }
		?>
		
	
	
	<?php
		}
	?>
			
		</div>
	</div>