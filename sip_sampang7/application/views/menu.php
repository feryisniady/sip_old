
<div id="sidebar" class="sidebar">
	<div data-scrollbar="true" data-height="100%">
		<ul class="nav">
			<li class="nav-profile">
				<a href="javascript:;" data-toggle="nav-profile">
					<div class="cover with-shadow"></div>
						<div class="image">
							<img src="<?php echo base_url('assets/upload/image/'.$this->session->userdata('gambar')); ?>" class="gritter-image" />
						</div>
						<div class="info">
							<b class="caret"></b>
							<?php echo $this->session->userdata('nama');?><br>	
						</div>
				</a>
			</li>
			<li>
				<ul class="nav nav-profile">
					<li><a href="<?php echo base_url();?>pegawai/profile"><i class="ion-ios-cog"></i>Profile</a></li>
				</ul>
			</li>
		</ul>
		
		<ul class="nav">
			<li class="nav-header">Navigation</li>
			<li>
				<a href='<?php echo base_url()?>dashboard'><i class="ion-ios-pulse"></i></i><span>Dashboard</span></a>
			</li>
			
			<?php
				$mainmenu=$this->db->get_where('mainmenu',array('aktif'=>'1','level'=>$this->session->userdata('level')))->result();
				foreach ($mainmenu as $m)
				{
				// chek sub menu
				$submenu=$this->db->get_where('submenu',array('id_mainmenu'=>$m->id_mainmenu,'aktif'=>'1','level'=>$this->session->userdata('level')));
				if($submenu->num_rows()>0)
				{
				//looping
				echo "
					
					<li class='has-sub'>
						
						<a href='javascript:;' class='has-sub'> <i class='".$m->icon."'></i> ".$m->nama_mainmenu."</a>
							<ul class='sub-menu'>";
								foreach ($submenu->result() as $s)
								{
									echo "<li>".  anchor($s->link,  '<i class="'.$s->icon.'"></i> '.$s->nama_submenu)."</li>";
								}
								echo"
							</ul>
							
					 </li>";
						   // end looping
						 }
						 else
						{
						 echo "<li>"."<a "   .  anchor($m->link,  '<i class="'.$m->icon.'"></i> '.$m->nama_mainmenu)."</a>"."</li>";
							}
						 }
					?>
					
			
				<?php
					//penugasan inspektur sebagai pengendali teknis dll
					//$st_pegawai=$this->db->get_where('st_pegawai',array('jabatan_st'=>'Pengendali Teknis'))->result();
					//foreach ($st_pegawai as $S)
					
				
					$nip    =  $this->session->userdata('nip');
					$query  =  "SELECT SP.nip, SP.jabatan_st,
								Peg.nip, Peg.nama
								
								FROM  st_pegawai as SP, pegawai as Peg
								WHERE SP.nip=Peg.nip AND SP.nip=$nip AND SP.jabatan_st='Pengendali Teknis'
								";
				
					{
					echo "
						 
						 <li>
								<a href='penugasan'>
									<i class='ion-ios-calendar bg-pink'></i> 
									<span>Penugasan</span>
								</a>
						 </li>
						 
						 ";
					}
						 
				?>
				
				
		
					
					
					 <?php
						 if($this->session->userdata('level')==1)
							{   
					?>    
							
					<li>
						<a href="calendar.html">
							<i class="ion-ios-calendar bg-pink"></i> 
							<span>Calendar</span>
						</a>
					</li>
								
					<?php } ?>
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
				<li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="ion-ios-arrow-back"></i> <span>Minimal</span></a></li>			
			</ul>
	</div>
</div>