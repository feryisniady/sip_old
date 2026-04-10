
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
			echo "<input type='hidden' name='id_pka_audit_dalnis_fix' value='$r[id_pka_audit_dalnis_fix]'>";
			echo "<input type='hidden' name='id_no_pka_audit' value='$r[id_no_pka_audit]'>";
			echo "<input type='hidden' name='id_st' value='$r[id_st]'>";
			echo "<input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>";
			echo "<input type='hidden' name='tahun' value='$r[tahun]'>";
			echo "<input type='hidden' name='status' value='2'>";
		?>
	
		<hr>
			<table class="table table-bordered m-b-0">
		
				<tr>
					<td width="150">Prosedur</td>
					<td><textarea class="textarea form-control" id="wysihtml5" name='prosedur' class="form-control" rows="8"><?php echo $r['prosedur']; ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Dilaksanakan oleh</td>
					<td>
						<select class="form-control" name="anggota" >																	
							<option value="<?php echo $r['anggota']?>"><?php echo pegawai($r['anggota'])?></option>
							<?php foreach ($record3 as $ass)
								{
							?>
							<option value="<?php echo $ass['nip']?>"> <?php echo pegawai($ass['nip'])?></option>
							<?php } ?>
									
						</select>
					</td>
				</tr>
				
				<tr>
					<td width="150">Rencana Waktu</td>
					<td>	
						<div class="row form-group m-b-10">
							<div class="col-md-3">
								<div class="input-group">
									<select class="form-control" name="rencana_waktu" >																	
										<option value="<?php echo $r['rencana_waktu']?>"><?php echo $r['rencana_waktu']?></option>
										<?php foreach ($jam_pengawasan as $d)
											{
										?>
										<option value="<?php echo $d['jp']?>"> <?php echo $d['jp']?></option>
										<?php } ?>	
									</select>
									<div class="input-group-prepend"><span class="input-group-text">JP</span></div>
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