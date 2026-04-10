
  <div class="content-wrapper">
    <section class="content-header">
      <h1>
       <br>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo base_url()?>dashboard"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="active"><?php echo anchor($this->uri->segment(1),$title);?></li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Program Kerja<br></h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            <div class="box-body">
              <div class="row">
                <div class="col-md-12">
					<?php echo form_open('pka_audit'); ?>
				<div class="container">
					<div class="form-group row">
						<div class="col-md-4">
							<div class="form-material">
								<select name="start" id="example-material" class="form-control">
									<option selected="selected">Tahun</option>
										
										<?php
											for($i=date('Y'); $i>=date('Y')-32; $i-=1){
											echo"<option value='$i'> $i </option>";
											  }
										?>
								</select>  
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-material">
								<button type="submit" name="submit"  class="btn btn-default">
								<i class="fa fa-search"></i></button>
							</div>
						</div>
					</div>        
				</div>  	 
					</form>    
			

				<hr>
			
				<table id="example1" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No.</th>
							<th>Kegiatan</th>
							<th>Tujuan</th>
							<th>Mulai s.d Akhir</th>
							<th>PKA</th>
							<th><div align="center">Reviu Dalnis</div></th>
							<th><div align="center">Simpulan/Temuan</div></th>
							<th><div align="center">Rekomendasi</div></th>
						</tr>
					</thead>

					<tbody>
						<?php
							$i=1;
							foreach ($record as $r)
							 {
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $r->description;?></td>
							<td><?php echo satker($r->tujuan);?></td>
							<td><?php echo tgl_indo($r->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($r->end);?></td>
							<td>
								<a class="btn btn-primary btn-sm" href="<?php echo base_url().''.$this->uri->segment(1).'/data/'.$r->nip.'/'.$r->ID.'/'.$r->tujuan;?>">
									PKA
								</a>
							</td>
							<td>
								<?php 
									//cek data hasil review
									$ID  		=  $r->ID;
									$nip  		=  $r->nip;
									$tujuan  	=  $r->tujuan;
									$sql 	= "select ID, nip, tujuan, status FROM pka_audit_dalnis_fix WHERE ID='$ID' AND nip='$nip' AND tujuan='$tujuan' AND status='y'";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);	
								?>
								
								<?php if($jumlah == 0) { ?>
									<a class='btn-warning btn-sm'><i class='fa fa-fw fa-close'></i></a>		
		
								<?php } else {echo " 
									<a class='btn-success btn-sm' href='".base_url()."pka_audit/review/$nip/$ID'><i class='fa fa-fw fa-check'></i></a>		
									";} 
								?>	
							</td>
							<td>
								<?php 
									//cek data simpulan anggota tim
									$ID  	=  $r->ID;
									$nip  	=  $r->nip;
									$sql 	= "select ID, nip FROM simpulan WHERE ID='$ID' AND nip='$nip' ";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);
									 
									
								?>
								
								<?php if($jumlah == 0) { ?>
								
								<a class='btn-warning btn-sm'><i class='fa fa-fw fa-close'></i></a>		
									
									<?php } else {echo " 
										<a class='btn btn-info btn-sm' href='".base_url()."simpulan/view/$nip/$ID'>Simpulan Anggota</a>				
										";} 
									?>	
								
									<?php   
										//Temuan
										$nip  	=  $r->nip;
										$ID  	=  $r->ID;
										$tujuan =  $r->tujuan;
										$sql 	= "select ID,nip,tujuan,status FROM pka_audit_dalnis_fix WHERE ID='$ID' AND tujuan='$tujuan' AND status='y' ";
										$query= mysql_query($sql);
										$jumlah=mysql_num_rows($query);
										
										
									?>
								
								<?php if($jumlah == 0) { ?>
								
								<a class='btn-warning btn-sm'><i class='fa fa-fw fa-close'></i></a>		
								
									<?php } else {echo " 
										<a class='btn btn-info btn-sm' href='".base_url()."simpulan_ketua/data/$nip/$ID/$tujuan'>Draft Temuan</a>		
										";} 
									?>	
							</td>
							<td>
								<?php 
								//rekomendasi
									$ID  	=  $r->ID;
									$tujuan =  $r->tujuan;
									$sql 	= "select ID,tujuan FROM simpulan_ketua WHERE ID='$ID' AND tujuan='$tujuan' ";
									$query= mysql_query($sql);
									$jumlah=mysql_num_rows($query);
								?>
								<?php if($jumlah == 0) { ?>
								<a class='btn-warning btn-sm'><i class='fa fa-fw fa-close'></i></a>		
								
									<?php } else {echo " 
										<a class='btn btn-warning btn-sm' href='".base_url()."simpulan_ketua/data_rekomen/$nip/$ID/$tujuan'>Rekomendasi</a>				
										";} 
									?>	
							</td>
							
						</tr>
						<?php $i++;}?>
					</tbody>	
				</table>	
				</div>
                </div>   
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
