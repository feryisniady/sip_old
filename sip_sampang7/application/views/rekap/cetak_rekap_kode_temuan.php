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
	<br><center><h3>REKAPITULASI JUMLAH TEMUAN BERDASARKAN KODE TEMUAN TAHUN <?php echo $this->uri->segment(3) ;?></h3></center><br>
	
	<table id="" class="table table-bordered">
		<tr>
			<th width="44" rowspan="2" align="center" ><div align="center"><span class="style4">NO.</span></div></th>
			<th width="522" rowspan="2" align="center" ><span class="style4">SUB KELOMPOK TEMUAN</span></th>
			<th rowspan="2" align="center" ><div align="center"><span class="style4">KODE TEMUAN</span></div></th>
		</tr>
		<tr>
			<td align="center"><div align="center"><strong>TOTAL</strong></div></td>
			<td align="center"><div align="center"><strong>NILAI RP</strong></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" ><div align="left"><strong>Temuan Ketidakpatuhan Terhadap Peraturan</strong></div></td>
			<td><div align="center"><strong>1.00</strong></div></td>
			<td colspan="2" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td align="center" >
				<div align="left">Kerugian Negara / Daerah atau kerugian Negara / Daerah yang terjadi pada perusahaan milik Negara / Daerah</div>
			</td>
			<td><div align="center">1.01</div></td>
			<td><div align="center"><?php echo "$rec_101"?></div></td>
			<td><div align="center"><?php echo rupiah ($N101['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td align="center" >
				<div align="left">Potensi kerugian Negara / Daerah atau kerugian Negara / Daerah yang terjadi pada perusahaan milik Negara / Daerah</div>
			</td>
			<td><div align="center">1.02</div></td>
			<td><div align="center"><?php echo "$rec_102"?></div></td>
			<td><div align="center"><?php echo rupiah ($N102['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Kekurangan penerimaan Negara / daerah atau perusahaan milik Negara / Daerah</td>
			<td><div align="center">1.03</div></td>
			<td><div align="center"><?php echo "$rec_103"?></div>
			<td><div align="center"><?php echo rupiah ($N103['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">4</div></td>
			<td>Administrasi</td>
			<td><div align="center">1.04</div></td>
			<td><div align="center"><?php echo "$rec_104"?></div>
			<td><div align="center"><?php echo rupiah ($N104['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">5</div></td>
			<td>Indikasi Tindak Lanjut</td>
			<td><div align="center">1.05</div></td>
			<td><div align="center"><?php echo "$rec_105"?></div>
			<td><div align="center"><?php echo rupiah ($N105['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><div align="center"><strong>Sub Total Kejadian</strong></div></td>
			<td><div align="center"><?php echo "$rec_T10"?></div>
			<td><div align="center"><?php echo rupiah ($T1['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td><strong>Temuan Kelemahan Sistem Pengendalian Intern</strong></td>
			<td><div align="center"><strong>2.00</strong></div></td>
			<td colspan="2"></td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td>Kelemahan sistem pengendalian akuntansi dan pelaporan</td>
			<td><div align="center">2.01</div></td>
			<td><div align="center"><?php echo "$rec_201"?></div></td>
			<td><div align="center"><?php echo rupiah ($N201['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td>Kelemahan sistem pengendalian pelaksanaan anggaran pendapatan dan belanja</td>
			<td><div align="center">2.02</div></td>
			<td><div align="center"><?php echo "$rec_202"?></div></td>
			<td><div align="center"><?php echo rupiah ($N202['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Kelemahan struktur pengendalian intern</td>
			<td><div align="center">2.03</div></td>
			<td><div align="center"><?php echo "$rec_203"?></div></td>
			<td><div align="center"><?php echo rupiah ($N203['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><div align="center"><strong>Sub Total Kejadian</strong></div></td>
			<td><div align="center"><?php echo "$rec_T20"?></div></td>
			<td><div align="center"><?php echo rupiah ($T20['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td><strong>Temuan 3 E</strong></td>
			<td><div align="center"><strong>3.00</strong></div></td>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td>Ketidakhematan / pemborosan / ketidakekonomisan</td>
			<td><div align="center">3.01</div></td>
			<td><div align="center"><?php echo "$rec_301"?></div></td>
			<td><div align="center"><?php echo rupiah ($N301['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td>Ketidakefisienan</td>
			<td><div align="center">3.02</div></td>
			<td><div align="center"><?php echo "$rec_302"?></div></td>
			<td><div align="center"><?php echo rupiah ($N302['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Ketidakefektifan</td>
			<td><div align="center">3.03</div></td>
			<td><div align="center"><?php echo "$rec_303"?></div></td>
			<td><div align="center"><?php echo rupiah ($N303['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><strong>Sub Total Kejadian</strong></td>
			<td><div align="center"><?php echo "$rec_T30"?></div></td>
			<td><div align="center"><?php echo rupiah ($T30['jml_nilai']);?></div></td>
			<tr>
				<td colspan="3" align="center"><strong>Jumlah Kejadian</strong></td>
				<td><div align="center"><?php echo "$rec_total"?></div></td>
				<td><div align="center"><?php echo rupiah ($TF['jml_nilai']);?></div></td>
			</tr>
	</table>	
	



</body>
</html>