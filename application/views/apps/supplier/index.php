<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/supplier/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Add new
</a>
</div>

<div style="padding-top: 10px" >
<table class="table table-bordered datatable" id="supplier">
    <thead>
        <tr>
            <th>#</th>
            <th>Action</th>
            <th>Company Name</th>
            <th>Phone1</th>
            <th>Phone2</th>
            <th>E-mail</th>
            <th>Address</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>