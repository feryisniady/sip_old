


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
			$id  	 =  $this->uri->segment(3);
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
								
			
			
			
			
			<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="form_need">Tahun</label>
							<select name='tahun' class="form-control">
								<?php
									for($i=date('Y'); $i>=date('Y')-10; $i-=1){
									echo"<option value='$i'> $i </option>";
									  }
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="form_lastname">Unit Kerja</label>
								<select class="form-control" name="nama_unit_kerja" >																	
									<?php foreach ($record_unit as $ass) { ?>
									<option value="<?php echo $ass['id_mst_unit_kerja']?>"> <?php echo $ass['nama_unit_kerja']?></option>
									<?php } ?>		
								</select>	
						</div>
					</div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Nomor Surat Tugas</label>
                                    <input type="text" name='no_st' placeholder="Nomor Surat Tugas" class="form-control" />
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Tanggal Surat Tugas</label>
                                    <input id="datepicker" type="date" name='tgl_st' class="form-control" />
                                </div>
                            </div>
                        </div>
						
						<div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Tujuan Satuan Kerja</label>
                                   <?php echo buatcombo('tujuan','satker','','nama_satker','id_satker','',''); ?>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Jenis Kegiatan</label>
                                    <?php echo buatcombo('jenis','mst_kegiatan','','jenis','id_kegiatan','',''); ?>
                                </div>
                            </div>
                        </div>
						
						<div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Waktu Penugasan</label>
                                   <div class="input-group">
										<input type="date" class="form-control" name="start" placeholder="Date Start" />
										<span class="input-group-addon">s.d</span>
										<input type="date" class="form-control" name="end" placeholder="Date End" />
										</div>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="form_email">Penandatangan</label>
                                    <select class="form-control" name="ttd" >																	
										<?php foreach ($record_ttd as $ass) { ?>
										<option value="<?php echo $ass['nip']?>"> <?php echo $ass['nama']?></option>
										<?php } ?>		
									</select>	
                                </div>
                            </div>
                        </div>
						
						
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="form_message">Nama Dasar Penugasan</label>
                                    <textarea name='dasar_penugasan' class="form-control" rows="3"></textarea>
                                </div>
                            </div>
							
							<div class="col-md-12">
                                <div class="form-group">
                                    <label for="form_message">Nama Kegiatan</label>
                                    <textarea name='kegiatan' class="form-control" rows="3"></textarea>
                                </div>
                            </div>
							
                            <div class="col-md-12">
                               <button type="submit" name="submit" class="btn btn-info"><i class="ace-icon fa fa-check bigger-110"></i>Simpan</button>
                            </div>
                        </div>
			
			
			
			
			
			
			
		</form>
		<?php
		}
		?>		
						
		</div>
	</div>