<body onLoad="window.print()">
<link rel="stylesheet" id="css-main" href="<?php echo base_url()?>codebase/css/codebase.min.css">
 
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
       table { page-break-inside:auto }
        tr    { page-break-inside:avoid; page-break-after:auto }
		
		
		
		/*design table 1*/
.table1 {
    font-family: sans-serif;
    color: #232323;
    border-collapse: collapse;
}
 
.table1, th, td {
    border: 1px solid #999;
    padding: 8px 20px;
}
</style>
 

<div class="content-wrapper">
    <section class="content">
      <div class="row">
        <div class="col-md-12">
					
			<div class="box-body">
				<div class="row">
					<div class="col-md-12">
						<center><img src="<?php echo base_url();?>template/assets/img/logo.png" alt="" width="80" height="80"/>
							<br><h4>Program Kerja Pengawasan Tahunan<br>
							<?php echo rawurldecode($this->uri->segment(4)); ?> Tahun <?php $start=$this->uri->segment(3); ?> <?php echo "$start" ?>
						</h4> 
						</center>
						<br>
					</div>
				</div>
				
				<div class="box-body">	
					<div class="row">
						<div class="col-md-12">
							
							<?php		
								
								$start 	 =  $this->uri->segment(3);
								
								$koneksi = mysqli_connect('localhost', 'sipsampa', 'MvJbcpux', 'sipsampa_sip');
								$query="SELECT * FROM pkpt_pegawai LEFT JOIN calendar_events on pkpt_pegawai.ID=calendar_events.ID							
								WHERE YEAR (calendar_events.start) like '$start' order by pkpt_pegawai.id_pkpt_pegawai";
								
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
									<th>UNIT KERJA</th> 
									<th>AREA PENGAWASAN</th>
									<th>OBJEK AUDIT</th>
									<th>RENCANA</th>
									<th>NAMA</th>
									<th>JABATAN</th>	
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
									
									echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['title'].'</td>';
									$ID=$cell['ID'];
									
									echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['area_pengawasan'].'</td>';
									$ID=$cell['ID'];
									
									echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .serialize_ke_string($cell['satker']).'</td>';
									$ID=$cell['ID'];
															
									echo '<td align="justify"  ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') 
									.tgl_indo($cell['start']). '&nbsp;s.d&nbsp;'  .tgl_indo($cell['end']).'</td>';
															
									$ID=$cell['ID'];
												  
										$no_urut++;}
												  
										echo '<td align="left"  ' .($total[$cell['ID']]['jml']>1?' ' .($total[$cell['ID']]['jml']).'">':'>') 
										.pegawai($cell['nip']).'</td>' ;
													
										echo "	<td align='justify' width='15%'>$cell[jabatan_st]</td>
														";
										echo "</tr>";
										}
										echo "</table>";
								?>
				
						</div>
					</div>  
				</div>  
              </div>
            </div>
          </div>
		</section>
    </div>
</body>
  
  