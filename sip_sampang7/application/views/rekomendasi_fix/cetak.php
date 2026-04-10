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
			<th width="8%"><img src="<?php echo base_url();?>template/assets/img/logo_kop.png" alt="" width="160"/></th>
			<th><center><h2>PEMERINTAH KABUPATEN SAMPANG <br>INSPEKTORAT DAERAH</h2>
							Jalan Rajawali No. 36 Sampang Telp./FAX (0323) 321053 <br>Kode Pos 69213</center></th>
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
	  <h4>KERTAS KERJA AUDIT SIMPULAN REKOMENDASI</h4>
	</center>
	
	<?php	
		
		
		$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
		$id_no_pka_audit=$this->uri->segment(3);
		$id_st=$this->uri->segment(4);
		$tujuan_satker=$this->uri->segment(5);
		$tahun=$this->uri->segment(6);
		
		$query="SELECT * FROM rekomendasi_fix INNER JOIN kka_simpulan_fix on rekomendasi_fix.id_kka_simpulan=kka_simpulan_fix.id_kka_simpulan
		
		WHERE rekomendasi_fix.id_st='$id_st' AND rekomendasi_fix.tujuan_satker='$tujuan_satker'
		order by rekomendasi_fix.id_kka_simpulan";
		
		$proses=mysqli_query($koneksi,$query);
		$i=0; 
		while($data=mysqli_fetch_assoc($proses)){
		  $row[$i]=$data;
		  $i++;
		}
		foreach($row as $cell){
		  if(isset($total[$cell['kondisi']]['jml'])) { 
			$total[$cell['kondisi']]['jml']++; 
		  }else{
			$total[$cell['kondisi']]['jml']=1; 
		  }	
		}
		echo "<table width='100%' rules='all' border='1'>
		
				<tr> 
					
					<th><div align='center'>NO.</div></th> 
					<th><div align='center'>KETUA/ANGGOTA TIM</div></th> 
					<th><div align='center'>TEMUAN/PENYEBAB</div></th> 
					<th><div align='center'>KODE TEMUAN</div></th> 
					<th><div align='center'>REKOMENDASI</div></th> 
					<th><div align='center'>KODE REKOMENDASI</div></th>
					<th><div align='center'>NILAI</div></th> 
					
					
					
				</tr>";
		$n=count($row);
		$cekid_kka_audit="";
		$no_urut = 1;
		for($i=0;$i<$n;$i++)
		{
		  $cell=$row[$i];
		  echo '<tr>';
					if($cekid_kka_audit!=$cell['kondisi']){
			  
					echo '<td align="center" width="4%" ' .($total[$cell['kondisi']]['jml']>1?' rowspan="' .($total[$cell['kondisi']]['jml']).'">':'>')
					. $no_urut.'</td>';$kondisi=$cell['kondisi'];
					
					echo '<td width="10%" ' .($total[$cell['kondisi']]['jml']>1?' rowspan="' .($total[$cell['kondisi']]['jml']).'">':'>') .pegawai($cell['anggota']).'</td>';$kondisi=$cell['kondisi'];
							
					echo '<td align="justify" width="35%" ' .($total[$cell['kondisi']]['jml']>1?' rowspan="' .($total[$cell['kondisi']]['jml']).'">':'>') .$cell['kondisi'].
					"<br>"."<strong>Penyebab :</strong>"."<br>".$cell['sebab'].
					"<br>"."<strong>Akibat :</strong>"."<br>".$cell['akibat'].
					
					'</td>
					
					
					<td align="center" width="8%" ' .($total[$cell['kondisi']]['jml']>1?' rowspan="' .($total[$cell['kondisi']]['jml']).'">':'>') .$cell['kode_temuan'].'</td>
					
					';
					$cekid_kka_audit=$cell['kondisi'];
		  $no_urut++;}
					echo "<td align='justify' width='25%'>$cell[rekomendasi]</td>
						  <td align='center' width='8%'>$cell[kode_rekomendasi]</td>
						  <td align='center' width='8%'>$cell[rekomendasi_financial]</td>
						  
						  
						  
						  ";
		echo "</tr>";
		}
		echo "</table>";
		?>

</body>
</html>