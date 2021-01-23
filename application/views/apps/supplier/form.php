<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="form-group">
    <label for="company_name" class="col-sm-3 control-label">Company Name</label>
    <div class="col-sm-8">
        <input type="text" name="company_name" value="<?php echo isset($supplier) ? $supplier->company_name : ''; ?>" class="form-control" id="company_name">
    </div>
</div>

<div class="form-group">
    <label for="phone1" class="col-sm-3 control-label">Phone1</label>
    <div class="col-sm-8">
        <input type="text" name="phone1" value="<?php echo isset($supplier) ? $supplier->phone1 : ''; ?>" class="form-control" id="phone1">
    </div>
</div>

<div class="form-group">
    <label for="phone2" class="col-sm-3 control-label">Phone2</label>
    <div class="col-sm-8">
        <input type="text" name="phone2" value="<?php echo isset($supplier) ? $supplier->phone2 : ''; ?>" class="form-control" id="phone2">
    </div>
</div>

<div class="form-group">
    <label for="email" class="col-sm-3 control-label">Email</label>
    <div class="col-sm-8">
        <input type="text" name="email" value="<?php echo isset($supplier) ? $supplier->email : ''; ?>" class="form-control" id="email">
    </div>
</div>

<div class="form-group">
    <label for="address" class="col-sm-3 control-label">Address</label>
    <div class="col-sm-8">
        <textarea name="address" rows="3" class="form-control" id="address"><?php echo isset($supplier) ? $supplier->address : ''; ?></textarea>
    </div>
</div>

<div class="form-group">
    <div class="col-sm-3"></div>
    <div class="col-sm-8">
        <input type="checkbox" id="status" name="status" <?php echo isset($supplier) ? $supplier->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>


