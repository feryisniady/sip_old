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
				<th width="10%"><center>KM 3 B</center></th>
			</tr>
	</thead>
</table>
<hr>

<table border="0">
	<?php foreach ($record as $r) { ?>
			<tr>
				<td>Nomor Surat Tugas</td>
				<td>:</td>
				<td><?php echo $NO['no_st'];?></td>
			</tr>
			<tr>
				<td>Nomor PKA</td>
				<td>:</td>
				<td><?php echo $NO['no_pka_audit'];?>/PKA/<?php echo $r->tahun;?></td>
			</tr>
			<tr>
				<td width="35%">Nama Obyek Penugasan</td>
				<td>:</td>
				<td><?php echo satker ($kp['tujuan_satker']);?></td>
	  </tr>
			<tr>
				<td>Alamat</td>
				<td>:</td>
				<td><?php echo $kp['alamat'];?></td>
			</tr>
			<tr>
				<td>Sasaran</td>
				<td>:</td>
				<td><?php echo $kp['sasaran'];?></td>
			</tr>
			<?php }?>				
		
</table>
		<br><center><h3>PROGRAM KERJA PELAKSANAAN PENGAWASAN (DRAFT)</h3></center><br>
		
		<table width="100%" rules="all" border="1">   
		 <tr>
            <td colspan="3" rowspan="2"><div align="center">Uraian, tujuan dan prosedur pemeriksaan</div></td>
            <td colspan="2"><div align="center">Rencana</div></td>
            <td colspan="2"><div align="center">Realisasi</div></td>
            <td rowspan="2"><div align="center">Ref KKP </div></td>
          </tr>
          <tr>
            <td width="16%"><div align="center">Dilaksanakan oleh</div></td>
            <td width="15%"><div align="center">Anggaran Waktu </div></td>
            <td width="16%"><div align="center">Dilaksanakan oleh</div></td>
            <td width="15%"><div align="center">Anggaran Waktu </div></td>
          </tr>
          <tr>
            <td colspan="3"><div align="center">1</div></td>
            <td><div align="center">2</div></td>
            <td><div align="center">3</div></td>
            <td><div align="center">4</div></td>
            <td><div align="center">5</div></td>
            <td width="4%"><div align="center">6</div></td>
          </tr>
          <tr>
            <td width="2%">&nbsp;</td>
            <td colspan="2">Tujuan</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
			<td colspan="2"><?php echo $kp['tujuan'];?></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="3%">&nbsp;</td>
            <td width="29%">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td colspan="2">Prosedur</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
		   
		  <?php
				$i=1;
				foreach ($record2 as $r)
				{
			?>
          <tr>
            <td>&nbsp;</td>
            <td><?php echo $i;?></td>
            <td><?php echo $r->prosedur;?></td>
            <td><?php echo pegawai($r->rencana_anggota);?></td>
            <td><div align="center"><?php echo $r->rencana_waktu;?> &nbsp; JP </div></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
		  	<?php $i++;}?>
</table>		

<br>		

<table border="0">
		<tr>
			  <td width="101">&nbsp;</td>
			  <td width="229"><div align="center">Sampang,</div></td>
			  <td width="117"><div align="center"></div></td>
			  <td width="223"><div align="center">Sampang,</div></td>
			  <td width="73">&nbsp;</td>
		  </tr>
			<tr>
			  <td>&nbsp;</td>
			  <td><div align="center">Pengendali Teknis </div></td>
			  <td><div align="center"></div></td>
			  <td><div align="center">Ketua Tim, </div></td>
			  <td>&nbsp;</td>
		  </tr>
			<tr>
			  <td height="45">&nbsp;</td>
			  <td><div align="center"></div></td>
			  <td><div align="center"></div></td>
			  <td><div align="center"></div></td>
			  <td>&nbsp;</td>
		  </tr>
			<tr>
			  <td>&nbsp;</td>
			  <td><div align="center"><?php echo pegawai ($ttd_dalnis['nip']);?></div></td>
			  <td><div align="center"></div></td>
			  <td><div align="center"><?php echo pegawai ($ttd_ketua['nip']);?></div></td>
			  <td>&nbsp;</td>
		  </tr>
			<tr>
				<td>&nbsp;</td>
				<td><div align="center">NIP.<?php echo $ttd_dalnis['nip'];?></div></td>
				<td><div align="center"></div></td>
				<td><div align="center">NIP.<?php echo $ttd_ketua['nip'];?></div></td>
				<td>&nbsp;</td>
			</tr>
</table>


</body>
</html>