
<SCRIPT language="javascript">function addRow(tableID){var table=document.getElementById(tableID);var rowCount=table.rows.length;
var row=table.insertRow(rowCount);var colCount=table.rows[0].cells.length;
for(var i=0;i<colCount;i++){var newcell=row.insertCell(i);newcell.innerHTML=table.rows[0].cells[i].innerHTML;switch(newcell.childNodes[0].type){case"text":newcell.childNodes[0].value="";break;case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;break;}}}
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
				// Error
				echo validation_errors('<div class="alert alert-success">','</div>');
		?>
		<?php
			echo form_open_multipart('pkpt_pegawai/post');			
			$class      ="class='form-control' id='level'";
		?>
		<?php 
			$id  	 =  $this->uri->segment(3);
			$id_pkpt  	 =  $this->uri->segment(4);
			echo  $this->session->flashdata('pesan'); 
		?>		
		
		<div class="alert alert-yellow fade show m-b-10">
				
			<table class="table table-hover m-b-0 text-inverse">
				<tbody>
					<tr>
						<th width="1%"></th><td>Pelaksana Kegiatan</td><td><?php echo $y['title'];?></td>
					</tr>
					<tr>
						<th width="1%"></th><td width="25%">Jenis Kegiatan</td><td><?php echo mst_kegiatan($y['jenis']);?></td>
					</tr>
					<tr>
						<th width="1%"></th><td>Kegiatan</td><td><?php echo $y['area_pengawasan'];?></td></tr>
					<tr>
						<th width="1%"></th><td>Waktu Pelaksanaan</td><td><?php echo tgl_indo($y['start']);?> s.d <?php echo tgl_indo($y['end']);?> </td>
					</tr>
				</tbody>
			</table>

				
		</div>


				<?php {  ?>
				<table class="table table-bordered">
					<tr>
						<td><INPUT type="button" value=" Tambah Pegawai" onclick="addRow('dataTable')"/><td>
						<table id="dataTable" class="table table-bordered">
							<tr>
								<td>
									<input type='hidden' name='ID[]' value="<?php echo $id;?>">
									<input type='hidden' name='id_pkpt[]' value="<?php echo $y['id_pkpt'];?>">
									<input type='hidden' name='tahun[]' value="<?php echo $y['tahun'];?>">
								</td>
								<td>
									<label for="exampleInputEmail1">Nama Pegawai</label>
									<select class="form-control" id="nip" name='nip[]'>
										<?php foreach ($record4 as $ass) { ?>
											<option value="<?php echo $ass['nip']?>"><?php echo $ass['nama']?> | <?php echo $ass['jabatan_pegawai']?></option>
										<?php } ?>		
									</select>	
								</td>
								<td>
									<label for="exampleInputEmail1">Peran Dalam Tim</label>
									<select class="form-control" id="jabatan_st" name='jabatan_st[]' >
										<?php foreach ($record5 as $ass) { ?>
											<option value="<?php echo $ass['jabatan_st']?>"><?php echo $ass['jabatan_st']?></option>
										<?php } ?>	
									</select>
								</td>
								<td>
									<label for="exampleInputEmail1">JLH</label>
									<input type="number" name='jlh[]' class="form-control">
								</td>
								<td>
									<label for="exampleInputEmail1">Hari Pengawasan</label>
									<input type="number" name='hp[]' class="form-control">
								</td>
								<td>
									<label for="exampleInputEmail1">Rincian Per Personil</label>
									<input type="number" name='rincian[]' class="form-control">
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