$(function () {
	
    var $table = $('#sale');
    var $modal = $('#my_modal');
    var $row ;

    $('.quick-search').show();

    $('li.sale_managements').addClass('opened active').find('ul').addClass('visible').find('li.sales').addClass('active');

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
            url: base_url + 'admin/sale/all',
            type: 'POST'
        },
        columns: [
            {data: 'id',visible:false},
            {data: 'actions',  width: '1%', orderable: false, searchable: false},
            {data: 'code'},
            {data: 'category_id'},
            {data: 'type_id'},
            {data: 'diamension_id'},
            {data: 'description'}   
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
         $(this).find('#item').on('click', '.get', function(event) {
            event.preventDefault();
            $row.closest('tr').find('.item_id').val($(this).closest('tr').find('.item').data('id'));
            $row.closest('tr').find('.item').val($(this).closest('tr').find('.item').data('text'));
            $row.closest('tr').find('.price_show').val($(this).closest('tr').find('.item').data('price').toFixed(2)+'  $');
            $row.closest('tr').find('.price').val($(this).closest('tr').find('.item').data('price'));
            $row.closest('tr').find('.item_id').trigger('input');
            $modal.modal('toggle');
        });
    });

    $('#form_sale').on('click', '.moreItem', function(event) {
        event.preventDefault();
        $row = $(this);
        $.ajax({
            url: base_url+'admin/sale/productPopup',
            type: 'GET',
            dataType: 'html',
            success: function(html) {
                $modal.find('.modal-title').html('ជ្រើសទំនិញ');
                $modal.find('.modal-body').html(html);
                $modal.find('.modal-footer').hide();
                $modal.modal('show');
            }
        });
    });

    $modal.on('show.bs.modal', function() {
        $(this).find('#item').DataTable({
            LengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            autoWidth: false,
            responsive: false,
            processing: true,
            serverSide: true,
            info:     false,
            bLengthChange: false,
            ordering: false,
            ajax: {
                url: base_url + 'admin/sale/getProduct',
                type: 'POST'
            },
            columns: [
               {data: 'product_id'},
               {data: 'product_description',
                fnCreatedCell: function(nTd, sData, oData, iRow, iCol){
                    $(nTd).html('<input type="hidden" class="item" data-id='+oData.id+' data-price='+oData.price_out+' data-text='+oData.product_description+'    />'+oData.product_description);
                }
               },
               {data: 'price_in',render: function (data, type, row) {
                   return "<center>"+data+" $</center>";
               }},
               {data: 'price_out',render: function (data, type, row) {
                   return "<center>"+data+" $</center>";
               }},
               {data: 'qty'},
               {data: 'company_id'},   
               {data: 'id', width:'1%', searchable: false,
                    fnCreatedCell: function(nTd, sData, oData, iRow, iCol){
                        $(nTd).html('<button class="btn btn-info get">Get</button>');
                    }
                }
            ],
            order: [[ 0, "desc" ]]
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

    $(this).on('click', '#click_submit', function(event) {
        event.preventDefault();
        /* Act on the event */
        createUpdate();
    });

    function createUpdate() {
        $.ajax({
            url: $('#form_sale').attr('action'),
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_sale')[0]),
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.status == '1'){
                    window.location.replace(base_url+'admin/history');
                }
            }
        });
    }

    ($('#sale_detail').find('.delete').length < 2) ? $('.delete').hide() : '';

    $('#sale_detail').find('#addrow').on('click', function(event) {
        event.preventDefault();
        var cloned = $('#sale_detail').find('tbody tr:first').clone();
        cloned.find('select').val('').trigger('change');
        cloned.find('input').val('');
        cloned.find('textarea').val('');
        $(".item-row:last").after(cloned);
        ($(".delete").length > 0) ? $(".delete").show() : '';
    });

    $('#sale_detail').on('click', '.delete', function(event) {
        event.preventDefault();
        $(this).parents('.item-row').remove();
        ($(".delete").length < 2) ? $(".delete").hide() : '';
    });
    $('#sale_detail').on('input', '.qty', function(event) {
        event.preventDefault();
       $(this).closest('tr').find('.total_show').val( ($(this).val() * $(this).closest('tr').find('.price').val()).toFixed(2)+ ' $');
       $(this).closest('tr').find('.total').val($(this).val() * $(this).closest('tr').find('.price').val());
       subTotal();
    });
     $('#sale_detail').on('input', '.price_show', function(event) {
        event.preventDefault();
        $(this).closest('tr').find('.price').val($(this).val().split('.'));
        if ($(this).closest('tr').find('.qty').val()) {
            $(this).closest('tr').find('.total_show').val( ($(this).val() * $(this).closest('tr').find('.qty').val()).toFixed(2)+ ' $');
            $(this).closest('tr').find('.total').val($(this).val() * $(this).closest('tr').find('.qty').val());
            subTotal();
        }
    });

    $(this).find('input.icheck').iCheck({
            checkboxClass: 'icheckbox_square-blue'
    });

     function subTotal() {
         var subtotal = 0;
          $("#sale_detail > tbody > tr").each(function () {
             var $total = $(this).find('.total').val();
             (isNaN($total)==true)? $total = 0 : $total = $total ;
             subtotal += parseFloat($total);
         });
         $("#sale_detail > tbody > tr").find('#khmer').val((subtotal*$('.rate').val()));
         $("#sale_detail > tbody > tr").find('#subtotal_show').val(subtotal.toFixed(2)+ ' $');
         $("#sale_detail > tbody > tr").find('#subtotal').val(subtotal);
         // $("#sale_detail > tbody > tr").find('#paid_amount').val((subtotal - $("#sale_detail > tbody > tr").find('#vat').val()).toFixed(2)+ ' $');
     }

});