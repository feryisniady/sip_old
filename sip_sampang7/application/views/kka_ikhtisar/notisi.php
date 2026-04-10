
	<ol class="breadcrumb float-xl-right">
		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
		<li class="breadcrumb-item active"><?php echo anchor($this->uri->segment(1),$title);?></li>
	</ol>
		<h1 class="page-header"><small><?php echo anchor($this->uri->segment(1),$title);?></small></h1>
		
		<?php
			$id_no_pka_audit  =  $this->uri->segment(3);
			$id_st  =  $this->uri->segment(4);
			$tujuan_satker  =  $this->uri->segment(5);
			$tahun  =  $this->uri->segment(6);
		?>
	


<div class="panel panel-inverse">
	<div class="panel-heading">
		<h4 class="panel-title">NOTISI PEMERIKSAAN</h4>
		<div class="panel-heading-btn">
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
			<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
		</div>
	</div>
		
	<div class="panel-body">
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
		<br>
		<h4 align="right"><strong>KM 8</strong></h4>
		<br>
		<center><h4>NOTISI PEMERIKSAAN</h4></center>
		<hr>
		<table class="table m-b-0">			
			<tr>
				<td>Obyek Pemeriksaan</td>
				<td width="2%">:</td>
				<td><?php echo satker($ST['tujuan']);?></td>
			</tr>
			<tr>
				<td width="23%">Periode Audit</td>
				<td>:</td>
				<td><?php echo tgl_indo($ST['start']);?> s.d <?php echo tgl_indo($ST['end']);?></td>
		  </tr>
			<tr>
				<td>Nomor Surat Tugas</td>
				<td>:</td>
				<td><?php echo $ST['no_st'];?></td>
			</tr>		
		</table>

		<div class="invoice-company">
			<span class="pull-right hidden-print">
				<a href="<?php echo base_url().'kka_simpulan_fix/post_notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10">
					<i class="fa fa-plus t-plus-1 fa-fw fa-lg"></i> Tambah Temuan
				</a>
				
				<a href="<?php echo base_url().'rekomendasi_fix/cetak_notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun;?>" class="btn btn-sm btn-white m-b-10" target='blank'>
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
					<th width="4%"><div align="center">URAIAN</div></th>
				</tr>
			</thead>

			<tbody>
				<?php
					$i=1;
					foreach ($record_j as $r)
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
						
						<div class="btn-group">
							<a href="#" class="btn btn-info btn-sm width-90">Option</a>
							<a href="#" class="btn btn-info btn-sm dropdown-toggle width-30 no-caret" data-toggle="dropdown">
							<span class="caret"></span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<a href="<?php echo base_url().'kka_simpulan_fix/edit_notisi/'.$r->id_kka_simpulan_fix.'/'.$r->id_kka_simpulan.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="dropdown-item">Edit</a>
								<a href="<?php echo base_url().'kka_simpulan_fix/delete_notisi/'.$r->id_kka_simpulan_fix.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="dropdown-item">Delete</a>
								<a href="<?php echo base_url().'kka_simpulan_fix/tanggapan/'.$r->id_kka_simpulan_fix.'/'.$r->id_kka_simpulan.'/'.$r->anggota.'/'.$r->id_no_pka_audit.'/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="dropdown-item">Tanggapan</a>
							</div>
						</div>
						
						
							
					
					</td>
					<td width="12%"><div align="left"><?php echo $r->kriteria;?></div></td>
					<td width="4%"><div align="center"><?php echo $r->kode_temuan;?></div></td>
					<td width="6%"><div align="center"><?php echo rupiah($r->financial);?></div></td>
					
					<td width="20%">
						<div align="justify">
							<?php
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$id_kka_simpulan = $r->id_kka_simpulan;		
								
								 $sql = "select * from rekomendasi_fix WHERE id_kka_simpulan=$id_kka_simpulan";
								 $q = mysqli_query($koneksi,$sql);
								 if(mysqli_num_rows($q)!=0){	
								 while($rowset = mysqli_fetch_array($q))
								 {
									?>
									<ul class="p-l-25 m-b-15">
										<li><?php echo nl2br($rowset['rekomendasi']); ?></li>
									</ul>
									<?php echo "
									<div class='btn-group'>
										<a href='#' class='btn btn-info btn-sm width-90'>Option</a>
										<a href='#' class='btn btn-info btn-sm dropdown-toggle width-30 no-caret' data-toggle='dropdown'>
										<span class='caret'></span>
										</a>
										<div class='dropdown-menu dropdown-menu-right'>
											<a href='".base_url()."rekomendasi_fix/edit_notisi/$rowset[id_rekomendasi_fix]/$rowset[id_no_pka_audit]/$rowset[id_st]/$rowset[tujuan_satker]/$rowset[tahun]' class='dropdown-item'>Edit</a>
											<a href='".base_url()."rekomendasi_fix/delete_notisi/$rowset[id_rekomendasi_fix]/$rowset[id_no_pka_audit]/$rowset[id_st]/$rowset[tujuan_satker]/$rowset[tahun]' class='dropdown-item'>Delete</a>
											<a href='".base_url()."rekomendasi_fix/status/$rowset[id_rekomendasi_fix]/$rowset[id_no_pka_audit]/$rowset[id_st]/$rowset[tujuan_satker]/$rowset[tahun]' class='dropdown-item'>Setuju/Tidak</a>
											<a href='".base_url()."rekomendasi_fix/post_notisi/$r->id_kka_simpulan/$r->id_no_pka_audit/$r->id_st/$r->tujuan_satker/$r->tahun' class='dropdown-item'>Tambah Rekomendasi</a>
										</div>
										
									</div>
											"; 
									?>
										<span class="label label-warning"><?php echo status_pka($rowset['status']); ?></span>
									
									<hr>
									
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
					<td width="20%"><?php echo $r->tanggapan;?></td>
				</tr>
				<?php $i++;}?>
			</tbody>	
		</table>
			
			<div class="invoice-company">
				<span class="pull-right hidden-print">
					<a href="<?php echo base_url().'kma_ketua/data/'.$r->id_st.'/'.$r->tujuan_satker.'/'.$r->tahun;?>" class="btn btn-info active m-r-5 m-b-5"><i class="fa fa-redo t-plus-1 fa-fw fa-lg"></i> Kembali Ke KMA</a>
				</span>
			</div>
			
	</div>
</div>
