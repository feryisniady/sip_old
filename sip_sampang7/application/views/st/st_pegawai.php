



<SCRIPT language="javascript">
	function addRow(tableID){
		var table = document.getElementById(tableID);
		var rowCount = table.rows.length;
		var row = table.insertRow(rowCount);
		var colCount = table.rows[0].cells.length;

		for(var i=0;i<colCount;i++){
			var newcell=row.insertCell(i);newcell.innerHTML=table.rows[0].cells[i].innerHTML;switch(newcell.childNodes[0].type){case"text":newcell.childNodes[0].value="";break;case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;break;}}}

	function deleteRow(tableID){try{var table=document.getElementById(tableID);var rowCount=table.rows.length;for(var i=0;i<rowCount;i++){var row=table.rows[i];var chkbox=row.cells[0].childNodes[0];if(null!=chkbox&&true==chkbox.checked){if(rowCount<=1){alert("Cannot delete all the rows.");break;}

table.deleteRow(i);rowCount--;i--;}}}catch(e){alert(e);}}</SCRIPT>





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

			echo validation_errors('<div class="alert alert-success">','</div>');

		?>

		

		<?php echo form_open_multipart($this->uri->segment(1).'/st_pegawai'); ?>

		<?php echo  $this->session->flashdata('pesan'); ?>			

		<?php {  ?>

								

			<div class="col-xl-8">

				<div class="panel-body">

					<div class="table-responsive">

						<table class="table m-b-0">

							<thead>

								<tr>

									<th>Unit Kerja</th><th>:</th><th><div class="left"><?php echo mst_unit_kerja($y['nama_unit_kerja']);?></div></th>

								</tr>

							</thead>

							<tbody>

								<tr><td>Nomor Surat Tugas</td><td>:</td><td><?php echo $y['no_st'];?></td></tr>

								<tr><td>Kegiatan</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>

								<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>

								<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>

							</tbody>

						</table>

					</div>		

				</div>

			</div>

			

			<input type="hidden" name="id_st" value="<?php echo $y['id_st'];?>" class="form-control" />

	

					<table class="table table-bordered">

					<tr>

						<td><INPUT type="button" value=" Tambah Pegawai" onclick="addRow('dataTable')"/><td>

							<table id="dataTable" class="table table-bordered">

								<tr>

									<td>

										<select class="form-control" id="nip" name="nip[]" >																	

										<?php foreach ($record_auditor as $ass) { ?>

										<option value="<?php echo $ass['nip']?>"> <?php echo $ass['nama']?> | 

											<div class="invalid-feedback"> <?php echo $ass['jabatan_pegawai']?></div>

											</option>

										<?php } ?>		

										</select>	

									</td>

									<td>

										<select class="form-control" id="jabatan_st" name="jabatan_st[]" >																	

										<?php foreach ($record_jabatan as $ass) { ?>

										<option value="<?php echo $ass['jabatan_st']?>"><?php echo $ass['jabatan_st']?></option>

										<?php } ?>		

										</select>	

									</td>

											</tr>

										</TABLE>

											<div class="clearfix form-actions">

												<div class="col-md-offset-3 col-md-9">

													<button type="submit" name="submit" class="btn btn-info"><i class="ace-icon fa fa-check bigger-110"></i>Simpan</button>

												</div>

											</div>

									</tr>

							</table>

							</form>

							<?php

							}

							?>		

						

		</div>

	</div>