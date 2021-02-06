<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_product" action="<?php echo base_url(); ?>admin/product/edit/<?php echo $product->id; ?>" method="post">
    <?php require_once 'form.php'; ?>
</form>