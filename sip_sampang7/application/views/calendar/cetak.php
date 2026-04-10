<body onLoad="window.print()">
	
	<div class="panel panel-inverse">
		
		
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
				element.find('.fc-title').append("&nbsp;" + event.description); 
				
			},
			
		});
	});
</script>