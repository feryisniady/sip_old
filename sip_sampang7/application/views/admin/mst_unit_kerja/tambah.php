

	<ol class="breadcrumb float-xl-right">

		<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>

		<li class="breadcrumb-item active"><?php echo $title;?></li>

	</ol>

	<h1 class="page-header"><small><?php echo $title;?></small></h1>

	<div class="panel panel-inverse">

		<div class="panel-heading"></div>

		<div class="panel-body">

			<?php

					if($this->session->userdata('level')==1)

					{

				?>

				<?php

					// Error

					if(isset($error)) {

						echo '<div class="alert alert-warning">';

						echo $error;

						echo '</div>';

					}

					echo validation_errors('<div class="alert alert-success">','</div>');

					echo form_open_multipart('admin/mst_unit_kerja/tambah');	

				?>

									

				<div class="col-md-6">

					<div class="form-group form-group-lg">

						<label>Unit Kerja</label>

						<select name="nama_unit_kerja" class="form-control">

							<option value="Inspektorat Daerah">Inspektorat Daerah</option>

							<option value="Sekretariat Inspektorat Daerah">Sekretariat Inspektorat Daerah</option>

							<option value="Sub Bagian Umum dan Keuangan">Sub Bagian Umum dan Keuangan</option>

							<option value="Sub Bagian Program, Evaluasi dan Pelaporan">Sub Bagian Program, Evaluasi dan Pelaporan</option>

							<option value="Inspektorat Pembantu Wilayah I">Inspektorat Pembantu Wilayah I</option>

							<option value="Inspektorat Pembantu Wilayah II">Inspektorat Pembantu Wilayah II</option>

							<option value="Inspektorat Pembantu Wilayah III">Inspektorat Pembantu Wilayah III</option>
							<option value="Inspektorat Pembantu Wilayah IV">Inspektorat Pembantu Wilayah IV</option>
						</select>

					</div>

				</div>

					

				<div class="col-md-6">

					<div class="form-group">

						<input type="submit" name="submit" value="Simpan Data" class="btn btn-success btn-lg">

					</div>

				</div>

				

			</form>



		<?php

		}

		?>	

		</div>

	</div>