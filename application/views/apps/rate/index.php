<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
    <?php if ($this->data['Admin']||$GP['rate-add']): ?>
<a id="add" href="<?php echo base_url(); ?>admin/rate/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Create Rate
</a>
    <?php endif;?>
</div>

<div style="padding-top: 10px" >
<table class="table table-bordered datatable" id="rate">
    <thead>
        <tr>
            <th>#</th>
            <th>Action</th>
            <th>Description</th>
            <th>Rate</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>