$(function () {
	
    var $table = $('#history');
    var $modal = $('#my_modal');
    var $row ;

    $('.quick-search').show();

    $('li.sale_managements').addClass('opened active').find('ul').addClass('visible').find('li.historys').addClass('active');

    $table.DataTable({
        LengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        autoWidth: false,
        responsive: false,
        processing: true,
        serverSide: true,
        info:     false,
        bLengthChange: false,
        // ordering: false,
        fnInitComplete: function(){
           $('.dataTables_filter').append($('#print').clone());
           $('.dataTables_filter').append($('#edit').clone());
           $('.dataTables_filter').append($('#payment').clone());
        },
        ajax: {
            url: base_url + 'admin/history/all',
            type: 'POST'
        },
        columns: [
            {data: 'id',visible:false},
            {data: 'id', 'className':'text-center', width:'1%',
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol){
                    $(nTd).html('<input type="checkbox" name="select" class="select" value="'+oData.id+'"/>');
                }
            },
            {data: 'invoice_id'},
            {data: 'name'},
            {data: 'phone'},    
            {data: 'address'},    
            {data: 'total',render: function (data, type, row) {
                return "<center>"+data+" $</center>";
            }},
            {data: 'total_khmer',render: function (data, type, row) {
                return "<center>"+data+" ៛</center>";
            }},
            {data: 'date'},
            {data: 'is_paid',render: function (data, type, row) {
                if (data == 0) {
                    return "<center><button class='btn btn-danger'>មិនទាន់ទូទាត់</button></center>";
                }
                if (data == 1) {
                    return "<center><button class='btn btn-success'>ទូទាត់រួច</button></center>";
                }
            }}   
        ],
        order: [[ 0, "desc" ]]
    });


    $table.closest('.dataTables_wrapper').find('select').select2({
        minimumResultsForSearch: -1
    });

    $modal.on('show.bs.modal', function() {

        $('.modal-footer').hide();

    });

    var selectedID = new Array();

    function selected() {
        selectedID = [];
         $table.find('tbody  > tr').each(function(index, tr) {
            var value = $(this).find("input[name='select']:checked").val();
            if (value) {
                selectedID.push(value);
            }
        });
    }

    $('.dataTables_filter').on('click',"a[rel='print']",  function(event) {
        event.preventDefault();
        var invoice="";
        selected();
        var url = $(this).attr('href');
        $.each(selectedID,function(index, val) {
                $.ajax({
                    url: url+val,
                    type: 'GET',    
                    dataType: 'html',
                    success: function(html) {
                        invoice = invoice.concat(html);
                        // $modal.find('.modal-title').html('Print Invoice');
                        // $modal.find('.modal-body').html(
                        //     '<center><a id="btnPrint"'+
                        //     'class="btn btn-default btn-icon icon-left hidden-print pull-right">'+
                        //     'Print Invoice<i class="entypo-print"></i></a></center><div id="invoice_print">'+invoice+'</div>'
                        // );
                        // $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
                        // $modal.modal('show');
                        $('#history_wrapper').html('<div class="print" ><a id="btnBack" class="btn btn-default  hidden-print btn-icon icon-left  pull-left">Back <i class="entypo-back"></i></a><a id="btnPrint"class="btn btn-default btn-icon icon-left hidden-print pull-right">Print Invoice<i class="entypo-print"></i></a>'+invoice+'</div>');
                    }
                });
        });
    });

    $('.dataTables_filter').on('click',"a[rel='payment']",  function(event) {
        event.preventDefault();
        selected();
         if (selectedID.length < 1) {
            alert('Please check at least one !!');
        }
        else{
            var invoice="";
            selected();
            var url = base_url+'admin/history/printInvoice/';
            $.each(selectedID,function(index, val) {
                    $.ajax({
                        url: url+val,
                        type: 'GET',    
                        dataType: 'html',
                        success: function(html) {
                            invoice = invoice.concat(html);
                        }
                    });
            });
            $.ajax({
                url: $(this).attr('href'),
                type: 'GET',    
                dataType: 'html',
                data: {data:selectedID},
                success: function(html) {
                    setTimeout(function(){ $('#history_wrapper').html('<div class="print" ><a id="btnBack" class="btn btn-default  hidden-print btn-icon icon-left  pull-left">Back <i class="entypo-back"></i></a><a id="btnPrint"class="btn btn-default btn-icon icon-left hidden-print pull-right">Print Invoice<i class="entypo-print"></i></a>'+html
                        +invoice+'</div>'); }, 500);
                }
            });
        }
    });


    $('.dataTables_filter').on('click',"a[rel='edit']", function(event) {
        event.preventDefault();
        selected();
        if (selectedID.length > 1) {
            alert('Please select only one to edit');
        }else if (selectedID.length < 1) {
            alert('Please select one to edit');
        }
        else{
            $.ajax({
                url: $(this).attr('href')+selectedID[0],
                type: 'POST',
                dataType: 'html',
                success: function(html) {
                    $('#history_wrapper').html(html)
                }
            })        
            
        }
    });


    function createUpdate() {
        $.ajax({
            url: $('#form_history').attr('action'),
            type: 'POST',
            dataType: 'json',
            data: new FormData($('#form_history')[0]),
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

});