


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
			$id_no_pka_audit  	 		=  $this->uri->segment(3);
			$id_st  	 			=  $this->uri->segment(4);
			$tujuan_satker  		=  $this->uri->segment(5);
			$tahun  				=  $this->uri->segment(6);
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
		
		<table class="table table-bordered m-b-0">
		<div class="invoice-company">
			<span class="pull-right hidden-print">
				<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10" target='blank'>
					<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print
				</a>
			</span>
		</div>
		<thead>
			<tr>
				<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
				<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>
								Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>Kode Pos 69213</center></th>
				<th width="10%"><center>KM 3 B</center></th>
			</tr>
		</thead>
	</table>
	<hr>
	
	<div class="col-xl-12">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table m-b-0">
					
					<tr>
						<td>Nomor PKA</td>
						<td>:</td>
						<td><?php echo $NO['no_pka_audit'];?>/PKA/<?php echo $tahun ?></td>
					</tr>
					<tr>
						<td width="23%">Nama Obyek Penugasan</td>
						<td>:</td>
						<td><?php echo satker ($kp['tujuan_satker']);?></td>
					 </tr>
					<tr>
						<td>Alamat</td>
						<td>:</td>
						<td><?php echo $kp['alamat'];?></td>
					</tr>
					<tr>
						<td>Sasaran</td>
						<td>:</td>
						<td><?php echo $kp['sasaran'];?></td>
					</tr>
				</table>				
			</div>
					
		</div>
	</div>
				<br>
					<center><h3>PROGRAM KERJA PELAKSANAAN PENGAWASAN (DRAFT)</h3></center>
				<br>

	<div class="col-xl-12">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table m-b-0">
					<tr>
						<td width="23%">Tujuan</td>
						<td>:</td>
						<td><div class="left"><?php echo $kp['tujuan'];?></div></td>
					 </tr>
				</table>
					
				<hr>
				<table class="table table-bordered">
					<thead>
						<tr>
							<th width="1%">No.</th>
							<th>Prosedur</th>
							<th width="25%">Anggota Tim</th>
							<th width="6%">Rencana Waktu</th>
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
							<td><?php echo $r->prosedur;?>
								<input type="hidden" name="id_no_pka_audit[]" value="<?php echo $id_no_pka_audit ?>"/>
								<input type="hidden" name="id_pka_audit_dalnis[]" value="<?php echo $r->id_pka_audit_dalnis ;?>"/>
								<input type="hidden" name="id_pka_audit[]" value="<?php echo $r->id_pka_audit ;?>"/>
								<input type="hidden" name="id_st" value="<?php echo $id_st ?>"/>
								<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker ?>"/>
								<input type="hidden" name="tahun" value="<?php echo $tahun ?>"/>
								<input type="hidden" name="nip[]" value="<?php echo $r->nip ;?>"/>
								<input type="hidden" name="nip_dalnis[]" value="<?php echo $this->session->userdata('nip');?>"/>
								<input type="hidden" name="prosedur[]" value="<?php echo $r->prosedur ;?>"/>
								<input type="hidden" name="status[]" value="1"/>
								
								
							</td>
							<td><?php echo pegawai($r->rencana_anggota);?>
								<input type="hidden" name="anggota[]" value="<?php echo $r->rencana_anggota ;?>"/>
							</td>
							<td><?php echo $r->rencana_waktu;?> &nbsp; JP 
								<input type="hidden" name="rencana_waktu[]" value="<?php echo $r->rencana_waktu ;?>"/>
							</td>
						</tr>
	
						<?php $i++;}?>
					</tbody>	
					<tr>
						<td></td>
						<td colspan="3"> 
								<?php
									$id_no_pka_audit     		=  $this->uri->segment(3);
									$id_st     		=  $this->uri->segment(4);
									$tujuan_satker  =  $this->uri->segment(5);
									$tahun     		=  $this->uri->segment(6);
									$sql = "SELECT id_st,id_no_pka_audit  FROM pka_audit_dalnis_fix WHERE id_st =$id_st AND id_no_pka_audit=$id_no_pka_audit"; 
									$query = $this->db->query($sql);
									if($query->num_rows == 0)
									{
									   echo "
									   
									   <div class='alert alert-yellow fade show m-b-10'>
											<input type='submit' name='submit' value='simpan' class='btn btn-success  btn-sm'>
										</div>
									   
									   " ;
									}
									 else
										 {
											echo "
											" ;
										 }
								?>
						</td>
					</tr>
				</table>	
		
	</form>
			<?php
				}
			?>		
						
		</div>
	</div>