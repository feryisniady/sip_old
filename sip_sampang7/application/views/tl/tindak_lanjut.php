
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
		<?php echo form_open($this->uri->segment(1).'/tindak_lanjut'); ?>
	
		<input type="hidden" name="id_rekomendasi_fix" class="form-control" value="<?php echo $rekomendasi_fix->id_rekomendasi_fix ?>" required>	
		<input type="hidden" name="id_st" class="form-control" value="<?php echo $rekomendasi_fix->id_st ?>" required>	
		<input type="hidden" name="tujuan_satker" class="form-control" value="<?php echo $rekomendasi_fix->tujuan_satker ?>" required>	
		<input type="hidden" name="tahun" class="form-control" value="<?php echo $rekomendasi_fix->tahun ?>" required>	
		
			<table class="table table-bordered m-b-0">
		
				<tr>
					<td width="150">Rekomendasi</td>
					<td><textarea class="textarea form-control" rows="5" readonly=""><?php echo $rekomendasi_fix->rekomendasi ?></textarea></td>
				</tr>
				<tr>
					<td width="150">Kode Rekomendasi</td>
					<td>	
						<input class="form-control" type="text" value="<?php echo $rekomendasi_fix->kode_rekomendasi ?>" readonly="">
					</td>
				</tr>
				<tr>
					<td width="150">Nilai Rekomendasi Financial</td>
					<td>	
						<input class="form-control" type="text" value="<?php echo $rekomendasi_fix->rekomendasi_financial ?>" readonly="">
					</td>
				</tr>
				<tr>
					<td width="150">Tindak Lanjut</td>	
						<td><textarea name='tl' class="textarea form-control" id="wysihtml5" rows="5"></textarea></td>
				</tr>
				<tr>
					<td width="150">Tindak Lanjut</td>	
						<td><textarea name='tl' class="textarea form-control" id="wysihtml5" rows="5"></textarea></td>
				</tr>
				<tr>
					<td width="150">Tindak Lanjut Nilai Rekomendasi Financial</td>
						<td>	
							<div class="row form-group m-b-10">
								<div class="col-md-3">
									
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>	
											<input type="number" name="tl_financial" id="number" data-parsley-type="number"/>
											Tanpa Titik dan Koma
										</div>
									
								</div>
							</div>
						</td>
				</tr>
				<tr>
					<td width="150">Status Rekomendasi</td>	
					<td>
						<select class="form-control" name="status_rekomendasi" >																	
							<option value="<?php echo status_rekomendasi($record_s->status_rekomendasi)?>"><?php echo status_rekomendasi($record_s->status_rekomendasi)?></option>
							<?php foreach ($record_s as $ass)
								{
							?>
							<option value="<?php echo $ass['kode']?>"><?php echo $ass['keterangan']?></option>
							<?php } ?>
									
						</select>
						
						<div class="col-lg-9 col-xl-6">
									<select name="status_rekomendasi" class="form-control">
										<?php foreach($pilihan as $pilihan) { ?>
										<option value="<?php echo $pilihan->status_rekomendasi ?>" 
										<?php if($pilihan->status_rekomendasi == $rekomendasi_fix->status_rekomendasi) { echo "selected"; } ?>
										>
										<?php echo $pilihan->kode ?></option>
										<?php } ?>
									</select>
								</div>
						
						
				<tr>
					<td width="150">Upload File</td>	
					<td>
					<div class="panel-body text-inverse">
						<div id="dropzone">
							<form action="/upload" class="dropzone needsclick" id="demo-upload">
								<div class="dz-message needsclick">
									Drop files <b>here</b> or <b>click</b> to upload.<br>
									<span class="dz-note needsclick">
										(This is just a demo dropzone. Selected files are <strong>not</strong> actually uploaded.)
									</span>
								</div>
							</form>
						</div>
					</div>
					<div class="hljs-wrapper">
						<pre><code class="html">&lt;div id="dropzone"&gt;
  &lt;form action="/upload" class="dropzone needsclick" id="demo-upload"&gt;
    &lt;div class="dz-message needsclick"&gt;
      Drop files &lt;b&gt;here&lt;/b&gt; or &lt;b&gt;click&lt;/b&gt; to upload.&lt;br /&gt;
      &lt;span class="dz-note needsclick"&gt;
        (This is just a demo dropzone. Selected files are &lt;strong&gt;not&lt;/strong&gt; actually uploaded.)
      &lt;/span&gt;
    &lt;/div&gt;
  &lt;/form&gt;
&lt;/div&gt;</code></pre>
					</div>
					</td>
				</tr>
						
						
						
						
						
					</td>
				</tr>

						<div class="form-group row m-b-10">
							<label class="col-lg-3 text-lg-right col-form-label">Upload File</label>
								<div class="col-lg-9 col-xl-6">
									<input type="file" name="gambar" class="form-control">	
									
								</div>
						</div>
						
						
				
			
				<tr>
					<td></td><td colspan="2"> 
						<input type="submit" name="submit" value="simpan" class="btn btn-danger  btn-sm">
					</td>
				</tr>
			</table>	
			
			
			
		
	</form>
		<?php
			}
		?>
	</div>
	</div>