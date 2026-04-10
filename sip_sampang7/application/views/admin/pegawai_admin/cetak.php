<!DOCTYPE html>
<html>
<head>
  <title>Data Pegawai</title>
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
      color:#black;
	  border: 1px solid black;
    }
		
    thead th{
      text-align: left;
      padding: 9px;
	  border: 1px solid black;
    }
    tbody td{
      border-top: 1px solid #e3e3e3;
      padding: 9px;
	  vertical-align: baseline;
	  border: 1px solid black;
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
	<center>DATA PEGAWAI INSPEKTORAT KABUPATEN SAMPANG</center>	 
 </p>
 <br>
 
<table id='table1' class='table1' border=\"1\">
				<thead>
					<tr>
						<th>No.</th>
						<th>NAMA</th>
						<th>UNIT KERJA</th>
						<th>JABATAN</th>
						<th>LEVEL</th>
						<th>STATUS</th>	
					
					</tr>
				</thead>
				<tbody>
						<?php 	$i=1; foreach ($pegawai as $r)
							{
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $r->nama;?><br>NIP.<?php echo $r->nip;?>
							<br><?php echo mst_pangkat($r->golongan);?>&nbsp;(<?php echo mst_golongan($r->golongan);?>)		
							</td>
							<td> <?php echo $r->unit;?></td>
							<td><?php echo $r->jabatan_pegawai;?></td>
							<td><?php echo $r->nama_level ?></td>
							<td><?php echo status_aktif($r->status); ?></td>
							
						</tr>
						<?php $i++;}?>
					</tbody>
			</table>




   


</body>
</html>