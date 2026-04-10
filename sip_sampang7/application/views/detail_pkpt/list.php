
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
			if($this->session->userdata('level')==7)
			{  
		?>
		<?php 
			$id_pkpt          =  $this->uri->segment(3);
		?>
		<div class="col-xl-6">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<thead>
							<tr>
								<th>Nomor PKPT</th><th>:</th><th><div class="left"><?php echo $y['no_pkpt'];?></div></th>
							</tr>
						</thead>
						<tbody>
							<tr><td>Tanggal PKPT</td><td>:</td><td><?php echo tgl_indo($y['tgl_pkpt']);?></td></tr>
							<tr><td>Tahun</td><td>:</td><td><?php echo $y['tahun'];?></td></tr>
							
						</tbody>
					</table>
				</div>		
			</div>
		</div>
		<p>
			<a href="#modal-dialog" class="btn btn-sm btn-primary" data-toggle="modal">
				<i class="fa fa-plus"></i> Tambah Kegiatan
			</a>
		
			<hr>
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No.</th>
						<th>PELAKSANA KEGIATAN</th>
						<th>KEGIATAN</th>
						<th>SATKER</th>
						<th>RENCANA</th>
						<th>EDIT/HAPUS</th>	
						<th>STATUS PENUGASAN</th>	
					</tr>
				</thead>
				<tbody>
						<?php 	$i=1; foreach ($record as $r)
							{
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $r->title;?></td>
							<td><?php echo $r->area_pengawasan;?></td>
							<td><?php echo serialize_ke_string ($r->satker) ?></td>
							
							<td><?php echo tgl_indo ($r->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo ($r->end);?></td>
				  
							  <td>
								  <center>
									<div class="tooltip-demo">
									  
									  <a href="<?php echo base_url('detail_pkpt/edit/'.$r->ID) ?>"class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
							
									  <a href="<?php echo site_url('detail_pkpt/delete/'.$r->ID); ?>" onclick="return confirm('Apakah Anda Ingin Menghapus Data <?=$r->ID;?> ?');" class="btn btn-danger btn-circle" data-popup="tooltip" data-placement="top" title="Hapus Data"><i class="fa fa-trash"></i></a>
									  
									</div>
								  </center>
							  </td>
						   
							<td>
								<?php if(CariJmltim_penugasan($r->ID) == 0) { ?> 
									<a href="<?php echo base_url('pkpt_pegawai/post/'.$r->ID.'/'.$r->id_pkpt) ?>"class="btn btn-success btn-sm"><i class="glyphicon glyphicon-user">Setup Tim</i></i></a>
												
									<?php } else {echo " 
											<span class='label label-warning'>Terdapat Tim Penugasan</span>
											";} 
									?>	
							</td>
						
					</tr>
						<?php $i++;}?>
					</tbody>
			</table>
					<?php
						}
					?>
		</div>
	</div>
	

	<form action="<?php echo site_url('detail_pkpt/save');?>" method="post">
	<div class="modal fade" id="modal-dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title">Input Kegiatan PKPT</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					</div>
					<div class="modal-body">
						<div class="row row-space-10">
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<input type="hidden" name="id_pkpt" class="form-control" value="<?php echo $id_pkpt;?>">
									<label for="exampleInputEmail1">Unit Yang Melaksanakan</label>
									<select class="form-control" data-live-search="true" data-style="btn-white" name="title" >																	
										<?php foreach ($record_unit_kerja as $ass) { ?>
										<option value="<?php echo $ass['nama_unit_kerja']?>"> <?php echo $ass['nama_unit_kerja']?></option>
										<?php } ?>		
									</select>
								</div>
								<div class="form-group m-b-10">
									<label for="exampleInputEmail1">Tahun Pengawasan</label>
									<select class="form-control" name="th_pengawasan" data-width="100%">
										<?php foreach ($record_tahun_pengawasan as $ass) { ?>
										<option value="<?php echo $ass['id']?>"> <?php echo $ass['id']?></option>
										<?php } ?>	
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Jenis Pengawasan</label>
									<select class="form-control" data-live-search="true" data-style="btn-white" name="jenis" >																	
										<?php foreach ($record_jenis as $ass) { ?>
										<option value="<?php echo $ass['id_kegiatan']?>"> <?php echo $ass['jenis']?></option>
										<?php } ?>		
									</select>
								</div>
								<div class="form-group m-b-10">
									<label for="exampleInputEmail1">Tingkat Resiko</label>
									<select class="form-control" name="skala_resiko" data-width="100%">
										<?php foreach ($record_resiko as $ass) { ?>
										<option value="<?php echo $ass['id']?>"> <?php echo $ass['keterangan']?></option>
										<?php } ?>	
									</select>
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Area Pengawasan</label>
									<input type="text" name="area_pengawasan" class="form-control">
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Tujuan/Sasaran Pengawasan</label>
									<textarea type="text" name="sasaran" class="form-control" rows="3"></textarea>
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Ruang Lingkup/Satker</label>
									<select id="kota2" class="form-control" multiple="multiple" name="kota2[]" placeholder="NO">
										<?php foreach ($record_satker as $ass) { ?>
										<option value="<?php echo $ass['nama_satker']?>"> <?php echo $ass['nama_satker']?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Tanggal Mulai</label>
									<input id="datetime-local" type="datetime-local" name="start" class="form-control" placeholder="Tanggal Mulai" required>
									<p>Keterangan : Jam Menit Harus = 12:01 AM</p>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Tanggal Akhir</label>	
									<input id="datetime-local1" type="datetime-local" name="end" class="form-control" placeholder="Tanggal Akhir" required>
									<p>Keterangan : Jam Menit Harus = 11:01 PM</p>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Rencana Laporan</label>	
									<div class="input-group date" id="datetimepicker1">
										<input type="date" name="rpl" class="form-control" required>
										<div class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</div>
									</div>	
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Jumlah Laporan</label>
									<input type="number" name="jml_laporan" class="form-control">
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Sarana dan Prasarana</label>
									<textarea type="text" name="sarpras" class="form-control" rows="3"></textarea>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group m-b-10 p-t-5">
									<label for="exampleInputEmail1">Warna Kegiatan</label>
									<input id="color" name="color" type="color" class="form-control">
								</div>
							</div>
						</div>
					</div>
					
					<div class="modal-footer">
						<button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-success">Simpan</button>
					</div>
				</div>
			</div>
		</div>
	</form>

	 <script>
            $(document).ready(function () {
                $("#kota2").select2({
                    placeholder: "Please Select"
                });
            });
			
			$(document).ready(function () {
                $("#kota3").select2({
                    placeholder: "Please Select"
                });
            });
        </script>

	
	