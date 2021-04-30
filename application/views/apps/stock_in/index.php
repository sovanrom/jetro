<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/stock_in/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Stock In
</a>
<!-- <a id="minus" href="<?php echo base_url(); ?>admin/stock_in/stockout" rel='minus' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-minus-circled"></i> Stock Out
</a> -->
<a id="print" href="<?php echo base_url(); ?>admin/stock_in/print" rel='print' class="btn btn-primary pull-right" style="margin-left: 20px;">
    <i class="entypo-print"></i> Print Stock
</a>
</div>

<div style="padding-top: 10px" >
    <table class="table table-bordered datatable" id="stock_in">
        <thead>
            <tr>
                <th>#</th>
                <th>Action</th>
                <th>Code</th>
                <th>Category</th>
                <!-- <th>តម្លៃទិញចូល</th> -->
                <th>តម្លៃលក់ចេញ</th>
                <!-- <th>QTY</th> -->
                <th>ក្រុមហ៊ុន</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>