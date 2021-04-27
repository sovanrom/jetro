$(function() {

	var $modal = $('#my_modal');
	var $table = $('#search');

	$('.quick-search').show();
    $('li.dashboard').addClass('active');


    $('#notice_calendar').fullCalendar({

		header: {
			left: 'title',
			right: 'today prev,next'
		},
s
		editable: false,
		firstDay: 1,
		height: 480,

		events: function (start, end, callback) {
			$.ajax({
				url: base_url + 'admin/dashboard/get_unpaid',
				type: 'POST',
				dataType: 'json',
				data: {
					start: moment(start).format('YYYY-MM-DD HH:mm'),
					end: moment(end).format('YYYY-MM-DD HH:mm')
				},
				success: function(response) {
					callback(response.stayings);
				}
			});
		},

		eventRender: function(event, element, view) {
			(event.allDay) ? event.allDay = true : event.allDay = false;
			element.bind('dblclick', function() {
				$.ajax({
					url: base_url+'admin/payment_transaction/create/'+event.id,
					type: 'GET',
					dataType: 'html',
					success: function(html) {
						$modal.find('.modal-title').html('Room Payment');
						$modal.find('.modal-body').html(html);
						$modal.modal('show');
					}
				});
			});
		}
	});

});