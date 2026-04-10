<!DOCTYPE html>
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
<body onLoad="window.print()">
	
			<table class="table table-bordered m-b-0">
				
				<thead>
					<tr>
						<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
						<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>
						Kode Pos 69213</center>						  
						</th>
					</tr>
					<tr>
				<td colspan="15">&nbsp;</td>
				<td width="55"><div align="center"><strong>KM 5</strong></div></td>
			  </tr>
				</thead>
			</table>
		<hr>
		<br>
		<center><h4>PERNYATAAN INDEPENDENSI DAN INTEGRITAS</h4></center><br>
	
	<p align="justify"> Berdasarkan Surat Tugas Bupati Sampang Nomor : <?php echo $y['no_st'];?> tanggal <?php echo tgl_indo($y['tgl_st']);?> tentang Penugasan untuk melaksanakan Pemeriksaan dan Pembinaan pada Satuan Kerja Perangkat Daerah di lingkungan Pemerintah Kabupaten Sampang, kami yang bertanda tangan di bawah ini menyatakan bahwa, kami tidak mempunyai hubungan kekerabatan, usaha dan tidak terdapat benturan kepentingan dalam melaksanakan tugas tersebut.	</p>
	<p>
	Dalam melaksanakan tugas sebagaimana disebutkan di atas, kami menyatakan:
	<ol style="list-style-type: lower-alpha;">
		<li>
		  <div align="justify">Bekerja secara profesional, penuh semangat dan menjunjung tinggi integritas, konsisten serta bertanggungjawab.</div>
		</li>
		<li>
		  <div align="justify">Mengutamakan kepentingan Negara diatas segala kepentingan lainnya.</div>
		</li>
		<li>
		  <div align="justify">Tidak menyalahgunakan kewenangan jabatan baik langsung maupun tidak langsung untuk kepentingan pribadi, kelompok maupun golongan tertentu.</div>
		</li>
		<li>
		  <div align="justify">Menjaga martabat dan menghindari diri dari perbuatan tercela.</div>
		</li>
		<li>
		  <div align="justify">Tidak menerima segala pemberian dalam bentuk apapun baik langsung maupun tidak langsung yang menyebabkan kewajiban kami menjadi bertentangan dengan pelaksanaan tugas.</div>
		</li>
		<li>
		  <div align="justify">Menjadi teladan dalam pemberantasan Korupsi, Kolusi dan Nepotisme (KKN).</div>
		</li>
		<li>
		  <div align="justify">Menjaga rahasia Negara sesuai ketentuan yang berlaku</div>
		</li>
	</ol>
	
	</p>
	
<p>Demikian Pernyataan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>
	

	<table id="table1" class="table1" width="100%">
			<thead>
				
				<tr>
					<th></th>
					<th></th>
					<th></th>
					<th>Sampang, <?php echo tgl_indo(date('Y-m-d')) ?></th>	
				</tr>
				<tr>
					<th width="4%" height="42">No.</th>
					<th>JABATAN ST</th>	
					<th>NAMA</th>
					<th>Yang Membuat Pernyataan</th>
					
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record as $r)
					 {
				?>
				<tr>
					<td height="30"><div align="center"><?php echo $i;?></div></td>
					<td><?php echo $r->jabatan_st;?></td>
					<td><?php echo pegawai ($r->nip);?> / <?php echo $r->nip;?></td>
					<td><div align="center">.......................................</div></td>
					
				</tr>
				<?php $i++;}?>
			</tbody>	
</table>	
		
</body>
</html>