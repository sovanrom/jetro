<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/rate/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Create Rate
</a>
</div>

<div style="padding-top: 10px" >
<table class="table table-bordered datatable" id="rate">
    <thead>
        <tr>
            <th>#</th>
            <th>Action</th>
            <th>Currency</th>
            <th>Rate</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>