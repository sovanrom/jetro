<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="edit" href="<?php echo base_url(); ?>admin/history/create" rel='view' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-pencil"></i> Edit
</a>
<a id="print" href="<?php echo base_url(); ?>admin/history/print/" rel='print' class="btn btn-primary pull-right" style="margin-left: 20px;">
    <i class="entypo-print"></i> Print Stock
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
                <th>តម្លៃសរុប</th>
                <th>អត្រាលុយ</th>
                <th>សរុបលុយរៀល</th>
                <th>ការទូទាត់</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>