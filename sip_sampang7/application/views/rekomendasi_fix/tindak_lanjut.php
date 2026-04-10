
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
			if($this->session->userdata('level')==7)
			{  
		?>
		
		<?php
			echo form_open($this->uri->segment(1).'/tindak_lanjut');
					echo "
					<input type='hidden' name='id' value='$r[id_rekomendasi_fix]'>
					<input type='hidden' name='id_st' value='$r[id_st]'>
					<input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>
					<input type='hidden' name='tahun' value='$r[tahun]'>
					
					";
				?>
			<table class="table table-bordered m-b-0">
				<tr>
					<td width="150">Rekomendasi</td>
					<td><textarea class="textarea form-control" rows="5" readonly=""><?php echo $r['rekomendasi'];?></textarea></td>
				</tr>
				<tr>
					<td width="150">Kode Rekomendasi</td>
					<td>	
						<input class="form-control" type="text" value="<?php echo $r['kode_rekomendasi'];?>" readonly="">
					</td>
				</tr>
				<tr>
					<td width="150">Nilai Rekomendasi Financial</td>
					<td>	
						<input class="form-control" type="text" value="<?php echo $r['rekomendasi_financial'];?>" readonly="">
					</td>
				</tr>
				<tr>
					<td width="150">Tindak Lanjut</td>	
						<td><textarea class="textarea form-control" name='tl'  id="wysihtml5" rows="5"><?php echo $r['tl'];?></textarea></td>
				</tr>
				
				<tr>
					<td width="150">Tindak Lanjut Nilai Rekomendasi Financial</td>
						<td>	
							<div class="row form-group m-b-10">
								<div class="col-md-3">
									
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>	
											<input type="number" name="tl_financial" value="<?php echo $r['tl_financial'];?>" id="number" data-parsley-type="number"/>
											Tanpa Titik dan Koma
										</div>
									
								</div>
							</div>
						</td>
				</tr>
				<tr>
					<td width="150">Status Rekomendasi</td>	
					<td>
					
						<div class="col-lg-9 col-xl-6">
							<select class="form-control" name="status_rekomendasi"  required="required" >															
								<option value="<?php echo $r['status_rekomendasi']?>"><?php echo $r['status_rekomendasi']?></option>
								<?php foreach ($status_rekomendasi as $rec)
									{ 	?>
								<option value="<?php echo $rec['kode']?>"> <?php echo $rec['kode']?> &nbsp; <?php echo $rec['keterangan']?></option>			
								<?php } ?>
									
							</select>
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