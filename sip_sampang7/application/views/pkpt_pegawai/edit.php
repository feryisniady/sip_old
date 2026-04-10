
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
					//echo form_open($this->uri->segment(1).'/edit');
					echo form_open('pkpt_pegawai/edit');
					echo "<input type='hidden' name='id_pkpt_pegawai' value='$r[id_pkpt_pegawai]'>";
					
				?>
				
				<table id="example1" class="table table-bordered table-striped">
					
					<tr>
						<td width="150">Nama</td>
						<td>
							<select class="form-control" name="nip">															
								<option value="<?php echo $r['nip']?>"><?php echo pegawai($r['nip'])?></option>
								<?php foreach ($record as $ass)
									{ 	?>
								<option value="<?php echo $ass['nip']?>"> <?php echo pegawai($ass['nip'])?></option>			
								<?php } ?>
									
							</select>
						</td>
					</tr>
					<tr>
						<td width="150">Jabatan ST</td>
						<td>
							<select class="form-control" name="jabatan_st">															
								<option value="<?php echo $r['jabatan_st']?>"><?php echo $r['jabatan_st']?></option>
								<?php foreach ($H as $jabatan)
									{ 	?>
								<option value="<?php echo $jabatan['jabatan_st']?>"> <?php echo $jabatan['jabatan_st']?></option>			
								<?php } ?>
									
							</select>
						</td>
					</tr>
					<tr>
						<td width="150">JLH</td>
						<td>
							<input type="number" name="jlh" class="form-control" value="<?php echo $r['jlh']?>">
						</td>
					</tr>
					<tr>
						<td width="150">Hari Pengawasan</td>
						<td>
							<input type="number" name="hp" class="form-control" value="<?php echo $r['hp']?>">
						</td>
					</tr>
					<tr>
						<td width="150">Rincian Per Personil</td>
						<td>
							<input type="number" name="rincian" class="form-control" value="<?php echo $r['rincian']?>">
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