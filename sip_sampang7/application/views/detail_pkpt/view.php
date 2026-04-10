
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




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
		
		<?php
			if($this->session->userdata('level')==7)
			{  
		?>
		<?php $id_pkpt =  $this->uri->segment(3); ?>
		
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
		
		
		
		
		<div class="panel-body">
			<a href="#modal-dialog" class="btn btn-sm btn-success" data-toggle="modal">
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
					  <?php $no=1; foreach($record as $row): ?>
					  <tr>
						  <td><?php echo $no++; ?></td>
						  <td><?php echo $row->title; ?></td>
						  <td><?php echo $row->area_pengawasan; ?></td>
						  <td>jumlah satker</td>
						  <td><?php echo tgl_indo ($row->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo ($row->end);?></td>
						  <td>
							  <center>
								<div class="tooltip-demo">
								  <a data-toggle="modal" data-target="#modal-edit<?=$row->ID;?>" class="btn btn-warning btn-circle" data-popup="tooltip" data-placement="top" title="Edit Data"><i class="fa fa-edit"></i></a>
								  <a href="<?php echo site_url('detail_pkpt/delete/'.$row->ID); ?>" onclick="return confirm('Apakah Anda Ingin Menghapus Data <?=$row->ID;?> ?');" class="btn btn-danger btn-circle" data-popup="tooltip" data-placement="top" title="Hapus Data"><i class="fa fa-trash"></i></a>
								  
						
								  
								</div>
							  </center>
						  </td>
						  
						  <td>
								<?php if(CariJmltim_penugasan($row->ID) == 0) { ?> 
									<a href="<?php echo base_url('pkpt_pegawai/post/'.$row->ID.'/'.$row->id_pkpt) ?>"class="btn btn-success btn-sm"><i class="glyphicon glyphicon-user">Setup Tim</i></i></a>			
									<?php } else {echo " 
								<span class='label label-warning'>Terdapat Tim Penugasan</span>
								";} 
								?>	
							</td>
					  </tr>
					  <?php endforeach; ?>
				  </tbody>
              </table>
		
		

	<!-- #modal-input -->
	<form action="<?php echo site_url('detail_pkpt/create');?>" method="post">
	<div class="modal fade" id="modal-dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title">Input Kegiatan PKPT</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					</div>
					<div class="modal-body">
						<fieldset>
							<input type="hidden" name="id_pkpt" class="form-control" value="<?php echo $id_pkpt;?>">
							<div class="form-group">
								<label for="exampleInputEmail1">Unit Yang Melaksanakan</label>
									<select class="form-control" name="title" data-width="100%">
										<?php foreach ($unit_kerja->result() as $row) :?>
											<option value="<?php echo $row->nama_unit_kerja;?>"><?php echo $row->nama_unit_kerja;?></option>
										<?php endforeach;?>
									</select>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Jenis Pengawasan</label>
									<select class="form-control" name="jenis" data-width="100%">
										<?php foreach ($mst_kegiatan->result() as $row) :?>
											<option value="<?php echo $row->id_kegiatan;?>"><?php echo $row->jenis;?></option>
										<?php endforeach;?>
									</select>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Area Pengawasan</label>
								<input type="text" name="area_pengawasan" class="form-control">
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Tujuan/Sasaran Pengawasan</label>
								<textarea type="text" name="sasaran" class="form-control" rows="3"></textarea>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Ruang Lingkup/Satker</label>
									<select class="multiple-select2 form-control" multiple="multiple" name="satker[]" placeholder="NO">
										<?php foreach ($satker->result() as $row) :?>
											<option value="<?php echo $row->id_satker;?>"><?php echo $row->nama_satker;?></option>
										<?php endforeach;?>
									</select>
									
									
									
									
									
									<select class="js-example-basic-single" name="state">
										  <option value="AL">Alabama</option>
											...
										  <option value="WY">Wyoming</option>
									</select>
									
									
									
									
									
									
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Tahun Pengawasan</label>
									<select class="form-control" name="th_pengawasan" data-width="100%">
										<?php foreach ($mst_tahun_pengawasan->result() as $row) :?>
											<option value="<?php echo $row->id;?>"><?php echo $row->nilai;?></option>
										<?php endforeach;?>
									</select>
							</div>
							<div class="form-group">
								<label for="exampleInputEmail1">Tanggal Mulai</label>
									<input id="datetime-local" type="datetime-local" name="start" class="form-control" placeholder="Tanggal Mulai" required>
									<p>Keterangan : Jam Menit Harus = 12:01 AM</p>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Tanggal Akhir</label>	
									<input id="datetime-local1" type="datetime-local" name="end" class="form-control" placeholder="Tanggal Akhir" required>
									<p>Keterangan : Jam Menit Harus = 11:01 PM</p>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Rencana Laporan</label>	
									<div class="input-group date" id="datetimepicker1">
										<input type="date" name="rpl" class="form-control" required>
										<div class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</div>
									</div>	
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Jumlah Laporan</label>
								<input type="text" name="jml_laporan" class="form-control">
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Tingkat Resiko</label>
									<select class="form-control" name="skala_resiko" data-width="100%">
										<?php foreach ($mst_tingkat_resiko->result() as $row) :?>
											<option value="<?php echo $row->id;?>"><?php echo $row->keterangan;?></option>
										<?php endforeach;?>
									</select>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Sarana dan Prasarana</label>
								<textarea type="text" name="sarpras" class="form-control" rows="3"></textarea>
							</div>
							
							<div class="form-group">
								<label for="exampleInputEmail1">Warna Kegiatan</label>
								<input id="color" name="color" type="color" class="form-control">
							</div>
					
						</fieldset>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-success">Simpan</button>
					</div>
				</div>
			</div>
		</div>
	</form>
		
		
		
		

<?php $no=0; foreach($record as $row): $no++; 

?>		

<div id="modal-edit<?=$row->ID;?>" class="modal fade">
    <div class="modal-dialog">
      <form action="<?php echo site_url('detail_pkpt/update'); ?>" method="post">
      <div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Edit Kegiatan PKPT</h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
			</div>
			<div class="modal-body">
			  <input type="hidden" readonly value="<?=$row->ID;?>" name="ID" class="form-control" >
			  <input type="hidden" readonly value="<?=$row->id_pkpt;?>" name="id_pkpt" class="form-control" >
				<fieldset>
					<div class="form-group">
						<label for="exampleInputEmail1">Unit Yang Melaksanakan</label>
							<select class="form-control" name="title" data-width="100%">
								<?php foreach ($unit_kerja->result() as $raw) {  ?>
									<option value="<?php echo $raw->nama_unit_kerja;?>"
									<?php if($raw->nama_unit_kerja == $row->title) { echo "selected"; } ?>>
									<?php echo $raw->nama_unit_kerja;?></option>
								<?php } ?>
							</select>
					</div>
						
					<div class="form-group">
						<label for="exampleInputEmail1">Jenis Pengawasan</label>
							<select class="form-control" name="jenis" data-width="100%">
								<?php foreach ($mst_kegiatan->result() as $raw) { ?>
									<option value="<?php echo $raw->id_kegiatan;?>"
									<?php if($raw->id_kegiatan == $row->jenis) { echo "selected"; } ?>><?php echo $raw->jenis;?></option>
								<?php } ?>
							</select>	
					</div>
						
					<div class="form-group">
						<label for="exampleInputEmail1">Area Pengawasan</label>
						<input type="text" name="area_pengawasan" value="<?php echo $row->area_pengawasan ?>" required class="form-control">
					</div>
						
					<div class="form-group">
						<label for="exampleInputEmail1">Tujuan/Sasaran Pengawasan</label>
						<textarea type="text" name="sasaran" class="form-control" rows="3"><?php echo $row->sasaran; ?></textarea>
					</div>
							
					<div class="form-group">
						<label for="exampleInputEmail1">Tahun Pengawasan</label>
							<select class="form-control" name="th_pengawasan" data-width="100%">
								<?php foreach ($mst_tahun_pengawasan->result() as $raw) { ?>
									<option value="<?php echo $raw->nilai;?>"
									<?php if($raw->nilai == $row->th_pengawasan) { echo "selected"; } ?>><?php echo $raw->nilai;?></option>
								<?php } ?>
							</select>	
					</div>
					
					<div class="form-group">
						<label for="exampleInputEmail1">Tanggal Mulai</label>
							<input id="datetime-local" type="text" name="start" class="form-control" value="<?php echo $row->start ?>" required>
							<p>Keterangan : Jam Menit Harus = 12:01 AM</p>
					</div>
					
					<div class="form-group">
						<label for="exampleInputEmail1">Tanggal Akhir</label>
							<input id="datetime-local" type="text" name="end" class="form-control" value="<?php echo $row->end ?>" required>
							<p>Keterangan : Jam Menit Harus = 11:01 PM</p>
					</div>
					
					<div class="form-group">
						<label for="exampleInputEmail1">Rencana Laporan</label>	
							<div class="input-group date" id="datetimepicker1">
								<input type="date" name="rpl" class="form-control" value="<?php echo $row->rpl ?>" required>
								<div class="input-group-addon">
									<i class="fa fa-calendar"></i>
								</div>
							</div>	
					</div>
					
					<div class="form-group">
						<label for="exampleInputEmail1">Jumlah Laporan</label>
						<input type="text" name="jml_laporan" value="<?php echo $row->jml_laporan ?>" class="form-control">
					</div>
			
					<div class="form-group">
						<label for="exampleInputEmail1">Tingkat Resiko</label>
							<select class="form-control" name="skala_resiko" data-width="100%">
								<?php foreach ($mst_tingkat_resiko->result() as $raw) { ?>
									<option value="<?php echo $raw->id;?>"
									<?php if($raw->id == $row->skala_resiko) { echo "selected"; } ?>><?php echo $raw->keterangan;?></option>
								<?php } ?>
							</select>	
					</div>
							
					<div class="form-group">
						<label for="exampleInputEmail1">Sarana dan Prasarana</label>
						<textarea type="text" name="sarpras" class="form-control" rows="3"><?php echo $row->sarpras ?></textarea>
					</div>
					
					<div class="form-group">
						<label for="exampleInputEmail1">Warna Kegiatan</label>
						<input id="color" name="color" type="color" value="<?php echo $row->color ?>"class="form-control">
					</div>
							
				
					<div class="form-group">
						<label for="exampleInputEmail1">Ruang Lingkup/Satker</label>
						
							<select class="bootstrap-select strings" multiple="multiple" id="satker"  name="satker_edit[]" data-width="100%" data-live-search="true" multiple required>
							
								<?php foreach ($satker->result() as $row) {?>
									<option value="<?php echo $row->id_satker;?>"><?php echo $row->nama_satker;?></option>
								<?php } ?>
							</select>
					</div>
		
					</fieldset>	
			  <br>
			</div>
			
			  <div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-warning"><i class="icon-pencil5"></i> Edit</button>
			  </div>
        </form>
    </div>
  </div>
</div>
<?php endforeach; ?>





<form action="<?php echo site_url('detail_pkpt/delete');?>" method="post">
		<div class="modal fade" id="DeleteModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLabel">Delete Package</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		      <div class="modal-body">

				<h4>Are you sure to delete this package?</h4>

		      </div>
		      <div class="modal-footer">
		      	<input type="hidden" name="delete_id" value="" required>
		        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">No</button>
		        <button type="submit" class="btn btn-success btn-sm">Yes</button>
		      </div>
		    </div>
		  </div>
		</div>
	</form>	
		
	
		
		</div>
		
		
		<?php
			
			}  
		?>
	</div>
	


