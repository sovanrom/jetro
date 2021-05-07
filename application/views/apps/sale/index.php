<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
    .delete-wrape {
        position: relative;
    }
    .delete {
        display: block;
        text-decoration: none;
        position: absolute;
        font-weight: bold;
        padding: 0px 3px;
        border: 1px solid;
        top: -6px;
        left: -20px;
        font-family: Verdana;
        font-size: 12px;
    }

    #sale_detail th:nth-child(3){text-align: center;width: 150px;}
    #sale_detail th:nth-child(4){text-align: center;width: 100px;}
    #sale_detail th:nth-child(5){text-align: center;width: 60px;}
    #sale_detail th:nth-child(6){text-align: center;width: 100px;}
    #sale_detail th:nth-child(7){text-align: center;width: 60px;}
    #sale_detail th:nth-child(8){text-align: right;width: 80px;}


    .col-sm-10,.col-sm-11 {
        position: relative;
        min-height: 1px;
        padding-left: 1px;
        padding-right: 5px;
    }
    .form-control_new {
        display: block;
        width: 100%;
        height: 22px;
        padding: 3px 6px;
        font-size: 11px;
        line-height: 1.42857143;
        color: #555555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ebebeb;
        border-radius: 0px;
        -webkit-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
        -o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
        transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
    }
    .table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td {
        padding: 3px;
        line-height: 1.42857143;
        vertical-align: top;
        border-top: 1px solid #ebebeb;
    } 
