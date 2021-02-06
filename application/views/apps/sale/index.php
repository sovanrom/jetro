<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/sale/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Add new
</a>
</div>

<!-- <div class="container">
    <ul class="nav nav-tabs bordered">
        <li class="active tap" data-type="1" data-toggle="tab">
            <a href="#sale" data-toggle="tab">
               Sale 
            </a></li>
        <li class="tap" data-type="3">
            <a href="#history" data-toggle="tab">
               History
            </a></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane box active" id="list">
            <div style="padding-top: 10px" >
                <table class="table table-bordered datatable" id="sale">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Name</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div> -->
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

    #purchase_detail th:nth-child(3){text-align: center;width: 150px;}
    #purchase_detail th:nth-child(4){text-align: center;width: 100px;}
    #purchase_detail th:nth-child(5){text-align: center;width: 60px;}
    #purchase_detail th:nth-child(6){text-align: center;width: 100px;}
    #purchase_detail th:nth-child(7){text-align: center;width: 60px;}
    #purchase_detail th:nth-child(8){text-align: right;width: 80px;}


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

<div class="row">
    <div class="col-md-12">
        <div class="modal-header" style="margin-bottom: 20px; padding:5px;">
            <h5><strong>Requestor Info</strong></h5>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-sm-3">Requestor</label>
                <div class="col-sm-8 search">
                    <select name="user_id" class="form-control_new">
                        <?php foreach ($users as $user) :?>
                            <option <?php echo (isset($purchase)) ? ($purchase->user_id == $user->id) ? 'selected' : '' : ''; ?> value="<?php echo $user->id; ?>">
                                <?php echo $user->full_name; ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Requestor Name</label>
                <div class="col-sm-8">
                    <input type="text" readonly  class="form-control_new" autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Post Date</label>
                <div class="col-sm-8">
                    <input type="text" name="post_date" id="post_date"  class="form-control_new datepicker" value="<?php echo (isset($purchase)) ? $purchase->post_date : date('Y-m-d'); ?>" autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Valid Until</label>
                <div class="col-sm-8">
                    <input type="text" name="valid_until"  class="form-control_new datepicker" value="<?php echo (isset($purchase)) ? $purchase->valid_until : ''; ?>" autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Document Date</label>
                <div class="col-sm-8">
                    <input type="text" name="doc_date" value="<?php echo (isset($purchase)) ? $purchase->document_date : ''; ?>" class="form-control_new datepicker" autocomplete="off">
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="col-sm-3 " for="name">Required Date</label>
                <div class="col-sm-8">
                    <input type="text" name="required_date"  class="form-control_new datepicker" value="<?php echo (isset($purchase)) ? $purchase->required_date : ''; ?>" autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Non Budget</label>
                <div class="col-sm-8">
                    <input type="checkbox" name="non_budget" autocomplete="off" <?php echo isset($purchase)? ($purchase->non_budget == 1)? 'checked':'':''; ?>>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="name">Status</label>
                <div class="col-sm-8">
                    <select name="status" class="form-control_new">
                        <option value="1" <?php echo isset($purchase)? ($purchase->status == '1')? 'selected':'':''; ?>>Open</option>
                        <option value="2" <?php echo isset($purchase)? ($purchase->status == '2')? 'selected':'':''; ?>>Done</option>
                        <option value="3" <?php echo isset($purchase)? ($purchase->status == '3')? 'selected':'':''; ?>>Processing</option>
                        <option value="4" <?php echo isset($purchase)? ($purchase->status == '4')? 'selected':'':''; ?>>Cancel</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 " for="comment">Comment</label>
                <div class="col-sm-8">
                    <textarea name="comment" class="form-control_new" style="height: 42px;"><?php echo (isset($purchase)) ? $purchase->comment : ''; ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <ul class="nav nav-tabs bordered">
            <li class="active">
                <a href="#item" data-toggle="tab">
                    <span class="hidden-xs">Items</span>
                </a>
            </li>
            <li>
                <a href="#document" data-toggle="tab">
                    <span class="hidden-xs">Document</span>
                </a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="item">
                <table class="table table-bordered" id="purchase_detail">
                    <thead>
                        <tr>
                            <th>Item / service</th>
                           <!--  <th>Description</th> -->
                            <th>Free Text</th>
                            <th>Vendor</th>
                            <th>Required Date</th>
                            <th>QTY</th>
                            <th>Info.Price</th>
                            <th>Disc %</th>
                            <th>Total</th>
                        </tr>
                        <tbody>
                            <?php if (isset($details)): ?>
                                <?php foreach ($details as $detail): ?>
                                    <tr class="item-row">
                                        <td class="item-name">
                                            <div class="delete-wrape">
                                                <a class="delete btn btn-danger" href="javascript:;" title="Remove row" style="margin-top:10px;">X</a>
                                                <input type="hidden" value="<?php echo $detail->id; ?>" name="id[]">
                                                <div class="col-sm-11">
                                                    <input type="hidden" name="item_id[]" value="<?php echo $detail->item_id ?>"  class="item_id">
                                                    <?php foreach ($items as $item) :?>
                                                        <?php if  ($item->id == $detail->item_id):?>
                                                        <input type="text" class="form-control_new item" readonly value="<?php echo $item->latin;?>"  >
                                                        <?php endif ?>
                                                    <?php endforeach ?>
                                                </div>
                                                    <i class="fa fa-bars moreItem fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                            </div>

                                        </td>
                                    <td>
                                        <input type="text" name="free_text[]"  class="form-control_new free_text" value="<?php echo $detail->free_text; ?>"/>
                                    </td>
                                    <td>
                                        <div class="col-sm-11">
                                            <input type="hidden" name="vendor_id[]" value="<?php echo $detail->vendor_id ?>" <?php echo ($detail->vendor_id == '')? 'disabled': ''; ?>  class="vendor_id">
                                            <?php if ($detail->vendor_id == '') :?>
                                                <input type="text" class="form-control_new vendor" readonly >
                                            <?php endif ?>
                                            <?php if ($detail->vendor_id !== '') :?>
                                            <?php foreach ($vendors as $vendor) :?>
                                                <?php if  ($vendor->id == $detail->vendor_id):?>
                                                <input type="text" class="form-control_new vendor" readonly value="<?php echo $vendor->company_name;?>"  >
                                                <?php endif ?>
                                            <?php endforeach ?>
                                            <?php endif ?>
                                        </div>
                                            <i class="fa fa-bars fa-1x btnvendor moreVendor" style="color:#0099ff; margin-top: 5px;"></i>
                                    </td>
                                    <td>
                                        <input type="text" name="due_date[]" value="<?php echo $detail->due_date; ?>" style="text-align: center" class="form-control_new datepicker due_date">
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]"  min="1" class="qty form-control_new" style="text-align: center" value="<?php echo $detail->quantity; ?>" >
                                    </td>
                                    <td>
                                        <div class="col-sm-10">
                                            <input type="text" name="price[]"  class="form-control_new price" readonly style="text-align: center"
                                                   value="<?php echo number_format($detail->price,2) ?>" >
                                        </div>
                                            <i class="fa fa-bars morePrice fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                    </td>
                                    <td>
                                        <input type="number" name="disc[]" min="1" class="form-control_new dis" style="text-align: center" <?php echo ($detail->vendor_id == '')? 'disabled': ''; ?>
                                         value="<?php echo $detail->disc; ?>"  >
                                    </td>
                                    <td>
                                        <input type="text"  class="form-control_new total" name="total[]" value="<?php echo number_format($detail->total,2); ?>" style="text-align: right" readonly >
                                    </td>
                                    </tr>
                                    <input type="hidden" name="created_at" value="<?php echo  $detail->created_at; ?>">
                                    <input type="hidden" name="created_by" value="<?php echo  $detail->created_by; ?>">
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr class="item-row">
                                    <td class="item-name">
                                        <div class="delete-wrape">
                                            <a class="delete btn btn-danger" href="javascript:;" title="Remove row" style="margin-top:10px;">X</a>
                                            <div class="col-sm-11">
                                                <input type="hidden" name="item_id[]"  class="item_id">
                                                <input type="text" class="form-control_new item" readonly >
                                            </div>
                                                <i class="fa fa-bars moreItem fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="free_text[]"  class="form-control_new free_text" />
                                    </td>
                                    <td>
                                         <div class="col-sm-11">
                                                <input type="hidden" name="vendor_id[]"  class="vendor_id">
                                                <input type="text" class="form-control_new vendor" readonly >
                                        </div>
                                                <i class="fa fa-bars moreVendor btnvendor fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                    </td>
                                    <td>
                                        <input type="text" name="due_date[]"  class="form-control_new datepicker due_date">
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]"  min="1" class="qty form-control_new"  >
                                    </td>
                                    <td>
                                        <div class="col-sm-10">
                                            <input type="text" name="price[]" readonly  class="form-control_new price" >
                                        </div>
                                            <i class="fa fa-bars morePrice fa-1x" style="color:#0099ff; margin-top: 5px;"></i>
                                    </td>
                                    <td>
                                        <input type="text" name="disc[]" min="1" class="form-control_new dis"  >
                                    </td>
                                    <td>
                                        <input type="text" class="form-control_new total" name="total[]" style="text-align: right" readonly>
                                    </td>
                                </tr>
                            <?php endif ?>

                            <tr id="hiderow">
                              <td colspan="12">
                                  <a id="addrow" href="javascript:;" title="Add more item" class="btn btn-info"> + </a>
                                  <div class="col-sm-3 pull-right">
                                      <div class="form-group" style="margin-right:-30px;">
                                          <label class="col-sm-7 control-label">Sub Total:</label>
                                          <div class="col-sm-5">
                                              <input type="text"  class="form-control_new" id="subtotal" name="subtotal" style="text-align: right"
                                              value="<?php echo (isset($purchase)) ? $purchase->subtotal : ''; ?>">
                                         </div>
                                      </div>
                                      <div class="form-group" style="margin-right:-30px;">
                                          <label class="col-sm-7 control-label">VAT:</label>
                                          <div class="col-sm-5">
                                              <input type="text"  class="form-control_new" id="vat" name="vat" style="text-align: right"
                                              value="<?php echo (isset($purchase)) ? $purchase->vat : '0'; ?>">
                                         </div>
                                      </div>
                                      <div class="form-group" style="margin-right:-30px;">
                                          <label class="col-sm-7 control-label">Grand:</label>
                                          <div class="col-sm-5">
                                              <input type="text"  class="form-control_new" id="grand" name="grand" style="text-align: right"
                                              value="<?php echo (isset($purchase)) ? $purchase->grand : ''; ?>">
                                         </div>
                                      </div>
                                  </div>
                              </td>
                            </tr>
                        </tbody>
                    </thead>
                </table>
            </div>
            <div class="tab-pane" id="document">
                
                        <div class="form-group">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-8">
                            <?php if (isset($purchase) && !empty($purchase->file)): ?>
                                <img id="show_file" src="<?php echo base_url(); ?>uploads/purchases/<?php echo $purchase->file; ?>"/>
                            <?php else: ?>
                                <img id="show_file" style="display: none;" />
                            <?php endif ?>
                            </div>
                        </div>
                    
                        <div class="form-group">
                            <div class="col-sm-3"></div>
                            <div class="col-sm-9">
                            <div class="input-group">
                                <input type="file" name='file' autocomplete="off" id="file" class="form-control_new">
                                <input type="hidden" name='file_name' value="<?php echo (isset($purchase)) ? $purchase->file : ''; ?>">
                            </div>
                            <span class="help-block error-message"></span>
                            </div>
                        </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <button id="click_submit" class="btn btn-info pull-right" style="margin-right: 15px;"><?php echo isset($detail)? 'Save P.R':'Submit P.R'; ?></button>
    <button id="click_copy" type="button" class="btn btn-info pull-right" style="margin-right: 15px;"><?php echo isset($detail)? 'Copy To':''; ?>
        <i class="fa fa-caret-down fa-1x" style="color:#ffffff;"></i>

    </button>
</div>
