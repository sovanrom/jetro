$(function () {
	
    var $table = $('#history');
    var $modal = $('#my_modal');
    var $row ;

    $('.quick-search').show();

    $('li.history_managements').addClass('opened active').find('ul').addClass('visible').find('li.historys').addClass('active');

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
           $('.dataTables_filter').append($('#print').clone());
           $('.dataTables_filter').append($('#edit').clone());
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
            {data: 'id'},
            {data: 'name'},
            // {data: 'phone'},
            {data: 'date'},
            {data: 'total'},
            {data: 'rate'},
            {data: 'total_khmer'}
            // {data: 'is_paid'}   
        ],
        order: [[ 0, "desc" ]]
    });


    $table.closest('.dataTables_wrapper').find('select').select2({
        minimumResultsForSearch: -1
    });

    $modal.on('show.bs.modal', function() {

        $(this).find('#btnPrint').on('click', function(event) {
            event.preventDefault();
            Popup($('#invoice_print').html());
        });

        function Popup(data)
        {
            var divToPrint = $(this).find('#invoice_print');

            var newWin=window.open('','Print-Window');

            newWin.document.open();
            newWin.document.write('<html><head><title>Invoice</title><style>@page { size: A5; margin: 0;} h5 {font-size: 12px;} .pull-right { float: right;} </style>');
            newWin.document.write('<link rel="stylesheet" href="assets/css/neon-theme.css" type="text/css" />');
            newWin.document.write('<link rel="stylesheet" href="assets/js/datatables/responsive/css/datatables.responsive.css" type="text/css" />');
            newWin.document.write('<body onload="window.print()">'+data+'</body></html>');

            newWin.document.close();

            setTimeout(function(){newWin.close();},10);
            return true;
        }

        // $(this).find('select').select2({
        //     dropdownParent: $(this)
        // });

        // $(this).find('input[type=checkbox]').iCheck({
        //     checkboxClass: 'icheckbox_square-blue'
        // });
        
        // $(this).find('.datepicker').datetimepicker({
        //     format: 'dd-mm-yyyy',
        //     autoclose: true,
        //     todayBtn: true,
        //     minView: 2,
        //     defaultDate: null,
        //     container: $(this)
        // });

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
                        $modal.find('.modal-title').html('Print Invoice');
                        $modal.find('.modal-body').html(
                            '<center><a id="btnPrint"'+
                            'class="btn btn-default btn-icon icon-left hidden-print pull-right">'+
                            'Print Invoice<i class="entypo-print"></i></a></center><div id="invoice_print">'+invoice+'</div>'
                        );
                        $modal.find('#click_submit').html('<i class="fa fa-save"></i>&nbsp; Save');
                        $modal.modal('show');
                    }
                });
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