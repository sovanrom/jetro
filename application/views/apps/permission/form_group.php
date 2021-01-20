<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<input type="hidden" name="group_id" value="<?php echo empty($permission)?'': $permission->id ; ?>"/>
<div class="form-group">
    <label for="full_name" class="col-sm-3 control-label">Group Name</label>
    <div class="col-sm-8">
        <input type="text" name="group_name" value="<?php echo empty($permission)?'': $permission->name; ?>" class="form-control" id="group_name">
    </div>
</div>
<div class="form-group">
    <label for="phone" class="col-sm-3 control-label">Description</label>
    <div class="col-sm-8">
        <input type="text" name="definition" value="<?php echo empty($permission)?'':$permission->definition; ?>" class="form-control" id="definition">
    </div>
</div>
<div class="form-group">
    <div class="col-sm-3"></div>
    <div class="col-sm-8">
        <input type="checkbox" id="status" name="status" <?php echo empty($permission)?'':$permission->status == 1?'checked':''; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>


