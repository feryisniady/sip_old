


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
			echo form_open($this->uri->segment(1).'/edit');
			echo "<input type='hidden' name='id' value='$r[ID]'>";
			echo "<input type='hidden' name='id_pkpt' value='$r[id_pkpt]'>";
		?>
			
			
		<fieldset>
			<div class="row">
				<div class="col-xl-8 offset-xl-2">				
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Unit Yang Melaksanakan</label>
							<div class="col-9">
								<select class="form-control" name="title" >	
									<option value="<?php echo $r['title']?>"><?php echo $r['title']?></option>
										<?php foreach ($record_unit_kerja as $ass)
											{
										?>
									<option value="<?php echo $ass['nama_unit_kerja']?>"> <?php echo $ass['nama_unit_kerja']?></option>
										<?php } ?>		
								</select>
							</div>
					</div>
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Tahun Pengawasan</label>
							<div class="col-9">
								<select class="form-control" name="th_pengawasan" >	
									<option value="<?php echo $r['th_pengawasan']?>"><?php echo $r['th_pengawasan']?></option>
										<?php foreach ($record_tahun_pengawasan as $ass)
											{
										?>
									<option value="<?php echo $ass['id']?>"> <?php echo $ass['id']?></option>
										<?php } ?>		
								</select>
							</div>		
					</div>	
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Jenis Pengawasan</label>
									<div class="col-9">
										<select class="form-control" name="jenis" >	
											<option value="<?php echo $r['jenis']?>"><?php echo mst_kegiatan($r['jenis'])?></option>
												<?php foreach ($record_jenis as $ass)
													{
												?>
											<option value="<?php echo $ass['id_kegiatan']?>"> <?php echo $ass['jenis']?></option>
												<?php } ?>		
										</select>
									</div>
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Tingkat Resiko</label>
							<div class="col-9">
								<select class="form-control" name="skala_resiko" >	
									<option value="<?php echo $r['skala_resiko']?>"><?php echo resiko($r['skala_resiko'])?></option>
										<?php foreach ($record_resiko as $ass)
											{
										?>
									<option value="<?php echo $ass['id']?>"> <?php echo $ass['keterangan']?></option>
										<?php } ?>		
								</select>
							</div>
					</div>

					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Area Pengawasan</label>
							<div class="col-9">
								<textarea name="area_pengawasan" class="form-control" rows="3"><?php echo $r['area_pengawasan'];?></textarea>
							</div>
							
					</div>
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Tujuan/Sasaran Pengawasan</label>
							<div class="col-9">
								<textarea name="sasaran" class="form-control" rows="3"><?php echo $r['sasaran'];?></textarea>
							</div>		
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Ruang Lingkup/Satker</label>
							<div class="col-9">
								<select id="kota2" class="form-control" multiple="multiple" name="kota2[]" placeholder="NO">
									<option value="<?php echo $r['satker']?>"><?php echo satker($r['satker'])?></option>
										<?php foreach ($record_satker as $ass)
											{
										?>
									<option value="<?php echo $ass['nama_satker']?>"<?php echo in_array($ass['nama_satker'], unserialize($r['satker'])) ? 'selected="selected"' : '' ?>><?php echo $ass['nama_satker']?></option>
										<?php } ?>		
								</select>
							</div>	
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Tanggal Mulai</label>
						<div class="col-lg-9 col-xl-6">
								<input id="datetime-local" type="text" name="start" class="form-control" value="<?php echo $r['start']?>">
								<p>Keterangan : Jam Menit Harus = 12:01 AM</p>
						</div>		
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Tanggal Akhir</label>
						<div class="col-lg-9 col-xl-6">
								<input id="datetime-local1" type="text" name="end" class="form-control" value="<?php echo $r['end']?>">
								<p>Keterangan : Jam Menit Harus = 11:01 PM</p>
						</div>		
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Jumlah Laporan</label>
						<div class="col-9">
							<input type="number" name="jml_laporan" class="form-control" value="<?php echo $r['jml_laporan']?>">
						</div>		
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Rencana Laporan</label>
						<div class="col-9">
							<input type="date" name="rpl" class="form-control" value="<?php echo $r['rpl']?>">
						</div>		
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Sarana dan Prasarana</label>
							<div class="col-lg-9 col-xl-6">
								<div class="row row-space-6">
									<div class="col-12">
										<textarea type="text" name="sarpras" class="form-control" rows="3"><?php echo $r['sarpras'];?></textarea>
									</div>
								</div>
							</div>	
					</div>
					
					<div class="form-group row m-b-10">
						<label class="col-lg-3 text-lg-right col-form-label">Warna Kegiatan</label>
							<div class="col-lg-9 col-xl-6">
								<div class="row row-space-6">
									<div class="col-12">
										<input id="color" name="color" type="color" class="form-control" value="<?php echo $r['color'];?>">
									</div>
								</div>
							</div>	
					</div>
					<div class="form-group row m-b-10">
							<label class="col-lg-3 text-lg-right col-form-label"></label>
								<div class="col-lg-9 col-xl-6">
									<button type="submit" name="submit" class="btn btn-success">Simpan</button>
								
								</div>
						</div>								
					</div>
		</div>			
		</fieldset>
			
</form>
								
						
		</div>
	</div>
	
	
	
	<script>
           
		$("#kota2").select2({
			placeholder: "Please Select"
		});
	});
        </script>