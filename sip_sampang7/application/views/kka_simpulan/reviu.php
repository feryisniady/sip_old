
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>
	</ol>
		<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>

	<div class="row">
		<!-- begin col-8 -->
		<div class="col-xl-6">
			<!-- begin panel -->
			<div class="panel panel-inverse" data-sortable-id="index-1">
				<div class="panel-heading">
					<h4 class="panel-title"><?php echo anchor($this->uri->segment(1),$title);?></h4>
					<div class="panel-heading-btn">
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
					</div>
				</div>
				<?php
					$anggota  =  $this->uri->segment(3);
					$id_no_pka_audit  =  $this->uri->segment(4);
					$id_st  =  $this->uri->segment(5);
					$tujuan_satker  =  $this->uri->segment(6);
					$tahun  =  $this->uri->segment(6);
				?>
				
				<div class="panel-body pr-1">
					<div class="invoice-company">
						<span class="pull-right hidden-print">
							<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10" target='blank'>
								<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print
							</a>
						</span>
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th width="1%">No.</th>
								<th width="25%">Prosedur</th>
								<th width="15%">Anggota Tim</th>
								<th width="6%">Rencana Waktu</th>
								<th><div align="center">Hasil Observasi</div></th>
								<th><div align="center">Edit/Hapus</div></th>
								<th><div align="center">Input Simpulan Audit</div></th>
							</tr>
						</thead>

						<tbody>
							<?php
								$i=1;
								foreach ($record2 as $r)
								 {
							?>
							<tr>
								<td><?php echo $i;?></td>
								<td><?php echo $r->prosedur;?></td>
								<td><?php echo pegawai($r->anggota);?></td>
								<td><?php echo $r->rencana_waktu;?> &nbsp; JP 
									<input type="hidden" name="rencana_waktu[]" value="<?php echo $r->rencana_waktu;?>"/>
								</td>
								<td><?php echo $r->observasi;?></td>
								<td class="center">
									<div align="center">
										<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$r->id_kka_ikhtisar.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun ;?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
										
										<a href="<?php echo base_url().''.$this->uri->segment(1).'/delete/'.$r->id_kka_ikhtisar.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun ;?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
										
									</div>
								</td>	
								<td class="center">
									<div align="center">
										<a href="<?php echo base_url().'kka_simpulan/post/'.$r->id_kka_ikhtisar.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun ;?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i></a>
									
									</div>
								</td>	
							</tr>
							<?php $i++;}?>
						</tbody>	
					
				</table>	
				</div>
			</div>
		</div>
		
		<div class="col-xl-6">
			<!-- begin panel -->
			<div class="panel panel-inverse" data-sortable-id="index-6">
				<div class="panel-heading">
					<h4 class="panel-title">Kertas kerja Audit Simpulan </h4>
					<div class="panel-heading-btn">
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
					</div>
				</div>
				<div class="table-responsive">
					<table class="table table-valign-middle table-panel mb-0">
						dede
					</table>
				</div>
			</div>
			<!-- end panel -->
		</div>
		<!-- end col-4 -->
	</div>
	<!-- end row -->
