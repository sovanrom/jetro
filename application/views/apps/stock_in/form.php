<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<input type="hidden" name="update_id" class="update_id">
<input type="hidden" name="update_qty" class="update_qty">

<div class="form-group">
    <label for="product_id" class="col-sm-3 control-label">product_id</label>
    <!-- select2 -->
    <!-- <div class="col-sm-9">
      <input type="text" name="product_id" class="form-control" id="product_id">
    </div> -->
    <div class="col-sm-9">
       <select class="form-control" name="product_id" id="product_id" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($products as $product): ?>
               <option value="<?php echo $product->id ?>" data-description="<?php echo $product->description; ?>" <?php if(isset($stock_in)) echo($stock_in->product_id==$product->id)? 'selected':'' ;?>>
                   <?php echo $product->description ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>
<div class="form-group" id="display" style="display: none;">
   <div class="col-sm-3"></div>
    <div class="col-sm-9">
        <textarea readonly id="product_description" class="form-control"></textarea>
    </div>
</div>


<!-- <div class="form-group">
    <label for="price_in" class="col-sm-3 control-label">តម្លៃទិញចូល</label>
    <div class="col-sm-9">
        <input type="number" name="price_in" value="<?php echo isset($stock_in) ? $stock_in->price_in : ''; ?>" class="form-control" id="price_in">
    </div>
</div> -->

<div class="form-group">
    <label for="price_out" class="col-sm-3 control-label">តម្លៃលក់ចេញ</label>
    <div class="col-sm-9">
        <input type="number" name="price_out" value="<?php echo isset($stock_in) ? $stock_in->price_out : ''; ?>" class="form-control" id="price_out">
    </div>
</div>

<div class="form-group">
    <label for="company" class="col-sm-3 control-label">ក្រុមហ៊ុន</label>
    <div class="col-sm-9">
       <select class="form-control" name="company" id="company" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($companys as $company): ?>
               <option value="<?php echo $company->id ?>" <?php if(isset($stock_in)) echo($stock_in->company_id==$company->id)? 'selected':'' ;?>>
                   <?php echo $company->company_name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>


<!-- <div class="form-group">
    <label for="qty" class="col-sm-3 control-label">ចំនួន</label>
    <div class="col-sm-9">
        <input type="number" name="qty" value="<?php echo isset($stock_in) ? $stock_in->qty : ''; ?>" class="form-control" id="qty">
    </div>
</div> -->
<!-- 
<div class="form-group">
    <label for="description" class="col-sm-3 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" id="description" rows="3"  class="form-control" id="description"><?php echo isset($stock_in) ? $stock_in->description : ''; ?></textarea>
    </div>
</div>
 -->

<div class="form-group">
    <div class="col-sm-3"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($stock_in) ? $stock_in->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>



<script type="text/javascript">
  function showdescription() {
    $('#display').show();
    $('#product_description').text($("#product_id option:selected").data('description'));
  }
  if($("#product_id option:selected").data('description')){
    showdescription();
  }
  $('#product_id').on('change', function(event) {
    event.preventDefault();
    showdescription();
    $.ajax({
      url: base_url+'/admin/stock_in/getData/'+$("#product_id option:selected").val(),
      type: 'POST',
      dataType: 'json',
      success: function (response) {
        $('.update_id').val(response.id);
        $('.update_qty').val(response.qty);
      }
    })
  });
</script>