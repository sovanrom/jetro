<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_sale" action="<?php echo base_url(); ?>admin/sale/edit/<?php echo $sale->id; ?>" method="post">
    <?php require_once 'form.php'; ?>
</form>