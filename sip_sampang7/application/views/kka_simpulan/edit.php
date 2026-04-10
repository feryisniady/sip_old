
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
			echo "<input type='hidden' name='id' value='$r[id_kka_simpulan]'>";
			echo "<input type='hidden' name='anggota' value='$r[anggota]'>";
			echo "<input type='hidden' name='id_no_pka_audit' value='$r[id_no_pka_audit]'>";
			echo "<input type='hidden' name='id_st' value='$r[id_st]'>";
			echo "<input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>";
			echo "<input type='hidden' name='tahun' value='$r[tahun]'>";
		?>
	
		<hr>
			<table class="table table-bordered m-b-0">
		
				<tr>
					<td width="150">Temuan</td>
					<td><textarea  name='kondisi' class="textarea form-control" id="wysihtml5" rows="5"><?php echo $r['kondisi']; ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Sebab</td>
					<td><textarea  name='sebab' class="form-control" rows="5"><?php echo $r['sebab']; ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Akibat</td>
					<td><textarea  name='akibat' class="form-control" rows="5"><?php echo $r['akibat']; ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Kriteria</td>
					<td><textarea  name='kriteria' class="form-control" rows="5"><?php echo $r['kriteria']; ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Kode Temuan</td>
					<td>
						<select class="form-control" name="kode_temuan" >																	
							<option value="<?php echo $r['kode_temuan']?>"><?php echo $r['kode_temuan']?></option>
							<?php foreach ($record_kode_temuan as $ass)
								{
							?>
							<option value="<?php echo $ass['kode']?>"> <?php echo $ass['kode']?> | <?php echo $ass['ket']?></option>
							<?php } ?>
									
						</select>
					</td>
				</tr>
				<tr>
				<td width="150">Nilai Temuan Financial</td>
				<td>	
					<div class="row form-group m-b-10">
						<div class="col-md-3">
							
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>	
									<input type="number" name="financial" id="number" data-parsley-type="number"  value="<?php echo $r['financial']; ?>" />
									Tanpa Titik dan Koma
								</div>
							
						</div>
					</div>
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