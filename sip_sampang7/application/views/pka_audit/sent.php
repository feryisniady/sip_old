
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
			echo form_open_multipart($this->uri->segment(1).'/sent');
		?>
		<?php 
			$id_no_pka_audit  	 		=  $this->uri->segment(3);
			$id_st  	 		=  $this->uri->segment(4);
			$tujuan_satker  	 		=  $this->uri->segment(5);
			$tahun  	 =  $this->uri->segment(6);
			echo  $this->session->flashdata('pesan'); 
		?>			

		<?php {  ?>
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">
			PROSEDUR PROGRAM KERJA PELAKSANAAN PENGAWASAN NOMOR PKA : <?php echo $NO['no_pka_audit'];?>/PKA/<?php echo $tahun;?>
		</legend>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th width="1%">No.</th>
					<th>Prosedur</th>
					<th width="25%">Anggota Tim</th>
					<th width="6%">Rencana Waktu</th>
					<th width="12%"><div align="center">EDIT/HAPUS</div></th>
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
					<td><?php echo $r->prosedur;?>
						<input type='hidden' name='id_no_pka_audit[]' value="<?php echo $r->id_no_pka_audit;?>">
						<input type='hidden' name='id_pka_audit[]' value="<?php echo $r->id_pka_audit;?>">
						<input type='hidden' name='id_st' value="<?php echo $r->id_st;?>">
						<input type='hidden' name='tujuan_satker' value="<?php echo $r->tujuan_satker;?>">
						<input type='hidden' name='tahun' value="<?php echo $r->tahun;?>">
						<input type='hidden' name='nip[]' value="<?php echo $this->session->userdata('nip');?>">
						<input type='hidden' name='prosedur[]' value="<?php echo $r->prosedur;?>">
						<input type='hidden' name='no_pka[]' value="<?php echo $NO['no_pka_audit'];?>">
						
					</td>
					<td><?php echo pegawai($r->rencana_anggota);?>
						<input type='hidden' name='rencana_anggota[]' value=<?php echo $r->rencana_anggota;?>>
					</td>
					<td><?php echo $r->rencana_waktu;?> &nbsp; JP 
						<input type='hidden' name='rencana_waktu[]' value=<?php echo $r->rencana_waktu;?>>
					</td>
					<td>
						<div align="center">
							<a class="btn btn-warning btn-sm" href="<?php echo base_url().'pka_audit/edit/'.$r->id_pka_audit.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>">
							<i class="fa fa-edit"></i>
							</a>
							<a class="btn btn-danger btn-sm" href="<?php echo base_url().'pka_audit/delete/'.$r->id_pka_audit.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>">
							<i class="fa fa-trash"></i>
							</a>
						</div>
					</td>
				</tr>
				
				<?php $i++;}?>
			</tbody>	
			<tr>
				<td colspan="5">
					<div align="center" class="alert alert-yellow fade show m-b-10">
						<?php
							$id_no_pka_audit     		=  $this->uri->segment(3);
							$id_st     		=  $this->uri->segment(4);
							$no_pka     	=  $NO['no_pka_audit'];
							$sql = "SELECT id_st FROM pka_audit_dalnis WHERE id_st =$id_st AND id_no_pka_audit =$id_no_pka_audit"; 
							$query = $this->db->query($sql);
							if($query->num_rows == 0)
							{
							   echo " Anda Belum Mengirim PKA Kepada Pengendali Teknis
										<input type='submit' name='submit' value='Kirim' class='btn btn-success  btn-sm'> " ;
							}
							 else
								 {
									echo " Maaf, Data  PKA telah terkirim
										" ;
								 }
						?>
					
					</div>
				</td>
			</tr>
		</table>	
	</form>
			<?php
				}
			?>		
						
		</div>
	</div>