<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_customer" action="<?php echo base_url(); ?>admin/customer/edit/<?php echo $customer->id; ?>" method="post">
    <?php require_once 'form.php'; ?>
</form>