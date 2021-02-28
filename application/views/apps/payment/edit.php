<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_payment" action="<?php echo base_url(); ?>admin/payment/edit/<?php echo $payment->id; ?>" method="post">
    <?php require_once 'form.php'; ?>
</form>