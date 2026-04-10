
<?php

// Turn off all error reporting
error_reporting(0);

?>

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
		<?php echo form_open($this->uri->segment(1).'/financial'); ?>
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
		<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak_rekap_financial/'.$start;?>" class='btn btn-primary btn-sm' >
		<i class="glyphicon glyphicon-print"></i> &nbsp; Cetak</a>
	</div>
		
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
	<?php } ?>	
		
	</div>  
</div>  
		</div>
	</div>