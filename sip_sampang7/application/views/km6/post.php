
<SCRIPT language="javascript">function addRow(tableID){var table=document.getElementById(tableID);var rowCount=table.rows.length;
var row=table.insertRow(rowCount);var colCount=table.rows[0].cells.length;
for(var i=0;i<colCount;i++){var newcell=row.insertCell(i);newcell.innerHTML=table.rows[0].cells[i].innerHTML;switch(newcell.childNodes[0].type){case"text":newcell.childNodes[0].value="";break;case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;break;}}}
function deleteRow(tableID){try{var table=document.getElementById(tableID);var rowCount=table.rows.length;for(var i=0;i<rowCount;i++){var row=table.rows[i];var chkbox=row.cells[0].childNodes[0];if(null!=chkbox&&true==chkbox.checked){if(rowCount<=1){alert("Cannot delete all the rows.");break;}
table.deleteRow(i);rowCount--;i--;}}}catch(e){alert(e);}}</SCRIPT>
<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>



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
			$id_st  	 			=  $this->uri->segment(3);
			$tujuan_satker  		=  $this->uri->segment(4);
			$tahun  				=  $this->uri->segment(5);
		?>
		<?php 
			echo  $this->session->flashdata('pesan'); 
		?>			

		<input type="hidden" name="id_st" value="<?php echo $id_st ?>"/>
		<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker ?>"/>
		<input type="hidden" name="tahun" value="<?php echo $tahun ?>"/>
								
			
			<div class="col-xl-8">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<thead>
							<tr>
								<th>Nomor Surat Tugas</th><th>:</th><th><div class="left"><?php echo $y['no_st'];?></div></th>
							</tr>
						</thead>
						<tbody>
							<tr><td>Perihal</td><td>:</td><td><?php echo $y['desk_st'];?></td></tr>
							<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
							<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
						</tbody>
					</table>
				</div>		
			</div>
		</div>
		
		<table class="table table-bordered m-b-0">
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">NOTULENSI KESEPAKATAN</legend>
			<tr>
				<td width="250">Waktu Rapat Koordinasi <span class="style1">*</span></td>
				<td><input type="date"  name='waktu_rapat_koordinasi' class="form-control" min= "<?php echo $km['start'];?>" max="<?php echo $km['end'];?>" required />
				</td>
				<td>
					<div class="input-group date" id="datetimepicker1">
											<input type="text" class="form-control">
											<div class="input-group-addon">
												<i class="fa fa-calendar"></i>
											</div>
										</div>
				</td>
			</tr>
			<tr>
				<td width="250">Nama Obyek Pengawasan</td>
				<td><?php echo satker ($y['tujuan']);?>
				</td>
			</tr>
			<?php foreach ($record_km4 as $ass) { ?>
			<tr>
				<td width="250">Tujuan Pengawasan</td>
				<td><?php echo $ass->tujuan_pengawasan;?></td>
			</tr>
			<?php } ?>	
			
			
			<tr>
				<td width="250">Prosedur Pengawasan</td>
				<td>
					<?php
							$i=1;
							foreach ($record_pka_fix as $r)
							 {
						?>
					
						<?php echo $i;?>. <?php echo $r->prosedur;?><br>
						
					<?php $i++;}?>
				</td>
			</tr>
			<tr>
				<td width="250">Waktu Pelaksanaan Survei Pendahuluan</td>
				<td><input type="date"  name='waktu_sp' class="form-control" />
				</td>
			</tr>
			<tr>
				<td width="250">Waktu Pelaksanaan Pengawasan</td>
				<td><?php echo tgl_indo ($km['start']);?> s.d <?php echo tgl_indo ($km['end']);?>
				</td>
			</tr>
			<tr>
				<td width="250">Waktu Penyelesaian Laporan <span class="style1">*</span></td>
				<td><input type="date"  name='laporan' class="form-control" min= "<?php echo $km['start'];?>" /></td>
			</tr>
			<tr>
				<td width="250">Tim yang akan ditugaskan</td>
				<td>
					<?php
							$i=1;
							foreach ($record_st as $r)
							 {
						?>
					
						<?php echo $i;?>. <?php echo $r->jabatan_st;?> : &nbsp;<?php echo pegawai($r->nip);?><br>
						
					<?php $i++;}?>
				</td>
			</tr>
			
			<tr>
				<td width="250">Contact Person Auditi<span class="style1">*</span></td>
				<td><input type="text"  name="cp" class="form-control" required />
				</td>
			</tr>
			<tr>
				<td width="250">Telepon<span class="style1">*</span></td>
				<td><input type="text"  name="tlp_cp" class="form-control" required />
				</td>
			</tr>
		</table>
			
		<hr>
			<center><h4>Peserta Instansi Auditi</h4></center>
			<table class="table table-bordered m-b-0">
				<tr>
					<td width="250"><INPUT type="button" value=" Tambah Peserta Rapat Auditi" onclick="addRow('dataTable')"/><td>
						<table id="dataTable" class="table table-bordered">
							<tr>
								<td>Nama <span class="style1">*</span>:<input type="text" name="nama[]" id="nama" class="form-control"required /></td>
								<td>NIP <span class="style1">*</span>:<input type="text" name="nip_auditi[]" id="nip_auditi" class="form-control" required /></td>
								<td>Jabatan <span class="style1">*</span>:<input type="text" name="jabatan_auditi[]" id="jabatan_auditi" class="form-control" required /></td>			
							</tr>
						</table>
							<div class="clearfix form-actions">
								<div class="col-md-offset-3 col-md-9">
									<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
								</div>
							</div>
				</tr>
			</table>
		</form>
								
						
		</div>
	</div>