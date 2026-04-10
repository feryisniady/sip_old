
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
			echo "<input type='hidden' name='id_km4' value=$r[id_km4]>";
			echo "<input type='hidden' name='id_st' value='$r[id_st]'>";
			echo "<input type='hidden' name='tahun' value='$r[tahun]'>";
	
		?>
	
		<hr>
		<table class="table table-bordered">
          <tr>
            <td colspan="15">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 4</strong></div></td>
          </tr>
          <tr>
            <td colspan="16"><div align="center"><strong>LEMBAR PERENCANAAN PENGAWASAN</strong></div></td>
          </tr>
          <tr>
            <td width="20">1.</td>
            <td width="30">&nbsp;</td>
            <td width="393">Dasar Penugasan</td>
            <td width="10">:</td>
            <td width="476" colspan="12">
				<input type="text" name="dasar_penugasan" class="form-control" value="<?php echo $r['dasar_penugasan']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>2.</td>
            <td>&nbsp;</td>
            <td>Jenis Penugasan</td>
            <td>:</td>
			 <td width="476" colspan="12">
				<input type="text" name="jenis_penugasan" class="form-control" value="<?php echo $r['jenis_penugasan']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>3.</td>
            <td>&nbsp;</td>
            <td>Tujuan Pengawasan</td>
            <td>:</td>
			<td width="476" colspan="12">
				<input type="text" name="tujuan_pengawasan" class="form-control" value="<?php echo $r['tujuan_pengawasan']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>4.</td>
            <td>&nbsp;</td>
            <td>Sasaran/Ruang Lingkup</td>
            <td>:</td>
			<td width="476" colspan="12">
				<textarea name='sasaran' class="form-control" rows="3" readonly ><?php echo $r['sasaran']; ?></textarea>
			</td>
          </tr>
          <tr>
            <td>5.</td>
            <td>&nbsp;</td>
            <td>Periode Pengawasan</td>
            <td>:</td>
			<td width="476" colspan="12">
				<div class="col-lg-8">
					<div class="row row-space-10">
						<div class="col-xs-5 mb-1 mb-sm-0">
							<input type="text" class="form-control" value="<?php echo tgl_indo($r['start']);?>" readonly />
							<input type="hidden" name="start" class="form-control" value="<?php echo $r['start']; ?>"/>
						</div>
						<div class="col-xs-1 mb-1 mb-sm-0">s.d</div>
						<div class="col-xs-5">
							<input type="text" class="form-control" value="<?php echo tgl_indo($r['end']);?>" readonly />
							<input type="hidden" name="end" class="form-control" value="<?php echo $r['end']; ?>"/>
						</div>
					</div>
				</div>
			</td>
          </tr>
          <tr>
            <td>6.</td>
            <td>&nbsp;</td>
            <td>Objek Pengawasan </td>
            <td>:</td>
            <td colspan="12">
				<input type="text" class="form-control" value="<?php echo satker($r['tujuan_satker']);?>" readonly />
				<input type="hidden" name="tujuan_satker" class="form-control" value="<?php echo $r['tujuan_satker']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>7.</td>
            <td>&nbsp;</td>
            <td>Alamat</td>
            <td>:</td>
			<td width="476" colspan="12">
				<textarea name='alamat' class="form-control" rows="3" readonly ><?php echo $r['alamat']; ?></textarea>
			</td>
          </tr>
          <tr>
            <td>8.</td>
            <td>&nbsp;</td>
            <td>Nomor Kartu Penugasan </td>
            <td>:</td>
			<td width="476" colspan="12">
				<input type="text" name="no_kp" class="form-control" value="<?php echo $r['no_kp']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>9.</td>
            <td>&nbsp;</td>
            <td>Auditor</td>
            <td>&nbsp;</td>
            <td colspan="12">&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>-</td>
            <td>Pengendali Teknis </td>
            <td>&nbsp;</td>
			<td colspan="12">
				<input type="text" class="form-control" value="<?php echo pegawai ($r['dalnis']);?>" readonly />
				<input type="hidden" name="dalnis" class="form-control" value="<?php echo $r['dalnis']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>-</td>
            <td>Ketua Tim </td>
            <td>&nbsp;</td>
			<td colspan="12">
				<input type="text" class="form-control" value="<?php echo pegawai ($r['ketua_tim']);?>" readonly />
				<input type="hidden" name="ketua_tim" class="form-control" value="<?php echo $r['ketua_tim']; ?>" readonly />
			</td>
          </tr>
          <tr>
            <td>10.</td>
            <td>&nbsp;</td>
            <td>Status Ketua Tim Pada Penugasan Sebelumnya</td>
            <td>&nbsp;</td>
            <td colspan="12">
				<select class="form-control" name="status_ketua_tim" >																	
					<option value="<?php echo $r['status_ketua_tim']?>"><?php echo $r['status_ketua_tim']?></option>
					<?php foreach ($status_kt as $d) { ?>
	
					<option value="<?php echo $d['status']?>"> <?php echo $d['status']?>&nbsp;(<?php echo $d['keterangan']?>)</option>
					<?php } ?>	
				</select>
			
			
			</td>
          </tr>
          <tr>
            <td>11.</td>
            <td>&nbsp;</td>
            <td>Disetujui Irban Wilayah</td>
            <td>&nbsp;</td>
            <td colspan="12">
				<select class="form-control" name="irban_wil" >																	
					<option value="<?php echo $r['irban_wil']?>"><?php echo pegawai($r['irban_wil'])?></option>
					<?php foreach ($irban as $d) { ?>
	
					<option value="<?php echo $d['nip']?>"> <?php echo $d['nama']?>&nbsp;(<?php echo jabatan_pegawai($d['jabatan_pegawai'])?>)</option>
					<?php } ?>	
				</select>
	
			</td>
          </tr>
        </table>
		
		
		<table class="table table-bordered">  
          <tr>
            <td colspan="12"><center><h4>CHECK LIST</h4></center></td>
          </tr>
          <tr>
            <td colspan="12"><center><h4>Penyelesaian Penugasan Perencanaan Pengawasan</h4></center></td>
          </tr>
          <tr>
            <td><div align="center">No.</div></td>
            <td>Jenis Pekerjaan Yang Harus Dilakukan</td>
            <td><div align="center">Sudah/Belum</div></td>
          </tr>
          <tr>
            <td><div align="center">1.</div></td>
            <td>Sudahkah  dibuat  kartu  penugasan</td>
            <td>
				<select class="form-control" name="kp" >																	
					<option value="<?php echo $r['kp']?>"><?php echo $r['kp'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			
			</td>
          </tr>
          <tr>
            <td><div align="center">2.</div></td>
            <td>Sudahkah  ditetapkan  Jenis,  tujuan   dan sasaran   penugasan serta penaksiran Resiko Segmen Kegiatan</td>
            <td>
				<select class="form-control" name="jenis_tujuan_sasaran" >																	
					<option value="<?php echo $r['jenis_tujuan_sasaran']?>"><?php echo $r['jenis_tujuan_sasaran'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			
			</td>
          </tr>
          <tr>
            <td><div align="center">3.</div></td>
            <td>Apakah   data-data  obyek   pengawasan  berikut  sudah  diperoleh:</td>
            <td></td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>1)  Misi,  tujuan   dan  rencana   obyek   pengawasan</td>
            <td>
				<select class="form-control" name="misi_tujuan" >																	
					<option value="<?php echo $r['misi_tujuan']?>"><?php echo $r['misi_tujuan'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>2)   Informasi   organisasi</td>
            <td>
				<select class="form-control" name="informasi" >																	
					<option value="<?php echo $r['informasi']?>"><?php echo $r['informasi'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
				
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>3)  LHP  terakhir</td>
            <td>
				<select class="form-control" name="lhp_terakhir" >																	
					<option value="<?php echo $r['lhp_terakhir']?>"><?php echo $r['lhp_terakhir'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>4)   LHP  Auditor   Ekstern</td>
            <td>
				<select class="form-control" name="lhp_ekstern" >																	
					<option value="<?php echo $r['lhp_ekstern']?>"><?php echo $r['lhp_ekstern'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>5)   Ketentuan  perundangan  terkait   obyek   pengawasan</td>
            <td>
				<select class="form-control" name="perundangan" >																	
					<option value="<?php echo $r['perundangan']?>"><?php echo $r['perundangan'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			
			</td>
          </tr>
          <tr>
            <td><div align="center">4.</div></td>
            <td>Apakah   sudah  dibuat  kertas   kerja  perencanaan  penugasan pengawasan</td>
            <td>
				<select class="form-control" name="perencanaan_penugasan" >																	
					<option value="<?php echo $r['perencanaan_penugasan']?>"><?php echo $r['perencanaan_penugasan'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
				
			</td>
          </tr>
          <tr>
            <td><div align="center">5.</div></td>
            <td>Jika  sudah  dibuat  perencanaan,  apakah  pada  perencanaan terdapat   :</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>1)  Identifikasi  risiko  organisasi  obyek   pengawasan  sebagai     TAO dan  fokus  audit  (khusus   penugasan  audit)</td>
            <td>
				
				<select class="form-control" name="tao_fao" >																	
					<option value="<?php echo $r['tao_fao']?>"><?php echo $r['tao_fao'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>2)   Program   Kerja  Pengawasan</td>
            <td>
				<select class="form-control" name="program_pengawasan" >																	
					<option value="<?php echo $r['program_pengawasan']?>"><?php echo $r['program_pengawasan'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			
			</td>
          </tr>
          <tr>
            <td><div align="center"></div></td>
            <td>3)  Anggaran  waktu   Penugasan</td>
            <td>
				<select class="form-control" name="anggaran_waktu" >																	
					<option value="<?php echo $r['anggaran_waktu']?>"><?php echo $r['anggaran_waktu'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
		
			</td>
          </tr>
          <tr>
            <td><div align="center">6.</div></td>
            <td>Apakah kertas kerja perencanaan pengawasan telah selesai dikerjakan</td>
            <td>
				<select class="form-control" name="perencanaan_pengawasan_selesai" >														
					<option value="<?php echo $r['perencanaan_pengawasan_selesai']?>"><?php echo $r['perencanaan_pengawasan_selesai'] ?></option>
					<?php foreach ($cek as $d) { ?>
	
					<option value="<?php echo $d['keterangan']?>">  <?php echo $d['keterangan']?></option>
					<?php } ?>	
				</select>
			</td>
          </tr>
        </table>
	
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