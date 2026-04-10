<button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Delete<?php echo $r->id_kegiatan ?>">
  <i class="fa fa-trash"></i> 
</button>
<div class="modal fade" id="Delete<?php echo $r->id_kegiatan ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Hapus Data Jenis Kegiatan</h4>
            </div>
            <div class="modal-body">
				<p class="alert alert-success">Yakin ingin menghapus Data Jenis Kegiatan ini ?</p>
            </div>
            <div class="modal-footer">
            	
                <a href="<?php echo base_url('admin/mst_kegiatan/delete/'.$r->id_kegiatan) ?>" class="btn btn-danger"><i class="fa fa-trash-o"></i> Ya, Hapus</a>
                
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
