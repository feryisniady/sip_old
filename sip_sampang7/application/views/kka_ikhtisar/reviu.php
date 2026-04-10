



	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>
	</ol>
		<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>

	
<div class="panel panel-inverse">
	<div class="panel-heading">
		<h4 class="panel-title">KERTAS KERJA AUDIT IKHTISAR</h4>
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
		
	<div class="panel-body">
		<center><h4>KERTAS KERJA AUDIT IKHTISAR</h4></center>	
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
					<th width="6%">Rencana Waktu</th>
					<th><div align="center">Hasil Observasi</div></th>
					<th width="5%"><div align="center">Edit</div></th>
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
					<td><?php echo $r->rencana_waktu;?> &nbsp; JP 
						<input type="hidden" name="rencana_waktu[]" value="<?php echo $r->rencana_waktu;?>"/>
					</td>
					<td><?php echo $r->observasi;?></td>
					<td class="center">
						<div align="center">
							<a href="<?php echo base_url().''.$this->uri->segment(1).'/edit/'.$r->id_kka_ikhtisar.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun ;?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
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

<div class="panel panel-inverse">
	<div class="panel-heading">
		<h4 class="panel-title">KERTAS KERJA AUDIT SIMPULAN AUDIT</h4>
		<div class="panel-heading-btn">
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
		</div>
	</div>
		
	<div class="panel-body">
	<center><h4>KERTAS KERJA AUDIT SIMPULAN AUDIT</h4></center>	
		<div class="invoice-company">
			<span class="pull-right hidden-print">
				<a href="<?php echo base_url().'kka_simpulan/cetak/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10" target='blank'>
					<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print
				</a>
			</span>
		</div>
		
		<table class="table table-bordered">
			<thead>
				<tr>
					<th width="1%"><div align="center">No.</div></th>
					<th width="16%"><div align="center">HASIL OBSERVASI</div></th>
					<th width="20%"><div align="center">SIMPULAN AUDIT/TEMUAN</div></th>
					<th width="20%"><div align="center">KRITERIA</div></th>
					<th width="17%"><div align="center">SEBAB</div></th>
					<th width="17%"><div align="center">AKIBAT</div></th>
					<th width="8%"><div align="center">NILAI</div></th>
					<th width="5%"><div align="center">KODE TEMUAN</div></th>
				
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record_S as $r)
					 {
				?>
				<tr>
					<td><?php echo $i;?></td>
					<td><?php echo $r->observasi;?></td>
					<td><?php echo $r->kondisi;?></td>
					<td><?php echo $r->kriteria;?></td>
					<td><?php echo $r->sebab;?></td>
					<td><?php echo $r->akibat;?></td>
					<td><?php echo rupiah($r->financial);?> </td>
					<td><div align="center"><?php echo $r->kode_temuan;?></div></td>
						
							
				</tr>
				<?php $i++;}?>
			</tbody>	
		</table>

	</div>
</div>

