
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
		<?php if($this->session->userdata('level')==7) {  ?>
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
		<?php echo form_open($this->uri->segment(1).'/kode_temuan'); ?>
		<div class="form-group row">
			<div class="col-md-4">		
				<select name="start" class="form-control">
					<option selected="selected">Tahun</option>
						<?php for($i=date('Y'); $i>=date('Y')-10; $i-=1){ echo"<option value='$i'> $i </option>"; } ?>
				</select>  			
			</div>
			<div class="col-lg-3">
				<button type="submit" name="submit"  class="btn btn-default"><i class="fa fa-search"></i></button>
			</div>
		</div>
		</form>    
		<hr>
		<?php if(isset($_POST['submit'])) { ?>
	<div class="alert alert-warning">
		Tahun <?php echo "$start"  ?>&nbsp;		
		<a href="<?php echo base_url().''.$this->uri->segment(1).'/cetak_rekap_kode_temuan/'.$start;?>" class='btn btn-primary btn-sm' >
		<i class="glyphicon glyphicon-print"></i> &nbsp; Cetak</a>
	</div>
	
	<table id="" class="table table-bordered">
		<tr>
			<th width="44" rowspan="2" align="center" ><div align="center"><span class="style4">NO.</span></div></th>
			<th width="522" rowspan="2" align="center" ><span class="style4">SUB KELOMPOK TEMUAN</span></th>
			<th rowspan="2" align="center" ><div align="center"><span class="style4">KODE TEMUAN</span></div></th>
		</tr>
		<tr>
			<td align="center"><div align="center"><strong>TOTAL</strong></div></td>
			<td align="center"><div align="center"><strong>NILAI RP</strong></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" ><div align="left"><strong>Temuan Ketidakpatuhan Terhadap Peraturan</strong></div></td>
			<td><div align="center"><strong>1.00</strong></div></td>
			<td colspan="2" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td align="center" >
				<div align="left">Kerugian Negara / Daerah atau kerugian Negara / Daerah yang terjadi pada perusahaan milik Negara / Daerah</div>
			</td>
			<td><div align="center">1.01</div></td>
			<td><div align="center"><?php echo "$rec_101"?></div></td>
			<td><div align="center"><?php echo rupiah ($N101['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td align="center" >
				<div align="left">Potensi kerugian Negara / Daerah atau kerugian Negara / Daerah yang terjadi pada perusahaan milik Negara / Daerah</div>
			</td>
			<td><div align="center">1.02</div></td>
			<td><div align="center"><?php echo "$rec_102"?></div></td>
			<td><div align="center"><?php echo rupiah ($N102['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Kekurangan penerimaan Negara / daerah atau perusahaan milik Negara / Daerah</td>
			<td><div align="center">1.03</div></td>
			<td><div align="center"><?php echo "$rec_103"?></div>
			<td><div align="center"><?php echo rupiah ($N103['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">4</div></td>
			<td>Administrasi</td>
			<td><div align="center">1.04</div></td>
			<td><div align="center"><?php echo "$rec_104"?></div>
			<td><div align="center"><?php echo rupiah ($N104['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">5</div></td>
			<td>Indikasi Tindak Lanjut</td>
			<td><div align="center">1.05</div></td>
			<td><div align="center"><?php echo "$rec_105"?></div>
			<td><div align="center"><?php echo rupiah ($N105['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><div align="center"><strong>Sub Total Kejadian</strong></div></td>
			<td><div align="center"><?php echo "$rec_T10"?></div>
			<td><div align="center"><?php echo rupiah ($T1['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td><strong>Temuan Kelemahan Sistem Pengendalian Intern</strong></td>
			<td><div align="center"><strong>2.00</strong></div></td>
			<td colspan="2"></td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td>Kelemahan sistem pengendalian akuntansi dan pelaporan</td>
			<td><div align="center">2.01</div></td>
			<td><div align="center"><?php echo "$rec_201"?></div></td>
			<td><div align="center"><?php echo rupiah ($N201['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td>Kelemahan sistem pengendalian pelaksanaan anggaran pendapatan dan belanja</td>
			<td><div align="center">2.02</div></td>
			<td><div align="center"><?php echo "$rec_202"?></div></td>
			<td><div align="center"><?php echo rupiah ($N202['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Kelemahan struktur pengendalian intern</td>
			<td><div align="center">2.03</div></td>
			<td><div align="center"><?php echo "$rec_203"?></div></td>
			<td><div align="center"><?php echo rupiah ($N203['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><div align="center"><strong>Sub Total Kejadian</strong></div></td>
			<td><div align="center"><?php echo "$rec_T20"?></div></td>
			<td><div align="center"><?php echo rupiah ($T20['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td><strong>Temuan 3 E</strong></td>
			<td><div align="center"><strong>3.00</strong></div></td>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><div align="center">1</div></td>
			<td>Ketidakhematan / pemborosan / ketidakekonomisan</td>
			<td><div align="center">3.01</div></td>
			<td><div align="center"><?php echo "$rec_301"?></div></td>
			<td><div align="center"><?php echo rupiah ($N301['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">2</div></td>
			<td>Ketidakefisienan</td>
			<td><div align="center">3.02</div></td>
			<td><div align="center"><?php echo "$rec_302"?></div></td>
			<td><div align="center"><?php echo rupiah ($N302['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td align="center"><div align="center">3</div></td>
			<td>Ketidakefektifan</td>
			<td><div align="center">3.03</div></td>
			<td><div align="center"><?php echo "$rec_303"?></div></td>
			<td><div align="center"><?php echo rupiah ($N303['jml_nilai']);?></div></td>
		</tr>
		<tr>
			<td colspan="3" align="center"><strong>Sub Total Kejadian</strong></td>
			<td><div align="center"><?php echo "$rec_T30"?></div></td>
			<td><div align="center"><?php echo rupiah ($T30['jml_nilai']);?></div></td>
			<tr>
				<td colspan="3" align="center"><strong>Jumlah Kejadian</strong></td>
				<td><div align="center"><?php echo "$rec_total"?></div></td>
				<td><div align="center"><?php echo rupiah ($TF['jml_nilai']);?></div></td>
			</tr>
	</table>	
<?php } ?>
		
			
			
			
			<?php
			}
			?>
		</div>
	</div>