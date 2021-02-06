<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="form-group">
    <label for="pref" class="col-sm-2 control-label">Pref</label>
    <div class="col-sm-9">
    	<input type="text" name="pref" value="<?php echo isset($customer) ? $customer->pref : ''; ?>" class="form-control" id="pref">
    </div>
</div>

<div class="form-group">
    <label for="name" class="col-sm-2 control-label">Name</label>
    <div class="col-sm-9">
        <input type="text" name="name" value="<?php echo isset($customer) ? $customer->name : ''; ?>" class="form-control" id="name">
    </div>
</div>

<div class="form-group">
    <label for="description" class="col-sm-2 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" rows="3" class="form-control" id="description"><?php echo isset($customer) ? $customer->description : ''; ?></textarea>
    </div>
</div>


<div class="form-group">
    <div class="col-sm-2"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($customer) ? $customer->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>

