<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_stock_in" action="<?php echo base_url(); ?>admin/stock_in/edit/<?php echo $stock_in->id; ?>" method="post">
    <?php require_once 'form.php'; ?>
</form>