</style>
<div class="wrapcontent">
<form role="form" class="form-horizontal " id="form_sale" action="<?php echo isset($sales)?  base_url().'admin/history/edit/'.$sales->id : base_url().'admin/sale/create' ; ?> " method="post">
<div class="container-fluid">
<div class="row">
    <div class="col-md-12">
        <div style="margin-bottom: 20px; padding:5px;">
        </div>
        <div class="col-md-6"> 
            <div class="form-group">
                <label for="name" class="col-md-3 control-label">ឈ្មោះអិតិថិជន</label>
                <div class="col-md-9">
                    <input type="text" autocomplete="off" name="name"  value="<?php echo isset($sales) ? $sales->name : ''; ?>" class="form-control_new" id="name">
                    <input type="hidden" name="cus_id" value="<?php echo isset($sales) ? $sales->cus_id : ''; ?>" >
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="phone" class="col-md-3 control-label">លេខទូរស័ព្ទ</label>
                <div class="col-md-9">
                    <input type="text" autocomplete="off" name="phone" value="<?php echo isset($sales) ? $sales->phone : ''; ?>" class="form-control_new" id="phone">
                    <input type="hidden" name="invoice_id" value="<?php echo isset($sales)? $sales->invoice_id : ''; ?>">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="address" class="col-md-3 control-label">អាសយដ្ឋាន</label>
                <div class="col-md-9"> 
                    <textarea name="address" class="form-control_new " id="address"><?php echo isset($sales)? $sales->address : '' ; ?></textarea>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="col-sm-10"></div>
            <div class="col-sm-2">
                <a class="btn btn-info verify" >Verify</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <input type="hidden" class="rate" name="rate" value="<?php echo $rate->rate;?>">
    <div class="col-md-12" style="margin-top: 30px;">
        <table class="table table-bordered" id="sale_detail">
            <thead>
                <tr>
                    <th style="width: 200px;">ឈ្មោះទំនិញ</th>
                    <th style="width: 50px;">តម្លៃជាឯកតា ($)</th>
                    <th style="width: 50px;">បណ្តោយ (ZN)</th>
                    <th style="width: 50px;">ចំនួនសន្លឹក (ZN)</th>
                    <th style="width: 50px;">ចំនួនសរុប</th>
                    <th style="width: 50px;">សរុប ($)</th>
                </tr>
                <tbody>
                    <?php if (isset($sales)): ?>
                        <?php foreach ($sale_details as $sale): ?>
                            <tr class="item-row">
                                <td class="item-name">
                                    <div class="delete-wrape">
                                        <a class="delete btn btn-danger" href="javascript:;" title="Remove row" style="margin-top:10px;">X</a>
                                        <input type="hidden" value="<?php echo $sale->id; ?>" name="id[]">
                                        <div class="col-sm-11">
                                            <input type="hidden" name="item_id[]" value="<?php echo $sale->product_id ?>"  class="item_id">
                                            <?php foreach ($items as $item) :?>
                                                <?php if  ($item->id == $sale->product_id):?>
                                                <input type="text" autocomplete="off" class="form-control_new item" readonly value="<?php echo $item->description;?>"  >
                                                <?php endif ?>
                                            <?php endforeach ?>
                                        </div>
                                            <i class="fa fa-bars moreItem fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                    </div>
                                </td>

                                <td>
                                    <input type="hidden" autocomplete="off" name="price[]"  class="form-control_new price"  style="text-align: center"
                                               value="<?php echo $sale->price ?>" >
                                    <input type="text" autocomplete="off" value="<?php echo $sale->price ?>"  class="form-control_new price_show" >

                                </td>
                                <td>
                                    <input type="number" name="width[]"  min="1" style="text-align: center" class="width form-control_new"value="<?php echo $sale->width; ?>"  >
                                </td>
                                <td>
                                        <input type="number" name="height[]" style="text-align: center"  min="1" class="height form-control_new"  value="<?php echo $sale->height
                                        ; ?>" >
                                </td>
                                <td>
                                    <input type="number" name="qty[]"  min="1" class="qty form-control_new" style="text-align: center" value="<?php echo $sale->qty; ?>" >
                                </td>
                                <td>
                                    <input type="text" autocomplete="off"  class="form-control_new total" name="total[]" value="<?php echo $sale->qty * $sale->price; ?>" style="text-align: right" readonly >
                                </td>
                                </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr class="item-row">
                            <td class="item-name">
                                <div class="delete-wrape">
                                    <a class="delete btn btn-danger" href="javascript:;" title="Remove row" style="margin-top:10px;">X</a>
                                    <div class="col-sm-11">
                                        <input type="hidden" name="item_id[]"  class="item_id">
                                        <input type="text" autocomplete="off" class="form-control_new item" readonly >
                                    </div>
                                        <i class="fa fa-bars moreItem fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                </div>
                            </td>
                            <td>
                                    <input type="hidden" autocomplete="off" name="price[]"  class="form-control_new price" >
                                    <input type="text" autocomplete="off" class="form-control_new price_show" >
                            </td>
            
                            <!-- for zn only -->
                            <td>
                                    <input type="number" name="width[]"  min="1" class="width form-control_new"  >
                            </td>
                            <td>
                                    <input type="number" name="height[]"  min="1" class="height form-control_new"  >
                            </td>
                            <!-- end zn -->
                             <td>
                                    <input type="number" name="qty[]"  min="1" class="qty form-control_new"  >
                            </td>
                            <td>
                                    <input type="hidden" autocomplete="off" class="form-control_new total" name="total[]" style="text-align: right" readonly>
                                     <input type="text" autocomplete="off" class="form-control_new total_show" style="text-align: right" readonly>
                            </td>
                        </tr>
                    <?php endif ?>

                    <tr id="hiderow"​ >
                      <td colspan="12">
                          <a id="addrow" href="javascript:;" title="Add more item" class="btn btn-info"> + </a>
                          <div class="col-sm-3 pull-right" style="margin-top: 10px;">
                              <div class="form-group" style="margin-right:-30px;">
                                  <label class="col-sm-7 control-label">Total ដុល្លារ :</label>
                                  <div class="col-sm-5">
                                        <input type="hidden" name="usd" id="total"  value="<?php echo (isset($sales)) ? $sales->total
                                         : ''; ?>">
                                        <input type="text" autocomplete="off"  class="form-control_new" id="subtotal_show" style="text-align: right"
                                        value="<?php echo (isset($sales)) ? number_format($sales->total,2).' $' : ''; ?>">
                                 </div>
                              </div>
                              <div class="form-group" style="margin-right:-30px;">
                                  <label class="col-sm-7 control-label">Total រៀល​ :</label>
                                  <div class="col-sm-5">
                                        <input type="hidden" name="khmer" id="khmer" value="<?php echo (isset($sales)) ? $sales->total_khmer : ''; ?>" >
                                      <input type="text" autocomplete="off"  class="form-control_new" id="khmer_show" style="text-align: right"
                                      value="<?php echo (isset($sales)) ? number_format($sales->total_khmer).' ៛' : ''; ?>">
                                 </div>
                              </div>
                          </div>
                      </td>
                    </tr>
                </tbody>
            </thead>
        </table>
    </div>
