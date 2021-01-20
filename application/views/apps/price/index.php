<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
    <?php if ($this->data['Admin']||$GP['price-add']): ?>
<a id="add" href="<?php echo base_url(); ?>admin/price/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Add new
</a>
    <?php endif;?>
</div>

<div style="padding-top: 10px" >
    <table class="table table-bordered datatable" id="price">
        <thead>
            <tr>
                <th>#</th>
                <th>Action</th>
                <th>Price</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>