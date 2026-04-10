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

	<br><center><h3>REKAPITULASI JUMLAH TEMUAN DAN REKOMENDASI TAHUN <?php echo $this->uri->segment(3) ;?></h3></center><br>

	

	<table class="table table-bordered">

	<table id="example1" class="table table-bordered table-striped">

		<thead>

		<tr>

		  <th rowspan="2"><div align="center">No.</div></th>

		  <th rowspan="2"><div align="center">UNIT KERJA</div></th>

		  <th rowspan="2"><div align="center">KEGIATAN</div></th>

		  <th rowspan="2"><div align="center">AUDITI</div></th>

		  <th rowspan="2"><div align="center" width="4%">JML TEMUAN</div></th>

		  <th rowspan="2"><div align="center" width="4%">SALDO TEMUAN</div></th>

		  <th rowspan="2"><div align="center" width="4%">JML REKOMENDASI</div></th>

		  <th colspan="3"><div align="center" width="4%">STATUS REKOMENDASI</div></th>

		  </tr>

		<tr>

            <th><div align="center" width="4%">SELESAI</div></th>

			<th><div align="center" width="4%">DALAM PROSES</div></th>

			<th><div align="center" width="4%">BELUM TL</div></th>

        </tr>

	</thead>



	<tbody>

		<?php

            $i=1;

            foreach ($record as $r)

             {

        ?>

		<?php 

			$id_st    	 =  $r->id_st;

			$tujuan    	 =  $r->tujuan;

			$tahun    =  $r->tahun;

			$jml_temuan	= $this->db->query("SELECT * FROM kka_simpulan_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND tahun='$tahun'")->num_rows();

			$saldo_temuan	= $this->db->query("SELECT * FROM kka_simpulan_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND status_temuan like 'B' AND tahun='$tahun'")->num_rows();

			$jml_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND status='2' AND tahun='$tahun'")->num_rows();

			$S_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND status='2' AND status_rekomendasi like 'S' AND tahun='$tahun'")->num_rows();

			$D_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND status='2' AND status_rekomendasi like 'D' AND tahun='$tahun'")->num_rows();

			$B_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE id_st='$id_st' AND tujuan_satker='$tujuan' AND status='2' AND status_rekomendasi like 'B' AND tahun='$tahun'")->num_rows();

			

			$total_jml_temuan	= $this->db->query("SELECT * FROM kka_simpulan_fix WHERE tahun='$tahun'")->num_rows();

			$total_saldo_temuan	= $this->db->query("SELECT * FROM kka_simpulan_fix WHERE status_temuan like 'B' AND tahun='$tahun'")->num_rows();

			$total_jml_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE status='2' AND tahun='$tahun'")->num_rows();

			$total_S_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE status='2' AND status_rekomendasi like 'S' AND tahun='$tahun'")->num_rows();

			$total_D_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE status='2' AND status_rekomendasi like 'D' AND tahun='$tahun'")->num_rows();

			$total_B_rekomen	= $this->db->query("SELECT * FROM rekomendasi_fix WHERE status='2' AND status_rekomendasi like 'B' AND tahun='$tahun'")->num_rows();

		?>

		<tr>

			<td><?php echo $i;?></td>

			<td><?php echo mst_unit_kerja($r->nama_unit_kerja);?></td>

			<td><?php echo $r->kegiatan;?></td>

			<td><?php echo satker($r->tujuan);?></td>

			<td><div align="center"><?php echo "$jml_temuan"?></div></td>	

			<td><div align="center"><?php echo "$saldo_temuan"?></div></td>	

			<td><div align="center"><?php echo "$jml_rekomen"?></div></td>	

			<td><div align="center"><?php echo "$S_rekomen"?></div></td>	

			<td><div align="center"><?php echo "$D_rekomen"?></div></td>	

			<td><div align="center"><?php echo "$B_rekomen"?></div></td>		

		</tr>

		<?php $i++;}?>

	</tbody>	

	<tr>

			<th colspan="4"><div align="center">TOTAL</div></th>

			<th><div align="center"><?php echo "$total_jml_temuan"?></div></th>

			<th><div align="center"><?php echo "$total_saldo_temuan"?></div></th>

			<th><div align="center"><?php echo "$total_jml_rekomen"?></div></th>

			<th><div align="center"><?php echo "$total_S_rekomen"?></div></th>

			<th><div align="center"><?php echo "$total_D_rekomen"?></div></th>

			<th><div align="center"><?php echo "$total_B_rekomen"?></div></th>	

		</tr>

	

	</table>		

	







</body>

</html>