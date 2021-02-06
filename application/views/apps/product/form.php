<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="form-group">
    <label for="code" class="col-sm-2 control-label">Code</label>
    <div class="col-sm-9">
        <input type="text" name="code" value="<?php echo isset($product) ? $product->code : ''; ?>" class="form-control" id="code">
    </div>
</div>

<div class="form-group">
    <label for="category" class="col-sm-2 control-label">Category</label>
    <div class="col-sm-9">
       <select class="form-control" name="category" id="category" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($categories as $category): ?>
               <option value="<?php echo $category->id ?>" <?php if(isset($product)) echo($product->category_id==$category->id)? 'selected':'' ;?>>
                   <?php echo $category->name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group">
    <label for="type" class="col-sm-2 control-label">ប្រភេទ</label>
    <div class="col-sm-9">
       <select class="form-control" name="type" id="type" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($types as $type): ?>
               <option value="<?php echo $type->id ?>" <?php if(isset($product)) echo($product->type_id==$type->id)? 'selected':'' ;?>>
                   <?php echo $type->name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group">
    <label for="type1" class="col-sm-2 control-label">កម្រាស់</label>
    <div class="col-sm-9">
       <select class="form-control" name="type1" id="type1" data-allow-clear="true" >
       <option value="">----</option>
           <?php foreach ($type1s as $type1): ?>
               <option value="<?php echo $type1->id ?>" <?php if(isset($product)) echo($product->diamension_id==$type1->id)? 'selected':'' ;?>>
                   <?php echo $type1->name ;?>
               </option>
           <?php endforeach ?>
       </select>
    </div>
</div>

<div class="form-group">
    <label for="description" class="col-sm-2 control-label">Description</label>
    <div class="col-sm-9">
        <textarea name="description" id="description" rows="3" readonly class="form-control" id="description"><?php echo isset($product) ? $product->description : ''; ?></textarea>
    </div>
</div>


<div class="form-group">
    <div class="col-sm-2"></div>
    <div class="col-sm-9">
        <input type="checkbox" id="status" name="status" <?php echo isset($product) ? $product->status == 1 ? 'checked': '' : 'checked'; ?> class="icheck">
        <label for="status">Status</label>
    </div>
</div>

<script type="text/javascript">
  var description;category = $("#category option:selected").text(); type = $("#type option:selected").text();
  var type1 = $("#type1 option:selected").text(); company = $("#company option:selected").text();;
    $('#category').on('change', function(event) {
      event.preventDefault();
        category = $("#category option:selected").text();
        data();
    });
    $('#type').on('change', function(event) {
      event.preventDefault();
        type = $("#type option:selected").text();
        data();
    });
    $('#type1').on('change', function(event) {
      event.preventDefault();
        type1 = $("#type1 option:selected").text();
        data();
    });
    $('#company').on('change', function(event) {
      event.preventDefault();
        company = $("#company option:selected").text();
        data();
    });
    function data() {
       description = $.trim(category)+'  '+$.trim(type)+'  '+$.trim(type1)+'  '+ $.trim(company);
        $('#description').text(description);
    }
   
</script>