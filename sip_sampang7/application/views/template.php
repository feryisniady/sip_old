<?php
if($this->session->userdata('id_pegawai')=='')
{
    redirect('auth/login');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Inspektorat | Kab. Sampang</title>
	<link rel="shortcut icon" href="<?php echo base_url()?>template/assets/img/logo.png">
	
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
	<meta content="" name="description">
	<meta content="" name="author">
	<link href="<?php echo base_url()?>template/assets/css/apple/app.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/ionicons/css/ionicons.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/jvectormap-next/jquery-jvectormap.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap3-wysihtml5-bower/dist/bootstrap3-wysihtml5.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css" rel="stylesheet">
	
	<link href="<?php echo base_url()?>assets/plugins/ion-rangeslider/css/ion.rangeSlider.min.css" rel="stylesheet">
	
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/@danielfarrell/bootstrap-combobox/css/bootstrap-combobox.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/tag-it/css/jquery.tagit.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/bootstrap-colorpalette/css/bootstrap-colorpalette.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker-fontawesome.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker-glyphicons.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/blueimp-gallery/css/blueimp-gallery.min.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/css/jquery.fileupload.css" rel="stylesheet">
	<link href="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/css/jquery.fileupload-ui.css" rel="stylesheet">
	<!-- ================== Profile ================== -->
	<link href="<?php echo base_url()?>template/assets/plugins/superbox/superbox.min.css" rel="stylesheet" />
	<link href="<?php echo base_url()?>template/assets/plugins/lity/dist/lity.min.css" rel="stylesheet" />
	
	
	<!-- ================== Kelender bawaan tempate ================== -->
	<link href="<?php echo base_url()?>template/assets/plugins/fullcalendar/dist/fullcalendar.print.css" rel="stylesheet" media='print' />
	<link href="<?php echo base_url()?>template/assets/plugins/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet" />
	
	
	<link href="<?php echo base_url()?>template/assets/plugins/dropzone/dist/min/dropzone.min.css" rel="stylesheet">

	<link href="<?php echo base_url()?>template/assets/select2-master/dist/css/select2.min.css" rel="stylesheet">
	
	<!-- ================== BEGIN PAGE LEVEL STYLE ================== -->
	
	
	
	

</head>
<body>
	<div id="page-loader" class="fade show"><span class="spinner"></span></div>
	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
		<div id="header" class="header navbar-default">
			<div class="navbar-header">
				<a href="" class="navbar-brand"><span class="navbar-logo">
				<img src="<?php echo base_url();?>template/assets/img/inspektorat-1.png" alt="" width="160"/></span>
				</a>
				<button type="button" class="navbar-toggle" data-click="sidebar-toggled">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
			</div>
			<ul class="nav navbar-nav navbar-left">
					
			</ul>
			<ul class="nav navbar-nav navbar-right">
					<li class="dropdown navbar-user">
						<a style="cursor:pointer;">
							<i class="fa-lg ion-ios-tv text-danger"></i>
							<span class="hidden-xs">Sistem Informasi Pengawasan</span>
						</a>
					</li>
					<li class="">
						<a href="<?php echo base_url();?>auth/logout" class="btn btn-default btn-xs m-r-5 m-b-5">
							<i class="fas fa-lg fa-fw m-r-10 fa-power-off"></i> 
							<span class="text-inverse">Sign Out</span>
						</a>
					</li>
			</ul>
		</div>
		<?php require_once('menu.php'); ?>
		<div class="sidebar-bg"></div>
			
		<!-- begin #content -->
		<div id="content" class="content">
			<?php echo $contents;?>
		</div>
		<!-- end #content -->
		
		
		<!-- begin scroll to top btn -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-primary btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
		<!-- end scroll to top btn -->
	</div>
	
	<script src="<?php echo base_url()?>template/assets/js/app.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/theme/apple.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/highlight.js/highlight.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/render.highlight.js"></script>
	
	<!-- DataTables -->
<script src="<?php echo base_url()?>template/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url()?>template/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
	
	<!-- echo base_url()?>template/assets/plugins/gritter/js/jquery.gritter.js" -->
	<script src="<?php echo base_url()?>template/assets/plugins/flot/jquery.flot.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/flot/jquery.flot.time.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/flot/jquery.flot.resize.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/flot/jquery.flot.pie.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jvectormap-next/jquery-jvectormap.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jvectormap-next/jquery-jvectormap-world-mill.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/dashboard.js"></script>
	
	<script src="<?php echo base_url()?>template/assets/plugins/jquery-migrate/dist/jquery-migrate.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/moment/min/moment.min.js"></script>
	
	<script src="<?php echo base_url()?>template/assets/plugins/ion-rangeslider/js/ion.rangeSlider.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jquery.maskedinput/src/jquery.maskedinput.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/pwstrength-bootstrap/dist/pwstrength-bootstrap.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/@danielfarrell/bootstrap-combobox/js/bootstrap-combobox.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/tag-it/js/tag-it.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/select2/dist/js/select2.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-show-password/dist/bootstrap-show-password.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap-colorpalette/js/bootstrap-colorpalette.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/clipboard/dist/clipboard.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/form-plugins.demo.js"></script>
		
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/table-manage-default.demo.js"></script>
	
	<!-- ================== BEGIN PAGE LEVEL STYLE ================== -->
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-bs4/css/buttons.bootstrap4.min.css"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons/js/buttons.colVis.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons/js/buttons.flash.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons/js/buttons.html5.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/datatables.net-buttons/js/buttons.print.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/pdfmake/build/pdfmake.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/pdfmake/build/vfs_fonts.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/jszip/dist/jszip.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/table-manage-buttons.demo.js"></script>
	
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/vendor/jquery.ui.widget.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-tmpl/js/tmpl.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-load-image/js/load-image.all.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-canvas-to-blob/js/canvas-to-blob.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-gallery/js/jquery.blueimp-gallery.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.iframe-transport.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-process.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-image.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-audio.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-video.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-validate.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/blueimp-file-upload/js/jquery.fileupload-ui.js"></script>
			
	<script src="<?php echo base_url()?>template/assets/plugins/moment/min/moment.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/fullcalendar/dist/fullcalendar.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/fullcalendar/dist/gcal.js"></script>
	
	
	<script src="<?php echo base_url()?>template/assets/plugins/ckeditor/ckeditor.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/bootstrap3-wysihtml5-bower/dist/bootstrap3-wysihtml5.all.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/form-wysiwyg.demo.js"></script>
	
	<script src=".<?php echo base_url()?>template/assets/plugins/dropzone/dist/min/dropzone.min.js"></script>
	
	
	<script src="<?php echo base_url()?>template/assets/plugins/parsleyjs/dist/parsley.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/superbox/jquery.superbox.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/plugins/lity/dist/lity.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/demo/profile.demo.js"></script>
	
	<script src="<?php echo base_url()?>template/assets/select2-master/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function () {
                $("#kota").select2({
                    placeholder: "Please Select"
                });

                $("#kota2").select2({
                    placeholder: "Please Select"
                });
            });
        </script>
	
	
	<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
	
	
</body>
</html>
