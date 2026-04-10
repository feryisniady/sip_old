

	<ol class="breadcrumb float-xl-right">

		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>

		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>

	</ol>

	<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>

	<div class="panel panel-inverse">

		<div class="panel-heading">

				<div class="panel-heading-btn">

					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>

					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>

					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>

					<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>

				</div>

		</div>

		

		<div class="panel-body">

		<?php if($this->session->userdata('level')==7) {  ?>

		<?php

			if($this->session->flashdata('sukses')) 

			{

				echo '<div class="alert alert-success">';

				echo $this->session->flashdata('sukses');

				echo '</div>';

			}

				// Error

				echo validation_errors('<div class="alert alert-success">','</div>');

		?>

		<?php echo form_open('rekap_temuan'); ?>

		<div class="form-group row">

			<div class="col-md-4">		

				<select name="start" class="form-control">

					<option selected="selected">Tahun</option>

						<?php for($i=date('Y'); $i>=date('Y')-10; $i-=1){ echo"<option value='$i'> $i </option>"; } ?>

				</select>  			

			</div>

			<div class="col-lg-3">

				<button type="submit" name="submit"  class="btn btn-default"><i class="fa fa-search"></i></button>

			</div>

		</div>

		</form>    

		<hr>

		<?php if(isset($_POST['submit'])) { ?>

		

		<div class="alert alert-warning">

			Tahun <?php echo "$start"  ?>&nbsp;		

			<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak_rekap_temuan/'.$start;?>" class='btn btn-primary btn-sm' >

			<i class="glyphicon glyphicon-print"></i> &nbsp; Cetak</a>

		</div>

		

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

<?php } ?>

		

			

			

			

			<?php

			}

			?>

			

			

			

			

			

	

			

	<?php if($this->session->userdata('level')==3) {  ?>

		<?php

			if($this->session->flashdata('sukses')) 

			{

				echo '<div class="alert alert-success">';

				echo $this->session->flashdata('sukses');

				echo '</div>';

			}

				// Error

				echo validation_errors('<div class="alert alert-success">','</div>');

		?>

		<?php echo form_open('rekap_temuan'); ?>

		<div class="form-group row">

			<div class="col-md-4">		

				<select name="start" class="form-control">

					<option selected="selected">Tahun</option>

						<?php for($i=date('Y'); $i>=date('Y')-10; $i-=1){ echo"<option value='$i'> $i </option>"; } ?>

				</select>  			

			</div>

			<div class="col-lg-3">

				<button type="submit" name="submit"  class="btn btn-default"><i class="fa fa-search"></i></button>

			</div>

		</div>

		</form>    

		<hr>

		<?php if(isset($_POST['submit'])) { ?>

		

		<div class="alert alert-warning">

			Tahun <?php echo "$start"  ?>&nbsp;		

			<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak_rekap_temuan/'.$start;?>" class='btn btn-primary btn-sm' >

			<i class="glyphicon glyphicon-print"></i> &nbsp; Cetak</a>

		</div>

		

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

<?php } ?>

		

			

			

			

			<?php

			}

			?>

			

			

			

			

			

			

			

			

			

			

			

			

			

			

		</div>

	</div>