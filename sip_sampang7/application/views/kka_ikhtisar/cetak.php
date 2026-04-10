<!DOCTYPE html>
<html>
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
<body onLoad="window.print()">

<table class="table table-bordered m-b-0">
    <thead>
		<tr>
			<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
			<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>
							Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>Kode Pos 69213</center></th>
		</tr>
	</thead>
</table>
<hr>

<table border="0">
	<tr>
            <td colspan="7">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 7 </strong></div></td>
          </tr>
      <?php foreach ($record_kp as $kp) { ?>
	  <tr>
        <td width="178">Nama Auditan </td>
        <td width="12">:</td>
        <td width="173"><?php echo satker($kp->tujuan_satker);?></td>
        <td width="23">&nbsp;</td>
        <td width="162">KKP N0</td>
        <td width="11">:</td>
        <td width="102">&nbsp;</td>
      </tr>
      <tr>
        <td>Bidang</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Reff.Prog.N0</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nama Kegiatan</td>
        <td>:</td>
        <td><?php echo $kp->kegiatan;?></td>
        <td>&nbsp;</td>
        <td>Disusun Oleh</td>
        <td>:</td>
        <td><?php echo $this->session->userdata('nama');?></td>
      </tr>
      <tr>
        <td>Nilai Kegiatan</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Realisasi</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Direviu Ketua Tim</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->nip);?></td>
      </tr>
      <tr>
        <td>Sisa</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nama Penanggung Jawab</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->dalnis);?></td>
        <td>&nbsp;</td>
        <td>Direviu Daltu</td>
        <td>:</td>
		 <?php foreach ($record_kp as $kp) { ?>
        <td><?php echo pegawai($ttd_daltu['nip']);?></td>
		<?php }?>
      </tr>
      <tr>
        <td>Nip</td>
        <td>:</td>
        <td><?php echo $kp->dalnis;?></td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Direviu Penanggung Jawab</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->dalnis);?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Tahun Anggaran</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nilai Yang Diperiksa</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
	  <?php }?>
</table>		
		
<br>
	<hr><center><h4>KERTAS KERJA AUDIT IKHTISAR</h4></center>

<table width="100%" rules="all" border="1">
		<thead>
				<tr>
					<th width="1%">No.</th>
					<th width="25%">Prosedur</th>
					<th width="15%">Anggota Tim</th>
					<th width="6%">Rencana Waktu</th>
					<th><div align="center">Hasil Observasi</div></th>
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record2 as $r)
					 {
				?>
				<tr>
					<td><div align="center"><?php echo $i;?></div></td>
					<td><?php echo $r->prosedur;?></td>
					<td><?php echo pegawai($r->anggota);?></td>
					<td><div align="center"><?php echo $r->rencana_waktu;?> &nbsp; JP </div></td>
					<td><?php echo $r->observasi;?></td>
					
				</tr>
				<?php $i++;}?>
			</tbody>	
</table>


</body>
</html>