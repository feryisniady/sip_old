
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
		
			<script src="<?php echo base_url() ?>scripts/fullcalendar/lib/jquery.min.js"></script>
			<link rel="stylesheet" href="<?php echo base_url() ?>scripts/fullcalendar/fullcalendar.min.css" />
			<script src="<?php echo base_url() ?>scripts/fullcalendar/lib/moment.min.js"></script>
			<script src="<?php echo base_url() ?>scripts/fullcalendar/fullcalendar.min.js"></script>
			<script src="<?php echo base_url() ?>scripts/fullcalendar/gcal.js"></script>
	
			<div id="calendar"></div>
	
	
	
	
	
		</div>
	</div>
	
	
	
	
	
	<script type="text/javascript">
	$(document).ready(function() {
		var date_last_clicked = null;
		$('#calendar').fullCalendar({
			displayEventTime: false,
			eventSources: [
			   {
			   events: function(start, end, timezone, callback) 
			   {
					$.ajax({
						url: '<?php echo base_url() ?>calendar/get_events',
						dataType: 'json',
						data: {
							// our hypothetical feed requires UNIX timestamps
							start: start.unix(),
							end: end.unix(),
							
						},
						success: function(msg) {
							var events = msg.events;
							callback(events);
						}
					});
				  } 
				},	 
			],
			
			//menampilkan field db deskripsi
			eventRender: function(event, element) { 
				element.find('.fc-title').append("&nbsp;" + event.sasaran); 
				
			},
			
			
			
		});
	});
</script>