<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<form role="form" class="form-horizontal" id="form_group" action="<?php echo base_url(); ?>admin/permission/edit/<?php echo empty($permission)?'':$permission->id; ?>" method="post">
    <?php require_once 'form_group.php'; ?>
</form>