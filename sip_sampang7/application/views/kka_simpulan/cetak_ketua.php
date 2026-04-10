<!DOCTYPE html>
<html>
<head>
<style type="text/css" >
		body
		{
			font-family: sans-serif;
			font-size: 14px;
		}
		th{
			padding: 5px;
			font-weight: bold;
			font-size: 14px;
		}
		td{
			font-size: 12px;
		}
		h2{
			text-align: center;
			margin-bottom: 13px;
		}
		table td, table td * {
		vertical-align: top;
		}
		
	
	</style>
	<style type="text/css" media="print">
		.page-break  { display:block; page-break-before:always; }
		@page{ 
		margin:0px auto;
		}
	</style>
</head>
<body onLoad="window.print()">

<table class="table table-bordered m-b-0">
    <thead>
			<tr>
				<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="95" height="95"/></th>
				<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>
				Kode Pos 69213</center>						  
				</th>
			</tr>
		</thead>
</table>
<hr>

<table border="0">
	<tr>
            <td colspan="7">&nbsp;</td>
            <td width="55"><div align="center"><strong>KM 7 </strong></div></td>
          </tr>
      <?php foreach ($record_kp as $kp) { ?>
	  <tr>
        <td width="178">Nama Auditan </td>
        <td width="12">:</td>
        <td width="173"><?php echo satker($kp->tujuan_satker);?></td>
        <td width="23">&nbsp;</td>
        <td width="162">KKP N0</td>
        <td width="11">:</td>
        <td width="102">&nbsp;</td>
      </tr>
      <tr>
        <td>Bidang</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Reff.Prog.N0</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nama Kegiatan</td>
        <td>:</td>
        <td><?php echo $kp->kegiatan;?></td>
        <td>&nbsp;</td>
        <td>Disusun Oleh</td>
        <td>:</td>
        <td><?php echo $this->session->userdata('nama');?></td>
      </tr>
      <tr>
        <td>Nilai Kegiatan</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Realisasi</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Direviu Ketua Tim</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->nip);?></td>
      </tr>
      <tr>
        <td>Sisa</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nama Penanggung Jawab</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->dalnis);?></td>
        <td>&nbsp;</td>
        <td>Direviu Daltu</td>
        <td>:</td>
		 <?php foreach ($record_kp as $kp) { ?>
        <td><?php echo pegawai($ttd_daltu['nip']);?></td>
		<?php }?>
      </tr>
      <tr>
        <td>Nip</td>
        <td>:</td>
        <td><?php echo $kp->dalnis;?></td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Direviu Penanggung Jawab</td>
        <td>:</td>
        <td><?php echo pegawai ($kp->dalnis);?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>Tanggal/Paraf</td>
        <td>:</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Tahun Anggaran</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>Nilai Yang Diperiksa</td>
        <td>:</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
</table>
	<?php }?>
    <hr>
	<center>
	  <h4>KERTAS KERJA AUDIT SIMPULAN AUDIT</h4>
	</center>

<?php	
			$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
			$id_no_pka_audit=$this->uri->segment(3);
			$id_st=$this->uri->segment(4);
			$tujuan_satker=$this->uri->segment(5);
			$tahun=$this->uri->segment(6);
			$query="SELECT * FROM kka_simpulan INNER JOIN kka_ikhtisar on kka_simpulan.id_kka_ikhtisar=kka_ikhtisar.id_kka_ikhtisar
			
			WHERE kka_simpulan.id_st=$id_st order by kka_simpulan.id_kka_ikhtisar";
			
			$proses=mysqli_query($koneksi,$query);
			$i=0; 
			while($data=mysqli_fetch_assoc($proses)){
			  $row[$i]=$data;
			  $i++;
			}
			foreach($row as $cell){
			  if(isset($total[$cell['observasi']]['jml'])) { 
				$total[$cell['observasi']]['jml']++; 
			  }else{
				$total[$cell['observasi']]['jml']=1; 
			  }	
			}
			echo "<table width='100%' rules='all' border='1'> 
			<tr> 
				<th><div align='center'>No.</div></th> 
				<th>Anggota Tim</th> 
				<th>Hasil Observasi</th> 
				<th>Simpulan Audit/Temuan</th> 
				<th>Kriteria</th> 
				<th>Sebab</th> 
				<th>Akibat</th> 
				<th>Nilai</th> 
				<th>Kode Temuan</th>  
				
			</tr>";
			$n=count($row);
			$cekid_kka_ikhtisar="";
			$no_urut = 1;
			for($i=0;$i<$n;$i++)
			{
			  $cell=$row[$i];
			  echo '<tr>';
				if($cekid_kka_ikhtisar!=$cell['observasi']){
				  
					echo '<td align="center" width="5" ' .($total[$cell['observasi']]['jml']>1?' rowspan="' .($total[$cell['observasi']]['jml']).'">':'>') 
					.$no_urut.'</td>';
					
					echo '<td align="justify" width="12" ' .($total[$cell['observasi']]['jml']>1?' rowspan="' .($total[$cell['observasi']]['jml']).'">':'>') .pegawai($cell['anggota']).'</td>'; $cekid_kka_ikhtisar=$cell['observasi'];
					
					echo '<td align="justify" width="23" ' .($total[$cell['observasi']]['jml']>1?' rowspan="' .($total[$cell['observasi']]['jml']).'">':'>') .$cell['observasi'].'</td>'; $cekid_kka_ikhtisar=$cell['observasi'];
							
					$no_urut++;}
					echo "<td align='justify' width='23%'>$cell[kondisi]</td>
						  <td align='justify' width='23%'>$cell[kriteria]</td>
						  <td align='justify' width='14%'>$cell[sebab]</td>
						  <td align='justify' width='14%'>$cell[akibat]</td>
						  <td width='12%'>$cell[financial]</td>
						  <td align='center' width='10%'>$cell[kode_temuan]</td>
						  ";
							  
			echo "</tr>";
			}
			echo "</table>";
		?>

</body>
</html>