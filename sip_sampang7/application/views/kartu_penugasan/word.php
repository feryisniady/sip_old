<!DOCTYPE html>

<?php 
header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=Kartu Penugasan.doc");
?>


<html lang="en">
<head>
	
	<style type="text/css" >
		body
		{
			font-family: sans-serif;
			font-size: 14px;
		}
		th{
			padding: 5px;
			font-weight: bold;
			font-size: 14px;
		}
		td{
			font-size: 12px;
		}
		h2{
			text-align: center;
			margin-bottom: 13px;
		}
		table td, table td * {
		vertical-align: top;
	}
		  
	</style>

	<style type="text/css" media="print">
		.page-break  { display:block; page-break-before:always; }
		@page{ 
margin:0px auto;

}
	</style>
</head>
<body>
	<table class="table table-bordered m-b-0">
		<thead>
			<tr>
				<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="95" height="95"/></th>
				<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>
				Kode Pos 69213</center>						  
				</th>
			</tr>
		</thead>
	</table>
	<hr>
		
		<table class="table table-bordered m-b-0">
		<?php 	foreach ($record_kp as $kp) { ?>
          <tr>
            <td colspan="15">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 1 </strong></div></td>
          </tr>
          
          <tr>
            <td colspan="16"><div align="center"><strong>KARTU PENUGASAN</strong></div></td>
          </tr>
          <tr>
            <td colspan="16"><div align="center"><strong>Nomor : KP- 094/<?php echo $kp->no_kp;?>/434.100/<?php echo $kp->tahun ; ?></strong></div></td>
          </tr>
          <tr>
            <td colspan="16">&nbsp;</td>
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
		<br>
	      
	    <table class="table table-bordered m-b-0">
          <tr>
            <td width="17">&nbsp;</td>
            <td width="209">Sampang, </td>
            <td width="246">Sampang, </td>
            <td width="261">Sampang, </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>SEKRETARIS</td>
            <td>PENGENDALI TEKNIS </td>
            <td>KETUA TIM </td>
          </tr>
          <tr>
            <td height="43">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td></td>
            <td>
				<u>	
					<?php echo $ses['nama'];?>
				</u>
			</td>
            <td><u><?php echo pegawai($kp->dalnis) ;?></u></td>
            <td><u><?php echo pegawai($kp->nip) ;?></u></td>
          </tr>
          <tr>
            <td></td>
            <td>NIP.
					<?php 
						//nama sekretaris inpektorat
						echo $ses['nip'];
					?>
			</td>
            <td>NIP.<?php echo $kp->dalnis ;?></td>
            <td>NIP.<?php echo $kp->nip ;?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td width="209">Sampang, </td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>an.INSPEKTUR</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td height="43">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td><?php 
						//nama inpektur
						echo $ses['nama'];
					?>
			</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>NIP.<?php 
						//nama inpektur
						echo $ses['nip'];
					?></td></td>
            <td>&nbsp;</td>
          </tr>
        </table>
		<?php }?>
</body>
</html>