<div class="panel panel-inverse">
	<div class="panel-heading">
		<h4 class="panel-title">KERTAS KERJA AUDIT SIMPULAN AUDIT REKOMENDASI</h4>
		<div class="panel-heading-btn">
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
		</div>
	</div>
		
	<div class="panel-body">
	<center><h4>KERTAS KERJA AUDIT SIMPULAN AUDIT REKOMENDASI</h4></center>	
		
			<div class="invoice-company">
				<span class="pull-right hidden-print">
					<a href="<?php echo base_url().'rekomendasi/cetak/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10" target='blank'>
						<i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print
					</a>
				</span>
			</div>
			
		<table class="table table-bordered">
			<thead>
				<tr>
					<th width="1%"><div align="center">No.</div></th>
					<th width="20%"><div align="center">SIMPULAN AUDIT/TEMUAN/SEBAB/AKIBAT</div></th>
					<th width="12%"><div align="center">KRITERIA</div></th>
					<th width="6%"><div align="center">KODE TEMUAN</div></th>
					<th width="6%"><div align="center">NILAI FINANCIAL</div></th>
					<th width="5%"><div align="center">REKOMENDASI</div></th>
					<th width="5%"><div align="center">KODE REKOMENDASI</div></th>
					<th width="5%"><div align="center">REKOMENDASI FINANCIAL</div></th>
					<th width="6%"><div align="center">EDIT/HAPUS REKOMENDASI</div></th>
					<th width="4%"><div align="center">INPUT REKOMENDASI</div></th>
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record_S as $r)
					 {
				?>
				<tr>
					<td><?php echo $i;?></td>
					<td width="20%"><?php echo $r->kondisi;?><br>
						<strong>Sebab :</strong><br>
						<?php echo $r->sebab;?><br>
						<strong>Akibat :</strong><br>
						<?php echo $r->akibat;?>
						<hr>
							<a href="<?php echo base_url().'kka_simpulan/edit/'.$r->id_kka_simpulan.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
							
							<a href="<?php echo base_url().'kka_simpulan/delete/'.$r->id_kka_simpulan.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
					
					</td>
					<td width="10%"><div align="left"><?php echo $r->kriteria;?></div></td>
					<td width="4%"><div align="center"><?php echo $r->kode_temuan;?></div></td>
					<td width="6%"><div align="center"><?php echo rupiah($r->financial);?></div></td>
					
					<td width="20%">
						<div align="justify">
							
							
							<?php
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$id_kka_simpulan = $r->id_kka_simpulan;
											
								 $sql = "select * from rekomendasi WHERE id_kka_simpulan=$id_kka_simpulan";
								 $q = mysqli_query($koneksi,$sql);
								 if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								 {
									?>
									<ul class="p-l-25 m-b-15">
									 <li><?php echo nl2br($rowset['rekomendasi']); ?></li>
									 </ul>
								 
									<?php
									
									}
									}
								  ?> 
						</div>
					</td>
					<td>
						<div align="center">
							<?php
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<?php echo $rowset['kode_rekomendasi']; ?><br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>	 
								  </div>
					</td>
					<td>
						<div align="center">
							<?php
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<?php echo rupiah($rowset['rekomendasi_financial']); ?><br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>	 
								  </div>
					</td>
					<td class="center">
						<div align="center">
							
							<?php
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$q = mysqli_query($koneksi,$sql);
								if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								{
							?>
							<?php echo "
							<a class='btn btn-warning btn-sm' href='".base_url()."rekomendasi/edit/$rowset[id_rekomendasi]/$rowset[anggota]/$rowset[id_no_pka_audit]/$rowset[id_st]/$rowset[tujuan_satker]/$rowset[tahun]'><i class='fa fa-edit'></i></a>		
									
									<a class='btn btn-danger btn-sm' href='".base_url()."rekomendasi/delete/$rowset[id_rekomendasi]/$rowset[anggota]/$rowset[id_no_pka_audit]/$rowset[id_st]/$rowset[tujuan_satker]/$rowset[tahun]'><i class='fa fa-trash'></i></i></a>		
							
							
							"
							
							
							
							; ?>
							<br>
										  
										    <br>
										  
										        <?php
											}
											}
											
										  ?>
							
							
						</div>
					</td>
					<td class="center">
						<div align="center">
							<a href="<?php echo base_url().'rekomendasi/post/'.$r->id_kka_simpulan.'/'.$r->id_kka_ikhtisar.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun ;?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i></a>
						</div>
					</td>
				</tr>
				<?php $i++;}?>
			</tbody>	
		</table>
			
				<?php
					//cek kirim data
					$anggota  =  $this->uri->segment(3);
					$id_st    			=  $this->uri->segment(4);
					$id_no_pka_audit    =  $r->id_no_pka_audit;
					$sql 	= "SELECT id_st FROM rekomendasi  WHERE anggota = '$anggota' AND id_st = '$id_st'"; 
					$query 	= $this->db->query($sql);
					if($query->num_rows == 0)
					{
					   echo " " ;
					}
					 else
						 {
							echo " 
							<div class='alert alert-info fade show m-b-12'>
								<center>
								<a class='btn btn-yellow btn-sm' href='".base_url()."no_pka_audit/anggota/$r->id_st/$r->tujuan_satker/$r->tahun'>Proses Pengiriman Data Kepada Ketua Tim</a>			
								</center>
							</div>
							
							
							
							" ;
						 }
				?>
	</div>
</div>
