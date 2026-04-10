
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
				$tujuan_satker  =  $this->uri->segment(4);
				$tahun  =  $this->uri->segment(5);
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
						<tr><td>Satker</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
						<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
					</tbody>
				</table>
			</div>		
		</div>
	</div>
	
	<?php
			$id_st     		=  $this->uri->segment(3);
			$tujuan_satker  =  $this->uri->segment(4);
			$tahun     =  $this->uri->segment(5);
			$sql = "SELECT id_st FROM km6  WHERE id_st = '". $id_st."' "; 
			$query = $this->db->query($sql);
			//var_dump($query->num_rows());
			if($query->num_rows == 0)
			{
			   echo " <a class='btn btn-primary btn-sm' href='".base_url()."km6/post/$id_st/$tujuan_satker/$tahun'> Input</a>
			   
			   
			   " ;
			}
			 else
				 {
					echo "" ;
				 }
		?>
	
	
	<hr>
	nb ; cek data jika sudah di temuan sementara
			<table class="table table-bordered m-b-0">
				<div class="invoice-company">
					<span class="pull-right hidden-print">
			<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak/'.$km['id_km6'].'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10" target='blank'>
							<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
					</span>
				
					<span class="pull-right hidden-edit">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$km['id_km6'].'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10">
							<i class="fa fa-edit t-plus-1 fa-fw fa-lg"></i> Edit</a>
					</span>
					
				</div>
				<thead>
					<tr>
						<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
						<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>
						Kode Pos 69213</center>						  
						</th>
					</tr>
				</thead>
			</table>
		
		<hr>
	
	<div class="col-xl-12">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table table-bordered">
				
					  <tr>
						<td colspan="15">&nbsp;</td>
						<td width="55"><div align="center"><strong>KM 6</strong></div></td>
					  </tr>
					  <tr>
						<td colspan="16"><div align="center"><h4>NOTULENSI KESEPAKATAN</h4></div></td>
					  </tr>
				</table>
			<p align="justify"> Berdasarkan hasil rapat koordinasi antara tim pemeriksa dengan Auditi <?php echo satker ($y['tujuan']);?> pada :			</p>
			
			<table class="table m-b-0">
              <tr>
                <td width="15%">Hari</td>
                <td width="1%">:</td>
                <td><?php echo date('l', strtotime($km['waktu_rapat_koordinasi']));?> </td>
                <td>
					<?php $daftar_hari = array(
						 'Sunday' => 'Minggu',
						 'Monday' => 'Senin',
						 'Tuesday' => 'Selasa',
						 'Wednesday' => 'Rabu',
						 'Thursday' => 'Kamis',
						 'Friday' => 'Jumat',
						 'Saturday' => 'Sabtu'
						);
						$date="2012/05/03";
						$namahari = date('l', strtotime($date));

						echo $daftar_hari[$namahari]; 
					?>
				</td>
              </tr>
              <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td>Waktu</td>
                <td>:</td>
                <td>&nbsp;</td>
              </tr>
            </table>
			<p align="justify">&nbsp;</p>
			<div class="row">
				<!-- begin col-8 -->
				<div class="col-xl-6">
					<table border="1">
					  <tr>
						<td>Hari</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					</table>
				</div>
				
				<div class="col-xl-6">
					<table border="1">
					  <tr>
						<td>Hari</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					</table>
					
				</div>
				<!-- end col-4 -->
			</div>
			<!-- end row -->
			
			
			
			
			
			<?php } ?>
			</div>
		</div>
	</div>

									
		</div>
	</div>