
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
				echo form_open($this->uri->segment(1).'/post');	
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
				$id_st  =  $this->uri->segment(3);
				$tujuan_satker  =  $this->uri->segment(4);
				$tahun  =  $this->uri->segment(5);
		?>
		
	
	<div class="col-xl-12">
		<?php
			$id_no_pka_audit    =  $this->uri->segment(3);
			$id_st     			=  $this->uri->segment(4);
			$tujuan_satker  	=  $this->uri->segment(5);
			$tahun     			=  $this->uri->segment(6);
			$nip     			=  $this->session->userdata('nip');
			
			$sql = "SELECT id_st,anggota FROM kka_ikhtisar WHERE id_st =$id_st AND anggota=$nip"; 
			$query = $this->db->query($sql);
		?>	
			
			<?php if($query->num_rows == 0){ ?>
			
			
			
			<?php
				$id_no_pka_audit  =  $this->uri->segment(3);
				$id_st  =  $this->uri->segment(4);
				$tujuan_satker  =  $this->uri->segment(5);
				$tahun  =  $this->uri->segment(6);
			?>
			<input type="hidden" name="id_st" value="<?php echo $id_st; ?>"/>
			<input type="hidden" name="tujuan_satker" value="<?php echo $tujuan_satker; ?>"/>
			<input type="hidden" name="tahun" value="<?php echo $tahun; ?>"/>
			
   
	<table class="table table-bordered m-b-0">
		<thead>
			<tr>
				<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
				<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>
				Kode Pos 69213</center>						  
				</th>
			</tr>
		</thead>
	</table>
	<table class="table table-bordered">	
		  <tr>
			<td colspan="15">&nbsp;</td>
			<td width="55"><div align="center"><strong>KM 7</strong></div></td>
		  </tr>
		  <tr>
			<td colspan="16"><div align="center"><h4>KERTAS KERJA AUDIT IKHTISAR</h4></div></td>
		  </tr>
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
					<tr>
						<td>Tujuan</td>
						<td>:</td>
						<td><?php echo $kp['tujuan'];?></td>
					 </tr>
				</table>				
			</div>
					
		</div>
	</div>
				
		
				
	<div class="col-xl-12">
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th width="1%">No.</th>
							<th width="25%">Prosedur</th>
							<th width="15%">Anggota Tim</th>
							<th width="6%">Rencana Waktu</th>
							<th><div align="center">Hasil Observasi</div></th>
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
								<input type="hidden" name="id_no_pka_audit" value="<?php echo $r->id_no_pka_audit;?>"/>
								<input type="hidden" name="id_pka_audit_dalnis_fix[]" value="<?php echo $r->id_pka_audit_dalnis_fix;?>"/>
							</td>
							<td><?php echo pegawai($r->anggota);?>
								<input type="hidden" name="anggota[]" value="<?php echo $r->anggota;?>"/>
							</td>
							<td><?php echo $r->rencana_waktu;?> &nbsp; JP 
								<input type="hidden" name="rencana_waktu[]" value="<?php echo $r->rencana_waktu;?>"/>
							</td>
							<td>
								<textarea class="form-control" name='observasi[]' rows="3"></textarea>
							</td>
						</tr>
						<?php $i++;}?>
						<tr>
							<td></td><td colspan="4"> 
								<input type="submit" name="submit" value="simpan" class="btn btn-success  btn-sm">
							</td>
						</tr>
					</tbody>	
					
				</table>	
			</div>
		</div>
	</div>
			
			<?php } else {echo " 
				<div class='alert alert-warning'> 
					Anda telah membuat Kertas Kerja Ikhtisar Lanjutkan dengan membuat Kertas Kerja Simpulan
					&nbsp;
						<a class='btn btn-primary btn-sm' href='".base_url()."kka_ikhtisar/reviu/$p[anggota]/$id_no_pka_audit/$id_st/$tujuan_satker/$tahun'> Kertas Kerja Simpulan</a>	
					
				</div>
			";} ?>	
			
			
	
	</div>
		
</div>
<?php }?>	
									
</div>