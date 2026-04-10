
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
			if($this->session->userdata('level')==11)
			{  
		?>
		<?php
			echo form_open($this->uri->segment(1).'/edit');
			$tahun  	 	=  $this->uri->segment(6);
			echo "<input type='hidden' name='id' value='$r[id_kartu_penugasan]'>
				  <input type='hidden' name='id_st' value='$r[id_st]'>
				  <input type='hidden' name='tujuan_satker' value='$r[tujuan_satker]'>
				  <input type='hidden' name='tahun' value='$r[tahun]'>
			
			";
		?>
	
		<hr>

		<table class="table table-bordered m-b-0">
		<legend class="no-border f-w-700 p-b-0 m-t-0 m-b-20 f-s-16 text-inverse">KARTU PENUGASAN</legend>
			
			<tr>
				<td colspan="2">Nomor Kartu Penugasan</td>
				<td>
					<div class="row form-group m-b-10">
						<div class="col-md-4">
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text">KP-094/</span></div>
								<input type="number" name="no_kp" class="form-control" value="<?php echo $r['no_kp']; ?>" />
								<div class="input-group-prepend"><span class="input-group-text">/434.100/<?php echo $tahun ?></span></div>
							</div>
						</div>
					</div>				
				</td>
			</tr>
			<tr>
				<td width="1">1</td>
				<td width="250">Nama Penugasan</td>
				<td><input type="text" name="kegiatan" class="form-control" value="<?php echo $r['kegiatan']; ?>" readonly /></td>
			</tr>
			<tr>
				<td width="1">2</td>
				<td width="250">a. Nama Auditi</td>
				<td><input type="text" class="form-control" value="<?php echo satker($r['tujuan_satker']) ?>" readonly />
					<input type="hidden" name="tujuan_satker" class="form-control" value="<?php echo $r['tujuan_satker'] ;?>" readonly />
					
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Alamat Auditi</td>
				<td><textarea name='alamat' class="form-control" rows="3"><?php echo $r['alamat']; ?></textarea></td>
			</tr>
			<tr>
				<td width="1">3</td>
				<td width="250">Nomor PKPT</td>
				<td>	
					<select class="form-control" name="no_pkpt" >																	
							<option value="<?php echo $r['no_pkpt']?>"><?php echo $r['no_pkpt']?></option>
							<?php foreach ($pkpt as $ass)
								{
							?>
							<option value="<?php echo $ass['no_pkpt']?>"> <?php echo $ass['no_pkpt']?></option>
							<?php } ?>
									
						</select>
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Program Audit</td>
				<td><textarea name='program' class="form-control" rows="3"><?php echo $r['program']; ?></textarea></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Sasaran Audit</td>
				<td><textarea name='sasaran' class="form-control" rows="3"><?php echo $r['sasaran']; ?></textarea></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">c. Tujuan Audit</td>
				<td><textarea class="textarea form-control" id="wysihtml5" name='tujuan' rows="3"><?php echo $r['tujuan']; ?></textarea></td>
			</tr>
			<tr>
				<td width="1">5</td>
				<td width="250">Laporan dikirim kepada :</td>
				<td>
					<input type="text" class="form-control" value="<?php echo pegawai($r['irban']); ?>" readonly />
					<input type="hidden" name="irban" value="<?php echo $r['irban']; ?>"/>				
				</td>
			</tr>
			<tr>
				<td width="1">6</td>
				<td width="250">a. Pengawas Audit/Pengendali Teknis</td>
				<td>
					<input type="text" class="form-control" value="<?php echo pegawai($r['dalnis']); ?>" readonly />
					<input type="hidden" name="dalnis" value="<?php echo $r['dalnis']; ?>" />				
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Ketua Tim</td>
				<td>
					<input type="text" class="form-control" value="<?php echo pegawai($r['nip']); ?>" readonly />
					<input type="hidden" name="nip" value="<?php echo $r['nip']; ?>"/>				
				</td>
			</tr>
			<tr>
				<td width="1">7</td>
				<td width="250">Audit Dilakukan Dengan Surat Tugas :</td>
				<td></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Nomor Surat Tugas</td>
				<td><input type="text" name="no_st" class="form-control" value="<?php echo $r['no_st']; ?>" readonly /></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Tanggal Surat Tugas</td>
				<td>
					<input type="text" class="form-control" value="<?php echo tgl_indo($r['tgl_st']); ?>" readonly />
					<input type="hidden" name="tgl_st" value="<?php echo $r['tgl_st']; ?>"/>				
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">c. Dimulai pada tanggal</td>
				<td>
					<input type="text" class="form-control" value="<?php echo tgl_indo($r['start']); ?>" readonly />
					<input type="hidden" name="start" value="<?php echo $r['start']; ?>"/>				
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">d. Direncanakan selesai pada tanggal</td>
				<td>
					<input type="text" class="form-control" value="<?php echo tgl_indo($r['end']); ?>" readonly />
					<input type="hidden" name="end" value="<?php echo $r['end']; ?>"/>		
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">e. Selesai pada tanggal</td>
				<td><p class="text-danger">*diisi setelah pelaksanaan tugas selesai</p></td>
			</tr>
			<tr>
				<td width="1">8.</td>
				<td width="250">Kunjungan Pengendali Teknis ke lapangan dan reviu Pengendali Teknis:</td>
				<td></td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">a. Rencana</td>
				<td>
					<input type="date" name="rencana_kunjungan" class="form-control" value="<?php echo $r['rencana_kunjungan']; ?>" min="<?php echo $r['start']; ?>" max="<?php echo $r['end']; ?>"/>
				</td>
			</tr>
			<tr>
				<td width="1"></td>
				<td width="250">b. Realisasi</td>
				<td><p class="text-danger">*diisi setelah pelaksanaan tugas selesai</p></td>
			</tr>
			
			<tr>
				<td width="1">9.</td>
				<td width="250">Anggaran Waktu hari produktif Tim Audit:</td>
				<td><p class="text-danger">*(di isi di KM 2 )</p></td>
			</tr>
			
			<tr>
				<td width="1">10.</td>
				<td width="250">Rencana mulai audit (RMA) bulan</td>
				<td>
					
					<select class="form-control" name="rencana_rma_bulan" >																	
						<option value="<?php echo $r['rencana_rma_bulan']?>"><?php echo mst_bulan($r['rencana_rma_bulan']);?></option>
						<?php foreach ($bulan as $bln)
							{
						?>
						<option value="<?php echo $bln['rencana_rma_bulan']?>"><?php echo mst_bulan($r['rencana_rma_bulan']);?></option>
						<?php } ?>	
					</select>
				</td>
			</tr>
			<tr>
				<td width="1">11.</td>
				<td width="250">Realisasi mulai audit bulan :</td>
				<td><p class="text-danger">*diisi setelah pelaksanaan tugas selesai</p></td>
			</tr>
			<tr>
				<td width="1">12.</td>
				<td width="250">Rencana Penerbitan Laporan (RPL) bulan :</td>
				<td>
					<select class="form-control" name="rencana_rpl_bulan" >																	
						<option value="<?php echo $r['rencana_rpl_bulan']?>"><?php echo mst_bulan($r['rencana_rpl_bulan']);?></option>
						<?php foreach ($bulan as $bln)
							{
						?>
						<option value="<?php echo $bln['rencana_rpl_bulan']?>"><?php echo mst_bulan($r['rencana_rpl_bulan']);?></option>
						<?php } ?>	
					</select>
				</td>
			</tr>
			<tr>
				<td width="1">13.</td>
				<td width="250">Realisasi penerbitan laporan bulan :</td>
				<td><p class="text-danger">*diisi setelah pelaksanaan tugas selesai</p></td>
			</tr>
			<tr>
				<td width="1">14.</td>
				<td width="250">Konsep laporan direncanakan selesai selambat-lambatnya pada tanggal</td>
				<td><input type="date" name="rencana_konsep_rpl" class="form-control" value="<?php echo $r['rencana_konsep_rpl']?>"/>	</td>
			</tr>
			<tr>
				<td width="1">15.</td>
				<td width="250">Realisasi konsep laporan diselesaikan  pada tanggal :</td>
				<td><p class="text-danger">*diisi setelah pelaksanaan tugas selesai</p></td>
			</tr>
			
			<tr>
				<td></td><td colspan="2"> 
					<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
				</td>
			</tr>
		</table>		
			
			</form>
		<?php
			}
		?>
	</div>
	</div>