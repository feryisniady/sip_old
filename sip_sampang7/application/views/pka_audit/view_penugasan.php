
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
			if($this->session->userdata('level')==11)
			{  
		?>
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
		
			<table id="example1" class="table table-bordered table-striped">
				<thead>
						<tr>
							<th width="1%">No.</th>
							<th width="20%">Kegiatan</th>
							<th width="5%">PKA</th>
							<th width="5%"><div align="center">Reviu Dalnis</div></th>
							<th width="5%"><div align="center">Simpulan/Temuan</div></th>
							<th width="5%"><div align="center">Rekomendasi</div></th>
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
							<td><?php echo $y['kegiatan'];?>
								di &nbsp;<?php echo satker($r->tujuan);?> pada tanggal <?php echo tgl_indo($r->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($r->end);?>
							</td>
							<td>
								<a class="btn btn-primary btn-sm" href="<?php echo base_url().''.$this->uri->segment(1).'/data/'.$r->nip.'/'.$r->id_st;?>">
									PKA
								</a>
							</td>
							
							
							<td> <div align="center">
								<?php 
									//cek data hasil review
									$no_st  	=  $r->no_st;
									$nip  		=  $r->nip;
									$tujuan  	=  $r->tujuan;
									$sql 	= "select no_st, nip, tujuan, status FROM pka_audit_dalnis_fix WHERE no_st='$no_st' AND nip='$nip' AND tujuan='$tujuan' AND status='y'";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);	
								?>
								
								<?php if($jumlah == 0) { ?>
									<a class='btn-warning btn-sm'><i class='fa fa-times'></i></a>		
		
								<?php } else {echo " 
									<a class='btn-success btn-sm' href='".base_url()."pka_audit/review/$nip/$ID'><i class='fa fa-check'></i></a>		
									";} 
								?>	
								</div>
							</td>
							
							<td>
								<?php 
									//cek data simpulan anggota tim
									$no_st  	=  $r->no_st;
									$nip  	=  $r->nip;
									$sql 	= "select no_st, nip FROM simpulan WHERE no_st='$no_st' AND nip='$nip' ";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);
								?>
								
								<?php if($jumlah == 0) { ?>
									
									<?php } else {echo " 
												
										";} 
									?>	

								<?php 
								//input temuan ketua tim
									$no_st  	=  $r->no_st;
									$tujuan =  $r->tujuan;
									$sql 	= "select no_st,tujuan,status FROM pka_audit_dalnis_fix WHERE no_st='$no_st' AND tujuan='$tujuan' AND status='y' ";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);	
								?>
								
								<?php if($jumlah == 0) { ?>
								
									<?php } else {echo " 
										<a class='btn btn-info btn-sm' href='".base_url()."simpulan_ketua/data/$nip/$no_st/$tujuan'>Draft Temuan</a>				
										";} 
									?>	
							
							</td>
							<td>
								<?php 
								//rekomendasi
									$no_st  	=  $r->no_st;
									$tujuan =  $r->tujuan;
									$sql 	= "select no_st,tujuan FROM simpulan_ketua WHERE no_st='$no_st' AND tujuan='$tujuan' ";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);	
								?>
								
								<?php if($jumlah == 0) { ?>
								
									<?php } else {echo " 
										<a class='btn btn-warning btn-sm' href='".base_url()."simpulan_ketua/data_rekomen/$nip/$ID/$tujuan'>Rekomendasi</a>				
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
					
					
					
					<div class="panel panel-inverse" data-sortable-id="ui-general-12">
						<div class="panel-body">
							
								
								<div class="alert alert-info fade show m-b-10"> <center><strong>KENDALI MUTU AUDIT</strong></center>
								<div class="col-md-12">
									<div class="progress rounded-corner m-b-15">
										<div class="progress-bar bg-default progress-bar-striped" style="width: 25%">PKA AUDIT</div>
										<div class="progress-bar bg-default progress-bar-striped" style="width: 25%">REVIU PKA AUDIT</div>
										
										<div class="progress-bar bg-lime" style="width: 25%">Stacked</div>
									</div>
									</div>
								</div>
						
						</div>
						
						
						
						
						
						
						<div class="panel-body">
							<div class="row">
								
								<div class="col-md-12">
									<div class="progress rounded-corner m-b-15">
										
										<div class="progress-bar bg-white" style="width: 10%">KONSEP PKA</div>	
				
					
										<div class="progress-bar bg-warning progress-bar-striped" style="width: 25%">Stacked</div>
										<div class="progress-bar bg-grey" style="width: 25%">Stacked</div>
										<div class="progress-bar bg-lime" style="width: 25%">Stacked</div>
									</div>
									
									<div class="progress rounded-corner m-b-15">
										<?php 
											//cek data PKA Audit
											$id_st  	=  $r->id_st;
											$nip  		=  $r->nip;
				
											$sql2 	= "select id_st, nip FROM pka_audit WHERE id_st='$id_st' AND nip='$nip' ";
											$query2= mysql_query($sql2);
											$jumlah=mysql_num_rows($query2);	
										?>
								
										<?php if($jumlah == 0) { ?>
											<div class="progress-bar bg-danger progress-bar-striped" style="width: 10%">PKA Belum dibuat </div>	
				
										<?php } else {echo " 
											<div class='progress-bar bg-success progress-bar-striped' style='width: 25%'>PKA Sudah diinput </div>	
											";} 
										?>	
									
										<div class="progress-bar bg-warning progress-bar-striped" style="width: 25%">Stacked</div>
										<div class="progress-bar bg-grey" style="width: 25%">Stacked</div>
										<div class="progress-bar bg-lime" style="width: 25%">Stacked</div>
									</div>
								</div>
							</div>
						</div>
						
						
						
						
						
						
						
						
						
					</div>
					
					
					
					
					
		</div>
	</div>