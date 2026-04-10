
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
	
	<table id="data-table" class="table table-striped table-bordered nowrap" width="100%">
		<thead>
			<tr>
				<th width="1%">No.</th>
				<th width="20%">NOMOR PKA</th>
				<th width="18%">PROSEDUR PKA AUDIT</th>
				<th width="18%">KETERANGAN</th>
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
			<td><?php echo $r->no_pka_audit;?>/PKA/<?php echo $y['tahun']; ?></td>
			<td>
				<?php
						//cek review dalnis
						$id_st    			=  $this->uri->segment(3);
						$id_no_pka_audit    =  $r->id_no_pka_audit;
						$sql 	= "SELECT id_st, id_no_pka_audit FROM pka_audit_dalnis  WHERE id_st = '$id_st' AND id_no_pka_audit='$id_no_pka_audit'"; 
						$query 	= $this->db->query($sql);
						if($query->num_rows == 0)
						{
						   echo " Belum dikirim oleh Ketua Tim" ;
						}
						 else
							 {
								echo "  PKA Ketua Tim sudah dibuat
									<a class='btn btn-success btn-sm' href='".base_url()."pka_audit_dalnis/post/$r->id_no_pka_audit/$r->id_st/$r->tujuan_satker/$r->tahun'>Simpan</a>
								" ;
							 }
					?>
			</td>
			<td>
				<?php
						//cek review dalnis
						$id_st    			=  $this->uri->segment(3);
						$id_no_pka_audit    =  $r->id_no_pka_audit;
						$sql 	= "SELECT id_st, id_no_pka_audit FROM pka_audit_dalnis_fix  WHERE id_st = '$id_st' AND id_no_pka_audit='$id_no_pka_audit'"; 
						$query 	= $this->db->query($sql);
						if($query->num_rows == 0)
						{
						   echo " PKA Audit Belum direviu Pengendali Teknis" ;
						}
						 else
							 {
								echo " 
									<a class='btn btn-success btn-sm' href='".base_url()."reviu_pka_audit/data/$r->id_no_pka_audit/$r->id_st/$r->tujuan_satker/$r->tahun'>Reviu PKA</a>
								" ;
							 }
					?>
			</td>
		
		</tr>
		<?php $i++;}?>
	</tbody>	
	</table>	
	
		</div>
	</div>