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

		editable: false,
		firstDay: 1,
		height: 480,
	});


	
});