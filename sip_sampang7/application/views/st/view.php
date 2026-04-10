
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
			if($this->session->userdata('level')==7)
			{  
		?>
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
		
			
		<?php echo form_open('st'); ?>
			<div class="container">
				<div class="form-group row">
					<div class="col-md-4">
						<div class="form-material">
							<select name="start" id="example-material" class="form-control">
								<option selected="selected">Tahun</option>
									
									<?php
										for($i=date('Y'); $i>=date('Y')-6; $i-=1){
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
	
		
	<?php if(isset($_POST['submit'])) { ?>
	
		<p>
			<a href="<?php echo base_url('st/post') ?>" class="btn btn-primary">
			<i class="fa fa-plus"></i> Tambah <?php echo $title;?></a>
		</p>
	
	<table id="data-table-default" class="table table-striped table-bordered table-td-valign-middle">
		<thead>
			<tr>
				<th width="1%">No.</th>
				<th width="19%">UNIT KERJA</th>
				<th width="15%">NOMOR ST</th>
				<th width="20%">KEGIATAN</th>
				<th>TUJUAN</th>
				<th width="10%">EDIT/HAPUS</th>
				<th width="10%">INPUT TIM</th>
				<th width="3%">DETAIL</th>
				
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
			<td><?php echo mst_unit_kerja($r->nama_unit_kerja);?></td>
			<td><?php echo $r->no_st;?></td>
			<td><?php echo $r->kegiatan;?></td>
			<td><?php echo satker ($r->tujuan);?></td>
			<td>
				<div align="center">
					<a href="<?php echo base_url('st/edit/'.$r->id_st) ?>"class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
					<?php include('delete.php') ?>
				</div>
			
			</td>
			<td>				
				 <?php if(CariJmlSt($r->id_st) == 0) { ?> 
				<a class="btn btn-success btn-sm" href="<?php echo base_url().''.$this->uri->segment(1).'/st_pegawai/'.$r->id_st;?>">
					<i class="fa fa-plus">  </i> 
				</a>
								
								
							
				<?php } else {echo " 
					<a class='btn btn-info btn-sm'><i class='fa fa-check'></i></a>	
					
					<a class='btn btn-warning btn-sm' href='".base_url()."st_pegawai/data/$r->id_st'>Edit</a>	
					
					";} 
				?>	
			</td>
			<td class="center">
				<div>
					<a href="<?php echo base_url().'st/detail/'.$r->id_st;?>" class="btn btn-primary btn-sm"><i class='fa fa-search'></i></a>
				</div>												
			</td>	
			
		</tr>
		<?php $i++;}?>
	</tbody>	
	</table>	
	<?php }} ?>	
	
	
	
	
<?php
	//halaman view super admin
	if($this->session->userdata('level')==1)
	{  
?>
		
		
		<?php echo form_open('st'); ?>
			<div class="container">
				<div class="form-group row">
					<div class="col-md-4">
						<div class="form-material">
							<select name="start" id="example-material" class="form-control">
								<option selected="selected">Tahun</option>
									
									<?php
										for($i=date('Y'); $i>=date('Y')-6; $i-=1){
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
	
		
	<?php if(isset($_POST['submit'])) { ?>
	
		<p>
			<a href="<?php echo base_url('st/post') ?>" class="btn btn-primary">
			<i class="fa fa-plus"></i> Tambah <?php echo $title;?></a>
		</p>
	
	<table id="data-table-default" class="table table-striped table-bordered table-td-valign-middle">
		<thead>
			<tr>
				<th width="1%">No.</th>
				<th width="19%">UNIT KERJA</th>
				<th width="15%">NOMOR ST</th>
				<th width="20%">KEGIATAN</th>
				<th>TUJUAN</th>
				<th width="10%">EDIT/HAPUS</th>
				<th width="10%">INPUT TIM</th>
				<th width="3%">DETAIL</th>
				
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
			<td><?php echo mst_unit_kerja($r->nama_unit_kerja);?></td>
			<td><?php echo $r->no_st;?></td>
			<td><?php echo $r->kegiatan;?></td>
			<td><?php echo satker ($r->tujuan);?></td>
			<td>
				<div align="center">
					<a href="<?php echo base_url('st/edit/'.$r->id_st) ?>"class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
					<?php include('delete.php') ?>
				</div>
			
			</td>
			<td>				
				 <?php if(CariJmlSt($r->id_st) == 0) { ?> 
				<a class="btn btn-success btn-sm" href="<?php echo base_url().''.$this->uri->segment(1).'/st_pegawai/'.$r->id_st;?>">
					<i class="fa fa-plus">  </i> 
				</a>
								
								
							
				<?php } else {echo " 
					<a class='btn btn-info btn-sm'><i class='fa fa-check'></i></a>	
					
					<a class='btn btn-warning btn-sm' href='".base_url()."st_pegawai/data/$r->id_st'>Edit</a>	
					
					";} 
				?>	
			</td>
			<td class="center">
				<div>
					<a href="<?php echo base_url().'st/detail/'.$r->id_st;?>" class="btn btn-primary btn-sm"><i class='fa fa-search'></i></a>
				</div>												
			</td>	
			
		</tr>
		<?php $i++;}?>
	</tbody>	
	</table>	
	<?php }} ?>	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		</div>
	</div>