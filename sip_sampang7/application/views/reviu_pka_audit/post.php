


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
		
		
		<?php
			echo form_open_multipart($this->uri->segment(1).'/post');
		?>
		<?php 
			$id_no_pka_audit  	 		=  $this->uri->segment(3);
			$id_st  	 			=  $this->uri->segment(4);
			$tujuan_satker  		=  $this->uri->segment(5);
			$tahun  				=  $this->uri->segment(6);
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
		
		<input type="hidden" name="id_no_pka_audit" value="<?php echo $id_no_pka_audit ?>"/>
		<input type="hidden" name="id_st" value="<?php echo $id_st ?>"/>
		<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker ?>"/>
		<input type="hidden" name="tahun" value="<?php echo $tahun ?>"/>
		<input type="hidden" name="nip" value="<?php echo $this->session->userdata('nip');?>"/>
		
		<table class="table table-bordered m-b-0">
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">PROSEDUR PROGRAM KERJA PELAKSANAAN PENGAWASAN</legend>
		
			<tr>
				<td width="250">Nama Obyek Pengawasan</td>
				<td><input type="text" class="form-control" value="<?php echo satker($tujuan_satker) ?>" readonly />
				</td>
			</tr>

			<tr>
				<td width="150">Prosedur</td>
				<td><textarea class="textarea form-control" id="wysihtml5" name='prosedur' rows="3"></textarea></td>
			</tr>
			<tr>
				<td width="150">Dilaksanakan oleh </td>
				<td>	
					<select class="form-control" name="anggota" >																	
						<?php foreach ($record3 as $ass) { ?>
						<option value="<?php echo $ass['nip']?>"> <?php echo pegawai($ass['nip'])?></option>
						<?php } ?>		
					</select>			
			</tr>
				<?php foreach ($record4 as $KT) { ?>
				 <input type="hidden" name="nip" value="<?php echo $KT['nip']?>" />
				<?php } ?>	
				<input type="hidden" name="status" value="2" />
			<tr>
				<td width="150">Rencana Waktu</td>
				<td>	
					<div class="row form-group m-b-10">
						<div class="col-md-3">
							<div class="input-group">
								<select class="form-control" name="rencana_waktu" >																	
									<?php foreach ($jam_pengawasan as $d) { ?>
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