</div>
    <div class="row">
        <div class="form-group pull-right"​ style="padding-right: 30px;">
                <label for="status">ទូទាត់រួច</label>
                <input type="checkbox" id="status" name="is_paid" <?php echo isset($sales) ? $sales->is_paid == 1 ? 'checked': '' : ''; ?> class="icheck">
        </div>
    </div>
    <div class="row">
        <button id="click_submit" class="btn btn-info pull-right" style="margin-right: 15px;"><?php echo isset($sales)? 'Update':'Save'; ?></button>
    </div>
</div>
</div>
</form>
</div>

<script type="text/javascript">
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

        function validateForm(){
            var name = $('#name').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            if (name == "") {
                alert("សូមបំពេញឈ្មោះ");
                return 0;
            }
            if (phone == "") {
                alert("សូមបំពេញលេខទូរសព្ទ៍");
                return 0;
            }
            if (address == "") {
                alert("សូមបំពេញអាសយដ្ឋាន");
                return 0;
            }
            
            if(name != "" && phone !="" && address != "" ){
                return 1;
            }
        }

       $(this).on('click', '.verify', function(event) {
            event.preventDefault();
            var phone = $('#phone').val();
           $.ajax({
               url: base_url+'admin/sale/verify/'+phone,
               type: 'POST',
               dataType: 'json',
               success: function(response) {
                   console.log(response);
                   if (response == null) {
                    alert('This is new customer!');
                   }
                   if(response != null){
                        $('#name').val(response.name);
                        $('#phone').val(response.phone);
                        $('#address').text(response.address);
                        $('#cus_id').text(response.cus_id);
                   }
                }

           })
        });

        $modal.on('show.bs.modal', function() {
            $(this).find('input.icheck').iCheck({
                checkboxClass: 'icheckbox_square-blue'
            });
             $(this).find('#item').on('click', '.get', function(event) {
                event.preventDefault();
                $row.closest('tr').find('.item_id').val($(this).closest('tr').find('.item').data('id'));
                $row.closest('tr').find('.item').val($(this).closest('tr').find('.item').data('text'));
                $row.closest('tr').find('.price_show').val($(this).closest('tr').find('.item').data('price'));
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
            var validate = validateForm();
            if (validate == 1) {
                createUpdate();
            }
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
                        if (response.id != '0') {
                            $.ajax({
                                url: base_url+'admin/history/printInvoice/'+response.id,
                                type: 'GET',    
                                dataType: 'html',
                                success: function(html) {
                                    $('.wrapcontent').html('<div class="print" ><a id="btnPrint"class="btn btn-default btn-icon icon-left hidden-print pull-right">Print Invoice<i class="entypo-print"></i></a>'+html+'</div>');
                                }
                            });
                        }
                        if (response.id == '0') {
                            window.location.replace(base_url+'admin/history');
                        }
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

        $('#sale_detail').on('input', '.width', function(event) {
            event.preventDefault();
            $(this).closest('tr').find('.qty').val(($(this).val() * $(this).closest('tr').find('.height').val()));
            $(this).closest('tr').find('.qty').trigger('input');
        });

        $('#sale_detail').on('input', '.height', function(event) {
            event.preventDefault();
            $(this).closest('tr').find('.qty').val(($(this).val() * $(this).closest('tr').find('.width').val()));
            $(this).closest('tr').find('.qty').trigger('input');
        });

        $('#sale_detail').on('input', '.qty', function(event) {
            event.preventDefault();
           $(this).closest('tr').find('.total_show').val( ($(this).val() * $(this).closest('tr').find('.price').val()).toFixed(2));
           $(this).closest('tr').find('.total').val(($(this).val() * $(this).closest('tr').find('.price').val()).toFixed(2) );
           subTotal();
        });

         $('#sale_detail').on('input', '.price_show', function(event) {
            event.preventDefault();
            $(this).closest('tr').find('.price').val($(this).val());
            if ($(this).closest('tr').find('.qty').val()) {
                $(this).closest('tr').find('.total_show').val( ($(this).val() * $(this).closest('tr').find('.qty').val()).toFixed(2));
                $(this).closest('tr').find('.total').val(($(this).val() * $(this).closest('tr').find('.qty').val()).toFixed(2));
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
             $("#sale_detail > tbody > tr").find('#khmer').val((subtotal*$('.rate').val()) + ' ៛');
             $("#sale_detail > tbody > tr").find('#subtotal_show').val(subtotal.toFixed(2)+ ' $');
             $("#sale_detail > tbody > tr").find('#total').val(subtotal.toFixed(2));
         }

    });
</script>