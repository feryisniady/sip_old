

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

		

		<?php echo form_open('penugasan'); ?>

		<div class="form-group row">

			<div class="col-md-4">		

				<select name="start" class="form-control">

					<option selected="selected">Tahun</option>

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

	<table id="example1" class="table table-bordered table-striped">

		<thead>

		<tr>

            <th>No.</th>

            <th>No.ST</th>

            <th>Kegiatan</th>

            <th>Auditi</th>

            <th>Mulai s.d Akhir</th>

            <th>Nama</th>

            <th>Jabatan</th>

            <th>Detail</th>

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

			<td><?php echo $r->no_st;?></td>

			<td><?php echo $r->kegiatan;?></td>

			<td><?php echo satker($r->tujuan);?></td>

			<td><?php echo tgl_indo($r->start);?>&nbsp; s.d &nbsp; <?php echo tgl_indo($r->end);?></td>

			<td><?php echo pegawai($r->nip);?></td>

			

			

			<td>

				<span class="label label-warning">

				<?php 

					if($r->jabatan_st=="Penanggung Jawab")

					{

						echo "Penanggung jawab"; 

						}

					else if ($r->jabatan_st=="Pembantu Penanggung Jawab")

					{ 

						echo "Pembantu Penanggung Jawab"; 

						}

					else if ($r->jabatan_st=="Pengendali Teknis")

					{ 

						echo "<a href='kma_dalnis/data/$r->id_st/$r->tujuan/$r->tahun'>Pengendali Teknis </a>"; 

						}	

					else if ($r->jabatan_st=="Ketua Tim")

					{ 

						echo "<a href='kma_ketua/data/$r->id_st/$r->tujuan/$r->tahun'>Ketua Tim</a>"; 

						}

					else if ($r->jabatan_st=="Anggota")

					{ 

						echo "<a href='no_pka_audit/anggota/$r->id_st/$r->tujuan/$r->tahun'>Anggota</a>"; 

						}

					else {

						echo "ERROR" ;

					}

				?>

				</span>

			</td>

			<td class="center">

				<div>

					<a href="<?php echo base_url().'penugasan/detail/'.$r->id_st;?>" class="btn btn-info btn-sm">

					<i class="fa fa-search"></i> Lihat</a>

				</div>												

			</td>	

			

		</tr>

		<?php $i++;}?>

	</tbody>	

	</table>	

<?php } ?>

		

			

		

		</div>

	</div>