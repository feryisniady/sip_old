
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
		
		<?php $id_st          =  $this->uri->segment(3); ?>
		
		<div class="col-xl-12">
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table m-b-0">
						<thead>
							<tr>
								<th width="20%">Tahun</th><th width="2%">:</th><th><div class="left"><?php echo $y['tahun'];?></div></th>
							</tr>
						</thead>
						<tbody>
							<tr><td >Nomor Surat Tugas</td><td>:</td><td><?php echo $y['no_st'];?></td></tr>
							<tr><td>Kegiatan</td><td>:</td><td><?php echo $y['kegiatan'];?></td></tr>
							<tr><td>Tujuan</td><td>:</td><td><?php echo satker ($y['tujuan']);?></td></tr>
							<tr><td>Waktu Penugasan</td><td>:</td><td><?php echo tgl_indo($y['start']);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($y['end']);?></td></tr>
						</tbody>
					</table>
				</div>		
			</div>
		</div>
		<p>
			<a href="<?php echo base_url('st_pegawai/post/'.$y['id_st']) ?>" class="btn btn-primary">
			<i class="fa fa-plus"></i> Tambah Pegawai</a>
		</p>
		<table id="data-table" class="table table-striped table-bordered nowrap" width="100%">
		<thead>
			<tr>
				<th width="4%">No.</th>
				<th>NAMA PEGAWAI</th>
				<th>NIP</th>
				<th>JABATAN ST</th>
				<th></th>
				
			</tr>
		</thead>

	<tbody>
		<?php
            $i=1;
            foreach ($record as $r)
             {
        ?>
		<tr>
			<td><?php echo $i;?></td>
			<td><?php echo pegawai ($r->nip);?></td>
			<td><?php echo $r->nip;?></td>
			<td><?php echo $r->jabatan_st;?></td>
			<td class="center">
						<div align="center">
							<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$r->id_st_pegawai;?>"class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
							<a href="<?php echo base_url().''.$this->uri->segment(1).'/delete/'.$r->id_st_pegawai.'/'.$id_st;?>"class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>	
							
						</div>
			</td>	
			
		</tr>
		<?php $i++;}?>
	</tbody>	
	</table>	
		
		

	</div>
	</div>