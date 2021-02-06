<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/product/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Add new
</a>
</div>

<div style="padding-top: 10px" >
    <table class="table table-bordered datatable" id="product">
        <thead>
            <tr>
                <th>#</th>
                <th>Action</th>
                <th>Code</th>
                <th>Category</th>
                <th>ប្រភេទ</th>
                <th>កម្រាស់</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>