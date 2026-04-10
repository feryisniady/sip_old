

	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo $title;?></li>
	</ol>
	<h1 class="page-header"><small><?php echo $title;?></small></h1>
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
				echo form_open($this->uri->segment(1).'/post');	
		?>
		<?php
			if($this->session->flashdata('sukses')) 
			{
				echo '<div class="alert alert-success">';
				echo $this->session->flashdata('sukses');
				echo '</div>';
			}
				// Error
				echo validation_errors('<div class="alert alert-success">','</div>');
				$id_kka_ikhtisar  =  $this->uri->segment(3);
				$id_no_pka_audit  =  $this->uri->segment(5);
			
				$id_st  =  $this->uri->segment(6);
				$tujuan_satker  =  $this->uri->segment(7);
				$tahun  =  $this->uri->segment(8);
		?>
		
	
	<div class="col-xl-12">
			<input type="hidden" name="id_kka_ikhtisar" value="<?php echo $id_kka_ikhtisar; ?>"/>
			<input type="hidden" name="id_no_pka_audit" value="<?php echo $id_no_pka_audit; ?>"/>
			<input type="hidden" name="id_st" value="<?php echo $id_st; ?>"/>
			<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker; ?>"/>
			<input type="hidden" name="tahun" value="<?php echo $tahun; ?>"/>
	
		<div class="col-xl-12">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<?php
								foreach ($record2 as $r)
								 {
							?>
						<tr>
							<td>Prosedur</td>
							<td>:</td>
							<td><input type="hidden" name="id_pka_audit_dalnis_fix" value="<?php echo $r->id_pka_audit_dalnis_fix;?>"/>
								<input type="hidden" name="anggota" value="<?php echo $r->anggota;?>"/>
								<?php echo $r->prosedur;?>
							</td>
						</tr>
						<tr>
							<td width="23%">Hasil Observasi</td>
							<td>:</td>
							<td><?php echo $r->observasi;?></td>
						 </tr>
						<?php }?>	
					</table>				
				</div>
						
			</div>
		</div>
			

		<table class="table table-bordered m-b-0">
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">INPUT SIMPULAN AUDIT</legend>
		
			
			<tr>
				<td width="150">Temuan</td>
				<td><textarea class="textarea form-control" id="wysihtml5" name='kondisi' rows="3"></textarea></td>
			</tr>
			<tr>
				<td width="150">Sebab</td>
				<td><textarea class="textarea form-control"  name='sebab' rows="3"></textarea></td>
			</tr>
			<tr>
				<td width="150">Akibat</td>
				<td><textarea class="textarea form-control"  name='akibat' rows="3"></textarea></td>
			</tr>
			<tr>
				<td width="150">Kriteria</td>
				<td><textarea class="textarea form-control"  name='kriteria' rows="3"></textarea></td>
			</tr>
			<tr>
				<td width="150">Kode Temuan </td>
				<td>	
					<select class="form-control selectpicker" data-size="10" data-live-search="true" data-style="btn-white" name="kode_temuan" >																	
						<?php foreach ($record_kode_temuan as $ass) { ?>
						<option value="<?php echo $ass['kode']?>"> <?php echo $ass['kode']?> | <?php echo $ass['ket']?></option>
						<?php } ?>		
					</select>			
			</tr>
			<tr>
				<td width="150">Nilai Temuan Financial</td>
				<td>	
					<div class="row form-group m-b-10">
						<div class="col-md-7">
							
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>	
									<input type="number" name="financial" id="number" data-parsley-type="number"  />
									* Diisi Jika terdapat indikasi kerugian Negara dengan nilai tanpa tanda "." atau ","
								</div>
							
						</div>
					</div>
				</td>
			</tr>
			
			<tr>
				<td></td><td colspan="2"> 
					<input type="submit" name="submit" value="simpan" class="btn btn-success  btn-sm">
				</td>
			</tr>
			
		</table>	
	</form>
		
				
	
		
	</div>
		
</div>

	<?php }?>									
</div>