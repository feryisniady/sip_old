<!DOCTYPE html>
<html>
<link href="<?php echo base_url()?>template/assets/css/apple/app.min.css" rel="stylesheet">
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
		
		.noBorder {
    border:none !important;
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

<br>
<table class="table table-bordered m-b-0">
    <thead>
		<tr>
			<th class="noBorder" width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
			<th class="noBorder"><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>
							Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>Kode Pos 69213</center></th>
		</tr>
	</thead>
</table>

<hr>
	<br><center><h3>REKAPITULASI JUMLAH REKOMENDASI BERDASARKAN KODE REKOMENDASI TAHUN <?php echo $this->uri->segment(3) ;?></h3></center><br>
	
	<table id="example1" class="table table-bordered table-striped">
		
		<tr>
			<th width="44" rowspan="2" align="center" ><div align="center">Kode Rekomendasi</div></th>
			<th width="522" rowspan="2" align="center" >Sub Kelompok Rekomendasi</th>
			<th width="104" rowspan="2" align="center" ><div align="center">Rekomendasi</div></th>
		</tr>
		<tr></tr> 
		<tr>
			<td align="center"><div align="center">01</div></td>
			<td align="center" ><div align="left">Penyetoran ke Kas Negara.</div></td>
			<td><div align="center"><?php echo "$rec_1"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">02</div></td>
			<td align="center" ><div align="left">Pengembalian barang kepada Negara.</div></td>
			<td><div align="center"><?php echo "$rec_2"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">03</div></td>
			<td align="center" ><div align="left">Perbaikan fisik barang/jasa dalam proses pembangunan atau penggantian barang/jasa oleh rekanan.</div></td>
			<td><div align="center"><?php echo "$rec_3"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">04</div></td>
			<td align="center" ><div align="left">Penghapusan barang milik Negara/Daerah.</div></td>
			<td><div align="center"><?php echo "$rec_4"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">05</div></td>
			<td align="center" ><div align="left">Pelaksanaan sanksi administrasi kepegawaian.</div></td>
			<td><div align="center"><?php echo "$rec_5"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">06</div></td>
			<td align="center" ><div align="left">Perbaikan laporan dan penerbitan administrasi/kelengkapan administrasi.</div></td>
			<td><div align="center"><?php echo "$rec_6"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">07</div></td>
			<td align="center" ><div align="left">Perbaikan sistem dan prosedur akuntansi dan pelaporan.</div></td>
			<td><div align="center"><?php echo "$rec_7"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">08</div></td>
			<td align="center" ><div align="left">Peningkatan kualitas dan kuantitas sumber daya manusia pendukung sistem pengendalian.</div></td>
			<td><div align="center"><?php echo "$rec_8"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">09</div></td>
			<td align="center" ><div align="left">Perubahan atau perbaikan prosedur, peraturan dan kebijakan.</div></td>
			<td><div align="center"><?php echo "$rec_9"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">10</div></td>
			<td align="center" ><div align="left">Perubahan atau perbaikan struktur organisasi.</div></td>
			<td><div align="center"><?php echo "$rec_10"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">11</div></td>
			<td align="center" ><div align="left">Koordinasi antar instansi termasuk juga penyerahan penanganan kasus kepada instansi yang berwenang.</div></td>
			<td><div align="center"><?php echo "$rec_11"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">12</div></td>
			<td align="center" ><div align="left">Pelaksanaan penelitian oleh tim khusus atau audit lanjutan oleh unit pengawas intern.</div></td>
			<td><div align="center"><?php echo "$rec_12"?></div></td>
		<tr>
			<td align="center"><div align="center">13</div></td>
			<td align="center" ><div align="left">Pelaksanaan sosialisasi.</div></td>
			<td><div align="center"><?php echo "$rec_13"?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">14</div></td>
			<td align="center" ><div align="left">Lain-lain.</div></td>
			<td><div align="center"><?php echo "$rec_14"?></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" ><div align="center"><strong>Jumlah</strong></div></td>
			<td><div align="center"><?php echo "$total_rek"?></div></td> 
		</tr>
	</table>		
	



</body>
</html>