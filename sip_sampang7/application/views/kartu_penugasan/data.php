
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
		<?php
			$id_st     		=  $this->uri->segment(3);
			$tujuan_satker  =  $this->uri->segment(4);
			$tahun     =  $this->uri->segment(5);
			$sql = "SELECT id_st FROM kartu_penugasan  WHERE id_st = '". $id_st."' "; 
			$query = $this->db->query($sql);
			//var_dump($query->num_rows());
			if($query->num_rows == 0)
			{
			   echo " 
					<div class='alert alert-yellow fade show m-b-10'>
						Anda Belum Membuat Kartu Penugasan (KM 1) <a class='btn btn-primary btn-sm' href='".base_url()."kartu_penugasan/post/$id_st/$tujuan_satker/$tahun'> Input</a>
					</div>
					" ;
			}
			 else
				 {
					echo " " ;
				 }
		?>
		
		<hr>
		<?php 	foreach ($record_kp as $kp) { ?>
			<table class="table table-bordered m-b-0">
				<div class="invoice-company">
					<span class="pull-right hidden-print">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/word/'.$kp->id_kartu_penugasan.'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10" target='blank'>
							<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Cetak Word</a>
					</span>
					
					<span class="pull-right hidden-print">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak/'.$kp->id_kartu_penugasan.'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10" target='blank'>
							<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
					</span>
				
					<span class="pull-right hidden-edit">
						<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$kp->id_kartu_penugasan.'/'.$y['id_st'].'/'.$y['tujuan'].'/'.$y['tahun'];?>" class="btn btn-sm btn-white m-b-10">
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
		<?php } ?>
		<hr>
		
		<table class="table table-bordered">
		<?php 	foreach ($record_kp as $kp) { ?>
          <tr>
            <td colspan="15">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 1 </strong></div></td>
          </tr>
          <tr>
            <td colspan="16">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="16"><div align="center"><strong>KARTU PENUGASAN</strong></div></td>
          </tr>
          <tr>
            <td colspan="16"><div align="center"><strong>Nomor : KP- 094/<?php echo $kp->no_kp;?>/434.100/<?php echo $tahun ?></strong></div></td>
          </tr>
          <tr>
            <td width="20">1.</td>
            <td width="30">a.</td>
            <td width="393">Nama  Penugasan</td>
            <td width="10">:</td>
            <td colspan="12"><?php echo $kp->kegiatan;?></td>
          </tr>
          <tr>
            <td>2.</td>
            <td>a.</td>
            <td>Nama Auditi</td>
            <td>:</td>
            <td colspan="12"><?php echo satker($kp->tujuan_satker);?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>b.</td>
            <td>Alamat dan Nomor Telepon</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->alamat;?></td>
          </tr>
          <tr>
            <td>3.</td>
            <td>a.</td>
            <td>PKPT No.</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->no_pkpt;?></td>
          </tr>
          <tr>
            <td>4.</td>
            <td>a..</td>
            <td>Program Audit</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->program;?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>b.</td>
            <td>Sasaran Audit</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->sasaran;?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>c.</td>
            <td>Tujuan Audit</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->tujuan;?></td>
          </tr>
          <tr>
            <td>5.</td>
            <td>a.</td>
            <td>Laporan Dikirim Kepada</td>
            <td>:</td>
            <td colspan="12"><?php echo pegawai ($kp->irban);?></td>
          </tr>
          <tr>
            <td>6.</td>
            <td>a.</td>
            <td>Pengawas Audit</td>
            <td>:</td>
            <td colspan="12"><?php echo pegawai ($kp->dalnis);?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>b.</td>
            <td>Ketua Tim Audit</td>
            <td>:</td>
            <td colspan="12"><?php echo pegawai ($kp->nip);?></td>
          </tr>
          <tr>
            <td>7.</td>
            <td colspan="2">Audit Dilakukan Dengan Surat Tugas</td>
            <td colspan="13">&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Nomor</td>
            <td>:</td>
            <td colspan="12"><?php echo $kp->no_st;?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Tanggal</td>
            <td>:</td>
            <td colspan="12"><?php echo tgl_indo($kp->tgl_st);?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Dimulai pada tanggal </td>
            <td>:</td>
            <td colspan="12"><?php echo tgl_indo($kp->start);?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Direncanakan selesai pada tanggal</td>
            <td>:</td>
            <td colspan="12"><?php echo tgl_indo($kp->end);?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Selesai pada tanggal</td>
            <td>:</td>
            <td colspan="12"><?php echo tgl_indo($kp->realisasi_waktu);?></td>
          </tr>
          <tr>
            <td>8.</td>
            <td colspan="2">Kunjungan Pengendali Teknis ke lapangan dan reviu Pengendali Teknis:</td>
            <td>:</td>
            <td colspan="12"><?php echo tgl_indo($kp->rencana_kunjungan);?></td>
          </tr>
		 
		   
		 
          <tr>
            <td>9.</td>
            <td colspan="2">Anggaran Waktu hari produktif Tim Audit:</td>
            <td colspan="13">&nbsp;</td>
          </tr>
		
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Dilaksanakan oleh : </td>
            <td>&nbsp;</td>
            <td width="165">&nbsp;</td>
            <td colspan="4"><div align="center">Anggaran Waktu</div></td>
            <td width="4">&nbsp;</td>
            <td colspan="4"><div align="center">Realisasi</div></td>
            <td colspan="2">&nbsp;</td>
          </tr>
		    <?php
				$i=1;
				foreach ($record2 as $r)
				{
			?>
          <tr>
            <td>&nbsp;</td>
            <td><?php echo $i;?></td>
            <td><?php echo $r->jabatan_st;?></td>
            <td>:</td>
            <td><?php echo pegawai($r->nip);?></td>
            <td width="49">&nbsp; JP</td>
            <td width="14">/</td>
            <td width="34">*6,6</td>
            <td width="73">hari/jam</td>
            <td>&nbsp;</td>
            <td width="27">JP</td>
            <td width="18">/</td>
            <td width="40">*6,6</td>
            <td width="52">hari/jam</td>
            <td colspan="2">&nbsp;</td>
          </tr>
		   <?php $i++;}?>
		  
		  
           <tr>
             <td>10.</td>
             <td colspan="2">Rencana mulai audit (RMA) bulan</td>
             <td>:</td>
             <td colspan="12"><?php echo mst_bulan($kp->rencana_rma_bulan);?></td>
           </tr>
		    
           <tr>
             <td>&nbsp;</td>
             <td colspan="2">Realisasi mulai audit bulan</td>
             <td>:</td>
             <td colspan="12"><?php echo mst_bulan($kp->realisasi_rma_bulan);?></td>
           </tr>
           <tr>
             <td>&nbsp;</td>
             <td colspan="2">Rencana Penerbitan Laporan (RPL) bulan</td>
             <td>:</td>
             <td colspan="12"><?php echo mst_bulan($kp->rencana_rpl_bulan);?></td>
           </tr>
           <tr>
             <td>&nbsp;</td>
             <td colspan="2">Realisasi Penerbitan Laporan (RPL) bulan</td>
             <td>&nbsp;</td>
             <td colspan="12">&nbsp;</td>
           </tr>
           <tr>
             <td>11.</td>
             <td colspan="2">Konsep laporan direncanakan selesai selambat-lambatnya pada tanggal</td>
             <td>:</td>
             <td colspan="12"><?php echo $kp->rencana_konsep_rpl ;?></td>
           </tr>
          <tr>
            <td>&nbsp;</td>
            <td colspan="2">Realisasi konsep laporan diselesaikan  pada tanggal</td>
            <td>:</td>
            <td colspan="12">&nbsp;</td>
          </tr>
        </table>
		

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