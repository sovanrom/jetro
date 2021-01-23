<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="form-group">
    <label for="currency" class="col-sm-2 control-label">Currency</label>
    <div class="col-sm-9">
       <select class="form-control" name="currency_id" id="currency" data-allow-clear="true" >
       <option value="">Select currency</option>
           <?php foreach ($currencies as $currency): ?>
               <option value="<?php echo $currency->id ?>" <?php if(isset($rate)) echo($rate->currency_id==$currency->id)? 'selected':'' ;?>>
                   <?php echo $currency->currency_name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group">
    <label for="rate" class="col-sm-2 control-label">Rate</label>
    <div class="col-sm-9">
        <input type="text" name="rate" value="<?php echo isset($rate) ? $rate->rate : ''; ?>" class="form-control " id="rate">
    </div>
</div>
<div class="form-group">
    <div class="col-sm-2"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($rate) ? $rate->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>
