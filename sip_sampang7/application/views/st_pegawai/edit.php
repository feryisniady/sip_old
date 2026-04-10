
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
			echo form_open($this->uri->segment(1).'/edit');
			echo "<input type='hidden' name='id' value='$r[id_st_pegawai]'>";
			echo "<input type='hidden' name='id_st' value='$r[id_st]'>";
		?>
		
		
		<hr>
		<table id="example1" class="table table-bordered table-striped">
			<tr>
				<td width="150">Nama Pegawai</td>
				<td><?php echo editcombo('nip','pegawai','col-sm-6','nama','nip','','',$r['nip']); ?></td>
			</tr>
			<tr>
				<td width="150">Jabatan ST</td>
				<td><?php echo editcombo('jabatan_st','jabatan_st','col-sm-6','jabatan_st','jabatan_st','','',$r['jabatan_st']); ?></td>
			</tr>
	
			
				
					<tr>
						<td></td><td colspan="2"> 
							<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
						</td>
					</tr>
		</table>	
		
		
			</form>
		
	</div>
	</div>