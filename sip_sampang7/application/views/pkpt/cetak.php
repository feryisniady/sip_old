<!DOCTYPE html>
<html>
<head>
  <title>Report Table</title>
  <style type="text/css">
    #outtable{
      padding: 20px;
      border:1px solid #e3e3e3;
      width:600px;
      border-radius: 5px;
    }
    .short{
      width: 50px;
    }
    .normal{
      width: 150px;
    }
    table{
      border-collapse: collapse;
      font-family: arial;
	  font-size: 9px;
      color:#5E5B5C;
    }
    thead th{
      text-align: left;
      padding: 9px;
    }
    tbody td{
      border-top: 1px solid #e3e3e3;
      padding: 9px;
	  vertical-align: baseline;
    }
    tbody tr:nth-child(even){
      background: #white;
    }
    tbody tr:hover{
      background: #EAE9F5
    }
  </style>
</head>
<body>
 
 <p>
	<center>LAMPIRAN PROGRAM KERJA AUDIT TAHUNAN<br>
			TAHUN AUDIT  <?php echo date('Y', strtotime($r['start'])); ?> 
	</center>	 
 </p>
 <br>
 
<?php		
								
	$id_pkpt 	 =  $this->uri->segment(3);
	
	$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
	$query="SELECT * FROM pkpt_pegawai LEFT JOIN calendar_events on pkpt_pegawai.ID=calendar_events.ID							
	WHERE calendar_events.id_pkpt='$id_pkpt' order by pkpt_pegawai.id_pkpt";
	
	//tadi nya di coba order by pkpt_pegawai.ID
					
	$proses=mysqli_query($koneksi,$query);
	$i=0; 
	while($data=mysqli_fetch_assoc($proses)){
	$row[$i]=$data;
	$i++;
		}
	
	foreach($row as $cell){
	if(isset($total[$cell['ID']]['jml'])) { 
	$total[$cell['ID']]['jml']++; 
	  }else{
	$total[$cell['ID']]['jml']=1; 
	  }	
		}
		
	echo "<table id='table1' class='table1' border=\"1\"> 		
	<tr> 
		<th>NO.</th> 
		<th>AREA PENGAWASAN</th> 
		<th>JENIS PENGAWASAN</th>
		<th>TUJUAN/SASARAN PENGAWASAN</th>
		<th>RUANG LINGKUP</th>
		<th>TH-1 TH-2 TH-3 TH-4 TH-5</th>
		<th>JADWAL PELAKSANAAN</th>
		<th>JLH. LHP/LHR/LHE</th>
		<th>UNIT YANG MELAKSANAKAN</th>
		<th>SARANA DAN PRASARANA</th>
		<th>TINGKAT RISIKO</th>
		
		
		
		
		<th>NAMA</th>
		<th>PERAN DALAM TIM</th>	
		<th>JLH</th>	
		<th>HP</th>	
		<th>TOTAL HP</th>	
		<th>RINCIAN PER PERSONIL</th>	
	</tr>";
	
		$n=count($row);
		
		$ID="";
		$no_urut = 1;
		for($i=0;$i<$n;$i++)
			{
		$cell=$row[$i];
		echo '<tr>';
		if($ID!=$cell['ID'])
			{
						
					
		echo '<td align="center" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$no_urut.'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['area_pengawasan'].'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .mst_kegiatan($cell['jenis']).'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['sasaran'].'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .serialize_ke_string($cell['satker']).'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="center" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['th_pengawasan'].'</td>';
		$ID=$cell['ID'];
								
		echo '<td align="justify"  ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') 
		.tgl_indo($cell['start']). '&nbsp;s.d&nbsp;'  .tgl_indo($cell['end']).'</td>';					
		$ID=$cell['ID'];
		
		
		echo '<td align="center" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['jml_laporan'].'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['title'].'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['sarpras'].'</td>';
		$ID=$cell['ID'];
		
		echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') 
		.resiko($cell['skala_resiko']).'</td>';
		$ID=$cell['ID'];
					  
			
			
			$no_urut++;
		}
					  
			echo '<td align="left"  ' .($total[$cell['ID']]['jml']>1?' ' .($total[$cell['ID']]['jml']).'">':'>') 
			.pegawai($cell['nip']).'</td>' ;
						
			echo "	<td align='justify' width='15%'>$cell[jabatan_st]</td>";
			echo "	<td align='center' width='5%'>$cell[jlh]</td>";
			echo "	<td align='center' width='5%'>$cell[hp]</td>";
			echo "	<td align='center' width='5%'>$cell[hp]</td>";
			echo "	<td align='center' width='5%'>$cell[rincian]</td>";
			
			echo "</tr>";

			
			}
			

			
			
			
			echo "</table>";
	?>





   


</body>
</html>