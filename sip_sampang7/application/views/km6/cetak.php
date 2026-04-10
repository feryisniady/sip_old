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
	<style type="text/css" media="print">
		.page-break  { display:block; page-break-before:always; }
		@page{ 
		margin:0px auto;
		}
	</style>
	<style type="text/css">
	.tg  {border-collapse:collapse;border-spacing:0;}
	.tg td{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
	  overflow:hidden;padding:10px 5px;word-break:normal;}
	.tg th{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
	  font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
	.tg .tg-0lax{text-align:left;vertical-align:top}
	</style>
</head>
<body onLoad="window.print()">
	<?php 	foreach ($record_km4 as $K) { ?>
			<table class="table table-bordered m-b-0">
				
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
				
		<table class="table table-bordered m-b-0">
			  <tr>
				<td colspan="15">&nbsp;</td>
				<td width="55"><div align="center"><strong>KM 4</strong></div></td>
			  </tr>
			  <tr>
				<td colspan="16"><div align="center"><strong>LEMBAR PERENCANAAN PENGAWASAN</strong></div></td>
			  </tr>
			  <tr>
				<td width="20">1.</td>
				<td width="30">&nbsp;</td>
				<td width="393">Dasar Penugasan</td>
				<td width="10">:</td>
				<td width="476" colspan="12"><?php echo $K->dasar_penugasan;?>
				</td>
			  </tr>
			  <tr>
				<td>2.</td>
				<td>&nbsp;</td>
				<td>Jenis Penugasan</td>
				<td>:</td>
				 <td width="476" colspan="12"><?php echo $K->jenis_penugasan;?></td>
			  </tr>
			  <tr>
				<td>3.</td>
				<td>&nbsp;</td>
				<td>Tujuan Pengawasan</td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo $K->tujuan_pengawasan;?></td>
			  </tr>
			  <tr>
				<td>4.</td>
				<td>&nbsp;</td>
				<td>Sasaran/Ruang Lingkup</td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo $K->sasaran;?></td>
			  </tr>
			  <tr>
				<td>5.</td>
				<td>&nbsp;</td>
				<td>Periode Pengawasan</td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo tgl_indo($K->start);?> s.d <?php echo tgl_indo($K->end);?></td>
			  </tr>
			  <tr>
				<td>6.</td>
				<td>&nbsp;</td>
				<td>Objek Pengawasan </td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo satker($K->tujuan_satker);?></td>
			  </tr>
			  <tr>
				<td>7.</td>
				<td>&nbsp;</td>
				<td>Alamat</td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo $K->alamat;?></td>
			  </tr>
			  <tr>
				<td>8.</td>
				<td>&nbsp;</td>
				<td>Nomor Kartu Penugasan </td>
				<td>:</td>
				<td width="476" colspan="12"><?php echo $K->no_kp;?></td>
			  </tr>
			  <tr>
				<td>9.</td>
				<td>&nbsp;</td>
				<td>Auditor</td>
				<td>&nbsp;</td>
				<td colspan="12">&nbsp;</td>
			  </tr>
			  <tr>
				<td>&nbsp;</td>
				<td>-</td>
				<td>Pengendali Teknis </td>
				<td>&nbsp;</td>
				<td width="476" colspan="12"><?php echo pegawai($K->dalnis);?></td>
			  </tr>
			  <tr>
				<td>&nbsp;</td>
				<td>-</td>
				<td>Ketua Tim </td>
				<td>&nbsp;</td>
				<td width="476" colspan="12"><?php echo pegawai($K->ketua_tim);?></td>
			  </tr>
			  <tr>
				<td>10.</td>
				<td>&nbsp;</td>
				<td>Status Ketua Tim Pada Penugasan Sebelumnya</td>
				<td>&nbsp;</td>
				<td width="476" colspan="12"><?php echo $K->status_ketua_tim;?></td>
			  </tr>
			  <tr>
				<td>11.</td>
				<td>&nbsp;</td>
				<td>Disetujui Irban Wilayah</td>
				<td>&nbsp;</td>
				<td width="476" colspan="12"><?php echo pegawai($K->irban_wil);?></td>
			  </tr>
</table>
			
			<center><h4>CHECK LIST <br>Penyelesaian Penugasan Perencanaan Pengawasan</h4></center>
				
			<table class="tg">
			  
			  <tr>
				<td><div align="center">No.</div></td>
				<td>Jenis Pekerjaan Yang Harus Dilakukan</td>
				<td><div align="center">Sudah/Belum</div></td>
			  </tr>
			  <tr>
				<td><div align="center">1.</div></td>
				<td>Sudahkah  dibuat  kartu  penugasan</td>
				<td><div align="center"><?php echo $K->kp;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center">2.</div></td>
				<td>Sudahkah  ditetapkan  Jenis,  tujuan   dan sasaran   penugasan serta penaksiran Resiko Segmen Kegiatan</td>
				<td><div align="center"><?php echo $K->jenis_tujuan_sasaran;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center">3.</div></td>
				<td>Apakah   data-data  obyek   pengawasan  berikut  sudah  diperoleh:</td>
				<td><div align="center"></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>1)  Misi,  tujuan   dan  rencana   obyek   pengawasan</td>
				<td><div align="center"><?php echo $K->misi_tujuan;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>2)   Informasi   organisasi</td>
				<td><div align="center"><?php echo $K->informasi;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>3)  LHP  terakhir</td>
				<td><div align="center"><?php echo $K->lhp_terakhir;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>4)   LHP  Auditor   Ekstern</td>
				<td><div align="center"><?php echo $K->lhp_ekstern;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>5)   Ketentuan  perundangan  terkait   obyek   pengawasan</td>
				<td><div align="center"><?php echo $K->perundangan;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center">4.</div></td>
				<td>Apakah   sudah  dibuat  kertas   kerja  perencanaan  penugasan pengawasan</td>
				<td><div align="center"><?php echo $K->perencanaan_penugasan;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center">5.</div></td>
				<td>Jika  sudah  dibuat  perencanaan,  apakah  pada  perencanaan terdapat   :</td>
				<td><div align="center"></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>1)  Identifikasi  risiko  organisasi  obyek   pengawasan  sebagai     TAO dan  fokus  audit  (khusus   penugasan  audit)</td>
				<td><div align="center"><?php echo $K->tao_fao;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>2) Program   Kerja  Pengawasan</td>
				 <td><div align="center"><?php echo $K->program_pengawasan;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center"></div></td>
				<td>3)  Anggaran  waktu   Penugasan</td>
				<td><div align="center"><?php echo $K->anggaran_waktu;?></div></td>
			  </tr>
			  <tr>
				<td><div align="center">6.</div></td>
				<td>Apakah kertas kerja perencanaan pengawasan telah selesai dikerjakan</td>
				<td><div align="center"><?php echo $K->perencanaan_pengawasan_selesai;?></div></td>
			  </tr>
        </table>		
			
			  <?php } ?>

		
</body>
</html>