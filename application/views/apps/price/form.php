<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="form-group">
    <label for="type_id" class="col-sm-2 control-label">ឈ្មោះទំនិញ</label>
    <div class="col-sm-9">
       <select class="form-control" name="product_id" id="product_id" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($products as $product): ?>
               <option value="<?php echo $product->id ?>" data-description="<?php echo $product->description; ?>" <?php if(isset($price)) echo($price->product_code==$product->id)? 'selected':'' ;?>>
                   <?php echo $product->code ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group display" style="display: none;">
  <div class="col-sm-2"></div>
  <div class="col-sm-9">
      <textarea  readonly class="form-control description"></textarea>
  </div>
</div>


<div class="form-group">
    <label for="type" class="col-sm-2 control-label">អតិថិជន</label>
    <div class="col-sm-9">
       <select class="form-control" name="type_id" id="type" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($types as $type): ?>
               <option value="<?php echo $type->id ?>" <?php if(isset($price)) echo($price->type_id==$type->id)? 'selected':'' ;?>>
                   <?php echo $type->name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group">
    <label for="price" class="col-sm-2 control-label">Price</label>
    <div class="col-sm-9">
    	<input type="text" name="price" value="<?php echo isset($price) ? $price->price : ''; ?>" class="form-control " id="price">
    </div>
</div>

<div class="form-group">
    <div class="col-sm-2"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($price) ? $price->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>

<script type="text/javascript">
  function showdescription() {
    $('.display').show();
    $('.description').text($("#product_id option:selected").data('description'));
  }
  if($("#product_id option:selected").data('description')){
    showdescription();
  }
  $('#product_id').on('change', function(event) {
    event.preventDefault();
    showdescription();
  });
</script>