
	
	<div class="panel panel-inverse">	
		<div class="panel-body">
			<table id="data-table-buttons" class="table table-striped table-bordered table-td-valign-middle">
				<thead>
					<tr>
						<th>No.</th>
						<th></th>
						<th>NAMA</th>
						<th>NIP</th>
						<th>UNIT KERJA</th>
						<th>JABATAN</th>
						<th>LEVEL</th>
					</tr>
				</thead>
				<tbody>
						<?php 	$i=1; foreach ($record as $r)
							{
						?>
						<tr>
							<td><?php echo $i;?></td>
							<td width="1%" class="with-img">
								<img src="<?php echo base_url('assets/upload/image/'.$r->gambar) ?>" class="img-rounded height-30" />
							</td>
							<td><?php echo $r->nama;?></td>
							<td><?php echo $r->nip;?></td>
							<td> <?php echo $r->unit;?></td>
							<td><?php echo $r->jabatan_pegawai;?></td>
							<td><?php echo $r->nama_level ?></td>
						</tr>
						<?php $i++;}?>
					</tbody>
			</table>
					
		</div>
	</div>