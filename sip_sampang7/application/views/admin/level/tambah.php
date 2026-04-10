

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

					echo form_open_multipart('admin/level/tambah');	

				?>

									

				<div class="col-md-6">

					<div class="form-group form-group-lg">

						<label>Level Akses</label>

						<select name="nama_level" class="form-control">

							<option value="Super Admin">Super Admin</option>

							<option value="Inspektur">Inspektur</option>

							<option value="Ses Itkab">Ses Itkab</option>

							<option value="Irban I">Irban I</option>

							<option value="Irban II">Irban II</option>

							<option value="Irban III">Irban III</option>
							<option value="Irban IV">Irban IV</option>
							<option value="Admin Program Evalap">Admin Program Evalap</option>

							<option value="Admin Umum">Admin Umum</option>

							<option value="Staff">Staff</option>

							<option value="Auditor">Auditor</option>	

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