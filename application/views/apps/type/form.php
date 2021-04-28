<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="form-group">
    <label for="name" class="col-sm-2 control-label">Name</label>
    <div class="col-sm-9">
    	<input type="text" name="name" value="<?php echo isset($type) ? $type->name : ''; ?>" class="form-control" id="name">
    </div>
</div>
<div class="form-group">
    <label for="pref" class="col-sm-2 control-label">pref</label>
    <div class="col-sm-9">
        <input type="text" name="pref" value="<?php echo isset($type) ? $type->pref : ''; ?>" class="form-control" id="pref">
    </div>
</div>

<div class="form-group">
    <label for="description" class="col-sm-2 control-label">Description</label>
    <div class="col-sm-9">
        <select name="description" class="form-control" >
            <option value="0">-----ជ្រើស-----</option>
            <option value="1" <?php echo isset($type)? ($type->description == '1')? 'selected':'':''?>>ទំហំ</option>
            <option value="3" <?php echo isset($type)? ($type->description == '3')? 'selected':'':''?>>កម្រាស់</option>
        </select>
    </div>
</div>

<div class="form-group">
    <div class="col-sm-2"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($type) ? $type->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>
