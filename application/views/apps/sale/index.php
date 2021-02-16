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
<form role="form" class="form-horizontal " id="form_sale" action="<?php echo base_url(); ?>admin/sale/create" method="post">
<div class="container-fluid">
<div class="row">
    <div class="col-md-12">
        <div style="margin-bottom: 20px; padding:5px;">
        </div>
        <div class="col-md-6"> 
            <div class="form-group">
                <label for="name" class="col-md-3 control-label">ឈ្មោះអិតិថិជន</label>
                <div class="col-md-9">
                    <input type="text" autocomplete="off" name="name"  value="<?php echo isset($sale) ? $sale->name : ''; ?>" class="form-control_new" id="name">
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="phone" class="col-md-3 control-label">លេខទូរស័ព្ទ</label>
                <div class="col-md-9">
                    <input type="text" autocomplete="off" name="phone" value="<?php echo isset($sale) ? $sale->phone : ''; ?>" class="form-control_new" id="phone">
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" class="rate" name="rate" value="<?php echo $rate->rate;?>">
    <div class="col-md-12" style="margin-top: 30px;">
        <table class="table table-bordered" id="sale_detail">
            <thead>
                <tr>
                    <th>ឈ្មោះទំនិញ</th>
                    <th>តម្លៃជាឯកតា ($)</th>
                    <th>ចំនួន</th>
                    <th>សរុប ($)</th>
                </tr>
                <tbody>
                    <?php if (isset($sales)): ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr class="item-row">
                                <td class="item-name">
                                    <div class="delete-wrape">
                                        <a class="delete btn btn-danger" href="javascript:;" title="Remove row" style="margin-top:10px;">X</a>
                                        <input type="hidden" value="<?php echo $sale->id; ?>" name="id[]">
                                        <div class="col-sm-11">
                                            <input type="hidden" name="item_id[]" value="<?php echo $sale->item_id ?>"  class="item_id">
                                            <?php foreach ($items as $item) :?>
                                                <?php if  ($item->id == $sale->item_id):?>
                                                <input type="text" autocomplete="off" class="form-control_new item" readonly value="<?php echo $item->latin;?>"  >
                                                <?php endif ?>
                                            <?php endforeach ?>
                                        </div>
                                            <i class="fa fa-bars moreItem fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" autocomplete="off" name="price[]"  class="form-control_new price" readonly style="text-align: center"
                                               value="<?php echo number_format($sale->price,2) ?>" >
                                </td>
                                <td>
                                    <input type="number" name="qty[]"  min="1" class="qty form-control_new" style="text-align: center" value="<?php echo $sale->quantity; ?>" >
                                </td>
                                <td>
                                    <input type="text" autocomplete="off"  class="form-control_new total" name="total[]" value="<?php echo number_format($sale->total,2); ?>" style="text-align: right" readonly >
                                </td>
                                </tr>
                            <input type="hidden" name="created_at" value="<?php echo  $sale->created_at; ?>">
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
                                        <input type="hidden" name="usd" id="subtotal">
                                      <input type="text" autocomplete="off"  class="form-control_new" id="subtotal_show" style="text-align: right"
                                      value="<?php echo (isset($sale)) ? $sale->subtotal : ''; ?>">
                                 </div>
                              </div>
                              <div class="form-group" style="margin-right:-30px;">
                                  <label class="col-sm-7 control-label">Total រៀល​ :</label>
                                  <div class="col-sm-5">
                                      <input type="text" autocomplete="off"  class="form-control_new" id="khmer" name="khmer" style="text-align: right"
                                      value="<?php echo (isset($sale)) ? $sale->khmer : ''; ?>">
                                 </div>
                              </div>
                              <!-- <div class="form-group" style="margin-right:-30px;">
                                  <label class="col-sm-7 control-label">ទទួលប្រាក់:</label>
                                  <div class="col-sm-5">
                                      <input type="text" autocomplete="off"  class="form-control_new" id="paid_amount" name="paid_amount" style="text-align: right"
                                      value="<?php echo (isset($sale)) ? $sale->paid_amount : ''; ?>">
                                 </div>
                              </div>
                              <div class="form-group" style="margin-right:-30px;">
                                  <label class="col-sm-7 control-label">លុយអាប់:</label>
                                  <div class="col-sm-5">
                                      <input type="text" autocomplete="off"  class="form-control_new" id="payback_amount" name="payback_amount" style="text-align: right"
                                      value="<?php echo (isset($sale)) ? $sale->payback_amount : ''; ?>">
                                 </div>
                              </div> -->
                          </div>
                      </td>
                    </tr>
                </tbody>
            </thead>
        </table>
    </div>
    <div class="row">
        <div class="form-group pull-right"​ style="padding-right: 30px;">
                <label for="status">ទូទាត់រួច</label>
                <input type="checkbox" id="status" name="is_paid" <?php echo isset($sale) ? $sale->is_paid == 1 ? 'checked': '' : ''; ?> class="icheck">
            </div>
        </div>
    </div>
    <div class="row">
        <button id="click_submit" class="btn btn-info pull-right" style="margin-right: 15px;"><?php echo isset($sale)? 'Save':'Submit'; ?></button>
    </div>
</div>
</div>
</form>