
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
			if($this->session->userdata('level')==11)
			{  
		?>
		<?php
			echo form_open($this->uri->segment(1).'/edit');
			$tahun  	 	=  $this->uri->segment(6);
			echo "<input type='hidden' name='id' value='$r[id_anggaran_waktu]'>
				  <input type='hidden' name='id_st' value='$r[id_st]'>
				  <input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>
				  <input type='hidden' name='tahun' value='$r[tahun]'>
			
			";
		?>
		
		<hr>

		<table class="table table-bordered m-b-0">
	
			<br>
			<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">FORMULIR ANGGARAN WAKTU AUDIT (KEGIATAN)</legend>
		
		<table class="table table-bordered m-b-0">
			<tr>
			  <td><strong>6.</strong></td>
			  <td colspan="2"><strong>PERSIAPAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
					<?php foreach ($ST as $d)
						{
					?>
				<td><input type="date" name="persiapan_start" class="form-control"  value="<?php echo $r['persiapan_start']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
				
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				<td><input type="date" name="persiapan_end" class="form-control"  value="<?php echo $r['persiapan_end']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
			</tr>
			<tr>
			  <td><strong>7.</strong></td>
			  <td colspan="2"><strong>PELAKSANAAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
				<td><input type="date" name="pelaksanaan_start" class="form-control"  value="<?php echo $r['pelaksanaan_start']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				
				<td><input type="date" name="pelaksanaan_end" class="form-control"  value="<?php echo $r['pelaksanaan_end']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
			</tr>
			<tr>
			  <td><strong>8.</strong></td>
			  <td colspan="2"><strong>PENYELESAIAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
				
				<td><input type="date" name="penyelesaian_start" class="form-control"  value="<?php echo $r['penyelesaian_start']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				
				<td><input type="date" name="penyelesaian_end" class="form-control"  value="<?php echo $r['penyelesaian_end']; ?>" min="<?php echo $d['start']; ?>" max="<?php echo $d['end']; ?>" /></td>
			</tr>
			<?php } ?>	
		</table>
		
			<tr>
				<td></td><td colspan="2"> 
					<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
				</td>
			</tr>		
			
			</form>
		<?php
			}
		?>
	</div>
	</div>