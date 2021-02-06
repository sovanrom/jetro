$(function () {
	
    var $table = $('#type');
    var $modal = $('#my_modal');

    $('.quick-search').show();

    $('li.settings').addClass('opened active').find('ul').addClass('visible').find('li.types').addClass('active');

    var type;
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
            url: base_url + 'admin/type/all',
            type: 'POST',
            data: function(param){
                param.type = type;
            }
        },
        columns: [
            {data: 'id',visible:false},
            {data: 'actions',  width: '1%', orderable: false, searchable: false},
            {data: 'name'},
            {data: 'description', render: function (data, type, row) {
                    if (data == 1) {
                       return 'ទំហំ';
                    }
                    if (data == 3) {
                       return 'កម្រាស់';
                    }
                }
            }
        ],
        order: [[ 0, "desc" ]]
    });

    $(window).load(function() {
        type = $('.tap').data('type');
        $table.DataTable().ajax.reload();
    });

    $('.tap').on('click', function(event) {
        event.preventDefault();
        type = $(this).data('type');
        $table.DataTable().ajax.reload();
    });
   
    $table.closest('.dataTables_wrapper').find('select').select2({
        minimumResultsForSearch: -1
    });

    $modal.on('show.bs.modal', function() {
        $(this).find('input.icheck').iCheck({
            checkboxClass: 'icheckbox_square-blue'
        });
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

    $('.main-content').on('click', "a[rel='add']", function(event) {
        event.preventDefault();
        $.ajax({
            url: $(this).attr('href'),
            type: 'GET',
            dataType: 'html',
            success: function(html) {
                $modal.find('.modal-title').html('Add New');
                $modal.find('.modal-body').html(html);
                $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
                $modal.modal('show');
            }
        });
    });

    function createUpdate() {
        $.ajax({
            url: $('#form_type').attr('action'),
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_type')[0]),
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