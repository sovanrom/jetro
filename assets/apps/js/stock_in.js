$(function () {
	
    var $table = $('#stock_in');
    var $modal = $('#my_modal');

    $('.quick-search').show();

    $('li.stationarys').addClass('opened active').find('ul').addClass('visible').find('li.stock_in').addClass('active');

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
           $('.dataTables_filter').append($('#minus').clone());
           $('.dataTables_filter').append($('#print').clone());
         },
        ajax: {
            url: base_url + 'admin/stock_in/all',
            type: 'POST'
        },
        columns: [
            {data: 'id',visible:false},
            {data: 'actions',  width: '1%', orderable: false, searchable: false},
            {data: 'product_id'},
            {data: 'product_description'},
            // {data: 'price_in',render: function (data, type, row) {
            //     return "<center>"+data+" $</center>";
            // }},
            {data: 'price_out',render: function (data, type, row) {
                return "<center>"+data+" $</center>";
            }},
            // {data: 'qty'},
            {data: 'company_id'}   
        ],
        order: [[ 0, "desc" ]]
    });


    $table.closest('.dataTables_wrapper').find('select').select2({
        minimumResultsForSearch: -1
    });

    $modal.on('show.bs.modal', function() {
        $(this).find('input.icheck').iCheck({
            checkboxClass: 'icheckbox_square-blue'
        });
        // $(this).find('input[name="product_id"]').select2({
        //     minimumInputLength: 2,
        //     ajax: {
        //         url: base_url + 'admin/product/select2',
        //         type: 'POST',
        //         dataType: 'json',
        //         quietMillis: 250,
        //         data: function (term) {
        //             return {
        //                 search: term
        //             };
        //         },
        //         results: function (data, page) {
        //             return {
        //                 results: data.items
        //             };
        //         },
        //         cache: false
        //     }
        // });
        // if ($(this).find('#product_id').data('id')!==0) {
        //     $(this).find('input[name="product_id"]').select2("data", {id: $(this).find('#product_id').data('id'), text: $(this).find('#product_id').data('text')});
        // }
    });

    $table.on('click', '.edit', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('href'),
            type: 'GET',
            dataType: 'html',
            success: function(html) {
                $modal.find('.modal-title').html('Update');
                $modal.find('.modal-body').html(html);
                $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Update');
                $modal.modal('show');
            }
        });
    });

    $('.main-content').on('click', "a[rel='minus']", function(event) {
        event.preventDefault();
        $.ajax({
            url: $(this).attr('href'),
            type: 'GET',
            dataType: 'html',
            success: function(html) {
                $modal.find('.modal-title').html('Stock Out');
                $modal.find('.modal-body').html(html);
                $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
                $modal.modal('show');
            }
        });
    });

    $('.main-content').on('click', "a[rel='add']", function(event) {
        event.preventDefault();
        $.ajax({
            url: $(this).attr('href'),
            type: 'GET',
            dataType: 'html',
            success: function(html) {
                $modal.find('.modal-title').html('Stock In');
                $modal.find('.modal-body').html(html);
                $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
                $modal.modal('show');
            }
        });
    });


    $('.main-content').on('click', "a[rel='print']", function(event) {
        event.preventDefault();
        alert('មិនទាន់ធ្វើទេ');
        // $.ajax({
        //     url: $(this).attr('href'),
        //     type: 'GET',
        //     dataType: 'html',
        //     success: function(html) {
        //         $modal.find('.modal-title').html('Stock In');
        //         $modal.find('.modal-body').html(html);
        //         $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
        //         $modal.modal('show');
        //     }
        // });
    });

    function createUpdate() {
        $.ajax({
            url: $('#form_stock_in').attr('action'),
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_stock_in')[0]),
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.status == '1'){
                    $modal.modal('hide');
                    $table.DataTable().ajax.reload();
                }
            }
        });

    }

    $modal.on('click', '#click_submit', function(event) {
        event.preventDefault();
        createUpdate();
    });
    
});