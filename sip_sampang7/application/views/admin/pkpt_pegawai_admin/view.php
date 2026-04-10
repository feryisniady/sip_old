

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

			if($this->session->userdata('level')==1)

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

		

			

		<?php echo form_open('admin/pkpt_pegawai_admin'); ?> 

		<div class="form-group row">

			<div class="col-md-4">		

				<select name="start" class="form-control">

					<option selected="selected">Tahunasas</option>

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

		

		<!-- isi dari controller -->

		<div class="col-xl-6">

			<div class="panel-body">

				<div class="table-responsive">

					<table class="table m-b-0">

						<thead>

							<tr>

								<th>Nomor PKPT</th><th>:</th><th><div class="left"><?php echo $y['no_pkpt'];?></div></th>

							</tr>

						</thead>

						<tbody>

							<tr><td>Tanggal PKPT</td><td>:</td><td><?php echo tgl_indo($y['tgl_pkpt']);?></td></tr>

							<tr><td>Tahun</td><td>:</td><td><?php echo $y['tahun'];?></td></tr>

							

						</tbody>

					</table>

				</div>		

			</div>

		</div>

		

		<!-- end isi dari controller -->

		

		

		<?php

			if(isset($_POST['submit']))

			{

				$data['start'] =  $this->input->post('start');

				

					   }

			else

			{

				$data['start']="";

				

					   }

			$start 		=  $data['start'];

			

			$koneksi = mysqli_connect('10.200.1.24:9000', 'sip36', ']DfBILPh[[3dDrk6', 'sip');

			

			

			$query="SELECT * FROM pkpt_pegawai LEFT JOIN calendar_events on pkpt_pegawai.ID=calendar_events.ID							

			WHERE YEAR (calendar_events.start) like '$start'

			order by pkpt_pegawai.ID";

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

				

			echo	"<a class='btn-info btn-sm' href='".base_url()."admin/pkpt_pegawai_admin/cetak/$start' target='blank'>

						<i class='fa fa-print'>&nbsp; Cetak</i></a>	

							<hr>

							";	

			echo "<table id='' class='table table-bordered table-striped' border=\"1\"> 

							

			<tr> 

				<th>NO.</th> 

				<th></th> 

				<th>UNIT KERJA</th> 

				<th>KEGIATAN</th>

				<th>OBJEK AUDIT</th>

				<th>RENCANA</th>

				<th>NAMA</th>

				<th>JABATAN</th>

				<th><div align='center'>EDIT/HAPUS</div></th>		

			</tr>";

				$n=count($row);

				$ID="";				

				$no_urut = 1;

				for($i=0;$i<$n;$i++)

				{

				$cell=$row[$i];

				 echo '<tr>';

					if($ID!=$cell['ID']){

								  

					echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$no_urut.'</td>';

					$ID=$cell['ID'];

					

					echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>').

					"<a class='btn-warning btn-sm'  href='".base_url()."admin/pkpt_pegawai_admin/post/$cell[ID]/$cell[id_pkpt]'> <i class='fa fa-plus'></i></a>".

					'</td>';

					

					echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['title'].'</td>';

					$ID=$cell['ID'];

					

										

					echo '<td align="justify"  ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .$cell['description'].'</td>';

					$ID=$cell['ID'];

					

					echo '<td align="justify"  ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') .satker($cell['tujuan']).'</td>';

					$ID=$cell['ID'];

										

					echo '<td align="justify" ' .($total[$cell['ID']]['jml']>1?' rowspan="' .($total[$cell['ID']]['jml']).'">':'>') 

					.tgl_indo($cell['start']). '&nbsp;s.d&nbsp;'  .tgl_indo($cell['end']).'</td>';

										

					$ID=$cell['ID'];

					$no_urut++; }

							  

					echo '<td align="left" ' .($total[$cell['ID']]['jml']>1?' ' .($total[$cell['ID']]['jml']).'">':'>') 

					.pegawai($cell['nip']).'</td>' ;

									

									echo "	<td align='justify' width='15%'>$cell[jabatan_st]</td>

											<td align='center' width='10%'>

												

												

												<a class='btn btn-warning' href='".base_url()."admin/pkpt_pegawai_admin/edit/$cell[id_pkpt_pegawai]'>

													<i class='fa fa-edit'></i></a>	

												

												<a class='btn btn-danger' href='".base_url()."admin/pkpt_pegawai_admin/delete/$cell[id_pkpt_pegawai]'>

													<i class='fa fa-trash'></i></a>	

											  

											</td>";

								echo "</tr>";

								}

								echo "</table>";

								?>

	

	<?php } ?>

			

			

			

			

			<?php

			}

			?>

		</div>

	</div>