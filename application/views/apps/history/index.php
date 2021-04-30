<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="edit" href="<?php echo base_url(); ?>admin/history/edit/" rel='edit' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-pencil"></i> Edit
</a>
<a id="print" href="<?php echo base_url(); ?>admin/history/printInvoice/" rel='print' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-print"></i> Print Invoice
</a>
<a id="payment" href="<?php echo base_url(); ?>admin/history/payment/" rel='payment' class="btn btn-info pull-right" style="margin-left: 20px;">
    Make Payment
</a>
</div>
<div style="padding-top: 10px" >
    <table class="table table-bordered datatable" id="history">
        <thead>
            <tr>
                <th>#</th>
                <th>#</th>
                <th>លេខវិក័យប័ត្រ</th>
                <th>ឈ្នោះអតិថិជន</th>
                <th>លេខទូរស័ព្ទ</th>
                <th>អាសយដ្ឋាន</th>
                <th>តម្លៃសរុប $</th>
                <th>តម្លៃសរុប​ ៛</th>
                <th>កាលបរិច្ឆេទ</th>
                <th>ការទូទាត់</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>