
<?php

// Turn off all error reporting
error_reporting(0);

?>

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
	<br><center><h3>REKAPITULASI JUMLAH TEMUAN DAN REKOMENDASI FINANCIAL TAHUN <?php echo $this->uri->segment(3) ;?></h3></center><br>
	
	<table id="example" class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>No.</th>
				<th>UNIT KERJA</th>
				<th>TEMUAN</th>
				<th>KODE TEMUAN</th>
				<th>REKOMENDASI</th>
				<th>KODE REKOMENDASI</th>
				<th>NILAI</th>	
				<th>TINDAK LANJUT</th>	
				<th>SALDO NILAI</th>	
				<th>STATUS REKOMENDASI</th>	
			</tr>
		</thead>
		<tbody>
			<?php
				$i=1;
				foreach ($record as $r)
				{
			?>
				<tr>
					<td><?php echo $i;?></td>
					<td><?php echo satker ($r->tujuan_satker);?></td>
					<td><div align="justify"><?php echo $r->kondisi;?></div></td>
					<td><div align="center"><?php echo $r->kode_temuan;?></div></td>
					<td><div align="justify"><?php echo $r->rekomendasi;?></div></td>
					<td><div align="center"><?php echo $r->kode_rekomendasi;?></div></td>
					<td><div align="center"><?php echo rupiah ($r->rekomendasi_financial);?></div></td>
					<td><div align="center"><?php echo rupiah ($r->tl_financial);?></div></td>
					<td>
						<div align="center">
							<?PHP 
								
								$saldo = $r->rekomendasi_financial - $r->tl_financial ;
								  $total=number_format ($saldo) ;
								  echo "$total"
								?>
								  
						</div>
					</td>
					
					<td><div align="center"><?php echo $r->status_rekomendasi;?></div></td>
				</tr>
				<?php $i++;}?>
		</tbody>
		<tr>
			<th colspan="6"><div align="center">TOTAL</div></th>
			<th><div align="center"><?php echo rupiah ($Total_rek['jml_nilai_rek']);?></div></th>
			<th><div align="center"><?php echo rupiah ($Total_TL['TL_FIN']);?></div></th>
			<th>
				<div align="center">
					<?PHP 
						
						 $saldo_fin = $Total_rek['jml_nilai_rek']-$Total_TL['TL_FIN'];
						  $total_saldo=number_format ($saldo_fin) ;
							echo "$total_saldo"
					?>
				</div>
			</th>
			<th></th>
			
		</tr>
	</table>	
	



</body>
</html>