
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
		<?php echo form_open($this->uri->segment(1).'/kode_rekomendasi'); ?>
			<div class="form-group row">
				<div class="col-md-4">
					<div class="form-material">
						<select name="start" id="example-material" class="form-control">
							<option selected="selected">Tahun</option>
								
								<?php
									for($i=date('Y'); $i>=date('Y')-30; $i-=1){
									echo"<option value='$i'> $i </option>";
									  }
								?>
						</select>  
					</div>
				</div>
				
				<div class="col-lg-3">
					<div class="form-material">
						<button type="submit" name="submit"  class="btn btn-default">
						<i class="fa fa-search"></i></button>
					</div>
				</div>
			</div>        
		 
</form>    
	<hr><?php if(isset($_POST['submit'])) { ?>
	
	<div class="alert alert-warning">
		Tahun <?php echo "$start"  ?>&nbsp;		
		<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak_rekap_kode_rekomendasi/'.$start;?>" class='btn btn-primary btn-sm' >
		<i class="glyphicon glyphicon-print"></i> &nbsp; Cetak</a>
	</div>
		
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
	<?php } ?>	
		
	</div>  
</div>  
		</div>
	</div>