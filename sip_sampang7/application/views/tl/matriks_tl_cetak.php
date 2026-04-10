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
	<P>
	<center>
		<h4>
			
			MATRIKS TINDAK LANJUT<br><?php echo satker($this->uri->segment(4)) ;?>
			Tahun <?php echo $this->uri->segment(5) ;?> 
		</h4>
	</center>
	</P>
	
	<table class="table table-bordered">
	<table id="example1" class="table table-bordered table-striped">
		<tr>
				<td>Obyek Pemeriksaan</td>
				<td width="2%">:</td>
				<td><?php echo satker($ST['tujuan']);?></td>
			</tr>
			<tr>
				<td width="23%">Periode Audit</td>
				<td>:</td>
				<td><?php echo tgl_indo($ST['start']);?> s.d <?php echo tgl_indo($ST['end']);?></td>
		  </tr>
	</table>	

	
	
	<table class="table table-bordered">
			<thead>
				<tr>
					<th width="1%"><div align="center">No.</div></th>
					<th width="20%"><div align="center">TEMUAN/PENYEBAB/URAIAN RINGKAS</div></th>
					<th width="6%"><div align="center">KODE TEMUAN</div></th>
					<th width="5%"><div align="center">REKOMENDASI</div></th>
					<th width="5%"><div align="center">KODE REKOMENDASI</div></th>
					<th width="5%"><div align="center">TINDAK LANJUT</div></th>
					<th width="5%"><div align="center">STATUS REKOMENDASI</div></th>
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record_j as $r)
					 {
				?>
				<tr>
					<td><?php echo $i;?></td>
					<td width="20%"><?php echo $r->kondisi;?><br>
						<strong>Penyebab :</strong><br>
						<?php echo $r->sebab;?><br>
					</td>
					<td width="4%"><div align="center"><?php echo $r->kode_temuan;?></div></td>		
					<td width="20%">
						<div align="justify">
							<?php
								$koneksi = mysqli_connect('10.91.12.82:6033', 'monitoring', 'ne9TCyAzLB[MYjSH', 'db_monitoring');
								//$koneksi = mysqli_connect('localhost', 'root', '', 'sipsampa_sip');
								$id_kka_simpulan = $r->id_kka_simpulan;		
								
								 $sql = "select * from rekomendasi_fix WHERE id_kka_simpulan=$id_kka_simpulan";
								 $q = mysqli_query($koneksi,$sql);
								 if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								 {
							?>
								<ul class="p-l-25 m-b-15">
									<li><?php echo nl2br($rowset['rekomendasi']); ?></li>
								</ul>
																		
									<hr>
									
									<?php
									}
									}
									?> 
						</div>
					</td>
					<td>
						<div align="center">
							<?php
								$koneksi = mysqli_connect('10.91.12.82:6033', 'monitoring', 'ne9TCyAzLB[MYjSH', 'db_monitoring');
								//$koneksi = mysqli_connect('localhost', 'root', '', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<?php echo $rowset['kode_rekomendasi']; ?><br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>	 
					  </div>
					</td>
					<td>
						<div align="justify">
							<?php
								$koneksi = mysqli_connect('10.91.12.82:6033', 'monitoring', 'ne9TCyAzLB[MYjSH', 'db_monitoring');
								//$koneksi = mysqli_connect('localhost', 'root', '', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<ul class="p-l-25 m-b-15">
									<li><?php echo nl2br($rowset['tl']); ?></li>
								</ul>
							
							<br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>	 
					  </div>
					</td>
					
					<td>
						<div align="center">
							<?php
								$koneksi = mysqli_connect('10.91.12.82:6033', 'monitoring', 'ne9TCyAzLB[MYjSH', 'db_monitoring');
								//$koneksi = mysqli_connect('localhost', 'root', '', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<?php echo $rowset['status_rekomendasi']; ?><br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>	 
					  </div>
					</td>
				</tr>
				<?php $i++;}?>
			</tbody>	
		</table>	
	



</body>
</html>