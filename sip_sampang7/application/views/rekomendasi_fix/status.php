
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
			echo form_open($this->uri->segment(1).'/status');
			echo "<input type='hidden' name='id' value='$r[id_rekomendasi_fix]'>";
			
			echo "<input type='hidden' name='id_no_pka_audit' value='$r[id_no_pka_audit]'>";
			echo "<input type='hidden' name='id_st' value='$r[id_st]'>";
			echo "<input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>";
			echo "<input type='hidden' name='tahun' value='$r[tahun]'>";
		?>
	
		<hr>
			<table class="table table-bordered m-b-0">
		
				<tr>
					<td width="150">Rekomendasi</td>
					<td><?php echo $r['rekomendasi']; ?></td>
				</tr>
				<tr>
					<td width="150">Kode Rekomendasi</td>
					<td><?php echo $r['kode_rekomendasi']; ?></td>
				</tr>
				<tr>
					<td width="150">Nilai Temuan Financial</td>
					<td><?php echo rupiah($r['rekomendasi_financial']); ?></td>
				</tr>
				<tr>
					<td width="150">Setuju/Tidak</td>
					<td>
						<select class="form-control" name="status" >												
							<option value="<?php echo $r['status']?>"><?php echo status_pka($r['status'])?></option>
							<?php foreach ($record_status as $ass)
								{
							?>
							<option value="<?php echo $ass['id_status_pka']?>"> <?php echo $ass['status']?></option>
							<?php } ?>
									
						</select>
					</td>
				</tr>
			
				<tr>
					<td></td><td colspan="2"> 
						<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
					</td>
				</tr>
			</table>	
			
			
			
		
	</form>
		<?php
			}
		?>
	</div>
	</div>