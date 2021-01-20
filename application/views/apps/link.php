<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="col-md-12 col-sm-12 clearfix hidden-xs">
    <ul class="list-inline links-list pull-right">
       <!--  <li style="width: 50%">
            <input type="text" autocomplete="off" name="add_autocomplete" class="form-control" id="add-autocomplete" placeholder="search...">
        </li> -->
        <li class="sep"></li>
        <li>
            <a href="<?=admin_url('user/logout')?>">
                Log Out <i class="entypo-logout right"></i>
            </a>
        </li>
        <!--li class="sep"></li>
        <li class="profile-info dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" data-close-others="true">
                < ?php echo $this->session->username; ?>
            </a>
        </li-->
    </ul>
</div>