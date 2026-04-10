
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
		<?php
			$id_st     		=  $this->uri->segment(3);
			$tujuan_satker  =  $this->uri->segment(4);
			$tahun     =  $this->uri->segment(5);
			$sql = "SELECT id_st FROM anggaran_waktu  WHERE id_st = '". $id_st."' "; 
			$query = $this->db->query($sql);
			//var_dump($query->num_rows());
			if($query->num_rows == 0)
			{
			   echo " 
					<div class='alert alert-yellow fade show m-b-10'>
						Anda Belum Membuat Formulir Anggaran Waktu Audit 'Kegiatan' (KM 2) <a class='btn btn-primary btn-sm' href='".base_url()."anggaran_waktu/post/$id_st/$tujuan_satker/$tahun'> Input</a>
					</div>
					" ;
			}
			 else
				 {
					echo " " ;
				 }
		?>
		
		<hr>
		<?php 	foreach ($record_aw as $aw) { ?>
			<table class="table table-bordered m-b-0">
				<div class="invoice-company">
					<span class="pull-right hidden-print">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak/'.$aw->id_anggaran_waktu.'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10" target='blank'>
							<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
					</span>
				
					<span class="pull-right hidden-edit">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$aw->id_anggaran_waktu.'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10">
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
		<?php 	foreach ($record_aw as $aw) { ?>
		<table class="table table-bordered">
		
          <tr>
            <td width="929">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 1 </strong></div></td>
          </tr>
          <tr>
            <td colspan="2">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2"><div align="center"><strong>FORMULIR ANGGARAN WAKTU AUDIT</strong></div></td>
          </tr>
          <tr>
            <td colspan="2">
				<div align="center"><strong>(Hp Produktif)</strong>
				<?php
					
					$id_st     			=  $this->uri->segment(3);
					$tujuan_satker  	=  $this->uri->segment(4);
					$tahun     =  $this->uri->segment(5);
					$sql = "SELECT id_st FROM anggaran_waktu_hp  WHERE id_st = '". $id_st."' "; 
					$query = $this->db->query($sql);
					//var_dump($query->num_rows());
					if($query->num_rows == 0)
					{
					   echo " 
								<a class='btn btn-primary btn-sm' href='".base_url()."anggaran_waktu_hp/post/$aw->id_anggaran_waktu/$aw->id_kartu_penugasan/$id_st/$tujuan_satker/$tahun'> Input</a>
							" ;
					}
					 else
						 {
							echo " " ;
						 }
				?>
			
			
				</div>
			</td>
          </tr>
        </table>
		
		
				<table class="table m-b-0">
					
					<thead>
						<tr>
							<th>Nomor Objek Audit</th><th>:</th><th><div class="left"><?php echo satker($y['tujuan']);?></div></th>
						</tr>
					</thead>
					<tbody>
						<tr><td>Alamat</td><td>:</td><td><?php echo $aw->alamat;?></td></tr>
						<tr><td>Sasaran</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
						<tr><td>No. Kartu Penugasan</td><td>:</td><td>KP- 094/<?php echo $aw->no_kp;?>/434.100/<?php echo $aw->tahun ;?></td></tr>
					</tbody>
					
				</table>
				<br>
				
				<table class="table table-bordered">
				  <tr>
					<td></td>
					<td><div align="center">PERSIAPAN</div></td>
					<td><div align="center">PELAKSANAAN</div></td>
					<td><div align="center">PENYELESAIAN</div></td>
				  </tr>
				  <tr>
					<td>Dari Tanggal</td>
					<td><?php echo tgl_indo($aw->persiapan_start);?></td>
					<td><?php echo tgl_indo($aw->pelaksanaan_start);?></td>
					<td><?php echo tgl_indo($aw->penyelesaian_start);?></td>
					
				  </tr>
				  <tr>
					<td>Sampai dengan Tanggal </td>
					<td><?php echo tgl_indo($aw->persiapan_end);?></td>
					<td><?php echo tgl_indo($aw->pelaksanaan_end);?></td>
					<td><?php echo tgl_indo($aw->penyelesaian_end);?></td>
				  </tr>
				</table>
				<?php } ?>
		<p>&nbsp;</p>
		<tr>
		  <div class="alert alert-yellow fade show m-b-10">
		    <a class="btn btn-success btn-sm" href="<?php echo base_url().'kma_ketua/data/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'] ;?>">
		      <i class="glyphicon glyphicon-undo"></i>&nbsp; Kembali ke Daftar KMA
	        </a>
	      </div>	
	  </tr>
			 <?php }?>
	<?php
	}
	?>
		 
	</div>
	</div>