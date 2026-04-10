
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
			$id_st  	 	=  $this->uri->segment(3);
			$tujuan_satker  =  $this->uri->segment(4);
			$tahun  	 	=  $this->uri->segment(5);
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
		
		<input type="hidden" name="id_st" value="<?php echo $id_st ?>"/>
		<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker ?>"/>
		<input type="hidden" name="tahun" class="form-control" value="<?php echo $tahun ?>" />
		
		<div class="col-xl-6">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table m-b-0">
					<thead>
						<tr>
							<th>Nomor Surat Tugas</th><th>:</th><th><div class="left"><?php echo $y['no_st'];?></div></th>
						</tr>
					</thead>
					<tbody>
						<tr><td>Kegiatan</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>
						<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
						<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
					</tbody>
				</table>
			</div>		
		</div>
	</div>
		
		
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">FORMULIR ANGGARAN WAKTU AUDIT (KEGIATAN)</legend>
		
		
		<table class="table table-bordered m-b-0">
		
		<?php 	foreach ($record_kp as $kp) { ?>
		
		<input type="hidden" class="form-control" name="id_kartu_penugasan" value="<?php echo $kp->id_kartu_penugasan ;?>"/>
		<input type="hidden" class="form-control" name="id_st" value="<?php echo $y['id_st'];?>"/>
		<input type="hidden" class="form-control" name="tujuan_satker" value="<?php echo $y['tujuan'];?>"/>
		<input type="hidden" class="form-control" name="tahun" value="<?php echo $y['tahun'];?>"/>
		<input type="hidden" class="form-control" name="nip" value="<?php echo $this->session->userdata('nip');?>"/>
			
			<tr>
			  <td><strong>1</strong>.</td>
			  	<td width="250"><strong>Nama Objek Audit</strong></td>
			  	<td><?php echo satker($kp->tujuan) ;?></td>
			</tr>
			<tr>
			  <td><strong>2.</strong></td>
			  	<td width="250"><strong>Alamat</strong></td>
			  	<td><?php echo $kp->alamat ;?></td>
			</tr>
			<tr>
			  <td><strong>3.</strong></td>
			  	<td width="250"><strong>Sasaran</strong></td>
			  <td><?php echo $kp->sasaran ;?></td>
			</tr>
			<tr>
			  <td><strong>4.</strong></td>
			  	<td width="250"><strong>Nomor Kartu Pengawasan </strong></td>
			  	<td>KP- 094/<?php echo $kp->no_kp ;?>/434.100/<?php echo $kp->tahun ;?></td>
			</tr>
			<tr>
			  <td><strong>5.</strong></td>
			  	<td width="250"><strong>Tahun</strong></td>
			  	<td><?php echo $kp->tahun ;?></td>
			</tr>
		<?php } ?>
			<tr>
			  <td><strong>6.</strong></td>
			  <td colspan="2"><strong>PERSIAPAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
				<td><input type="date" name="persiapan_start" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				<td><input type="date" name="persiapan_end" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
			<tr>
			  <td><strong>7.</strong></td>
			  <td colspan="2"><strong>PELAKSANAAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
				<td><input type="date" name="pelaksanaan_start" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				<td><input type="date" name="pelaksanaan_end" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
			<tr>
			  <td><strong>8.</strong></td>
			  <td colspan="2"><strong>PENYELESAIAN</strong></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Dari Tanggal </td>
				<td><input type="date" name="penyelesaian_start" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sampai dengan tanggal </td>
				<td><input type="date" name="penyelesaian_end" class="form-control" min="<?php echo $kp->start ;?>" max="<?php echo $kp->end ;?>"/></td>
			</tr>
		</table>
		
			<tr>
				<td></td><td colspan="2"> 
					<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
				</td>
			</tr>		
	</form>
			<?php
				}
			?>		
						
		</div>
	</div>