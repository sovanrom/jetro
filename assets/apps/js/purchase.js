$(function () {
	$(document).ready(function() {
    var $table = $('#purchase');
    var $modal = $('#my_modal');

    $('.quick-search').show();

    $('li.stationarys').addClass('opened active').find('ul').addClass('visible').find('li.purchases').addClass('active');


    $table.DataTable({
        LengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        autoWidth: false,
        responsive: false,
        processing: true,
        serverSide: true,
        info:     false,
        bLengthChange: false,
        ordering: false,
        fnInitComplete: function(){
           $('.dataTables_filter').append($('#add').clone());
         },
        ajax: {
            url: base_url + 'admin/purchase/all',
            type: 'POST'
        },
        columns: [
            {data: 'id',visible:false},
            {data: 'actions',  width: '7%', orderingable: false, searchable: false},
            {data: 'id'},
            {data: 'post_date',render: function (data, type, row) {
                return "<center>"+data+"</center>";
            }},
            {data: 'qty',render: function (data, type, row) {
                return "<center>"+data+"</center>";
            }},
            {data: 'grand',render: function (data, type, row) {
                return "<center>"+data+" $</center>";
            }},
            {data: 'user',
                render: function (data, type, row) {
                    return data;
                }
            },
            {data: 'comment', 
                render: function (data, type, row) {
                    return data;
                }
            },
            {data: 'status',
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol){
                    if (oData.status == 1) $(nTd).html('<center>Open</center>');
                    if (oData.status == 2) $(nTd).html('<center>Done</center>');
                    if (oData.status == 3) $(nTd).html('<center>Processing</center>');
                    if (oData.status == 4) $(nTd).html('<center>Cancel</center>');
                }
            }
        ],
        order: [[ 0, "desc" ]]
    });

    $table.closest('.dataTables_wrapper').find('select').select2({
        minimumResultsForSearch: -1
    });

    $table.on('click', '.edit', function(e) {
        e.preventDefault();
         window.location.replace ($(this).attr('href'));
    });

    $('.main-content').on('click', "a[rel='add']", function(event) {
        event.preventDefault();
         window.location.replace($(this).attr('href'));
    });

    });
});