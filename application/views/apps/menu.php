<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<ul id="main-menu" class="main-menu">

    <!-- DASHBOARD -->
    <li class="dashboard">
        <a href="<?= admin_url('dashboard'); ?>">
            <i class="entypo-gauge"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <?php if($this->data['Admin']||$GP['usage-index']||$GP['room_payment-index']||$GP['payment_transaction-index']){?>
    <!-- Sale Managing -->
   

    <?php if($this->data['Admin']){?>
    <li class="<?php if($active=='sale'){ echo "opened active ";}?>
        has-sub root-level">
        <a href="#">
            <i class="entypo-calendar"></i>
            <span>Sale Managing</span>
        </a>
        <ul>
            <li <?php echo (empty($active)?'':$active=='sale'?' class="active"':'')?>>
                <a  href="<?= admin_url('sale'); ?>">
                    <span><i class="entypo-dot"></i>Sales </span>
                </a>
            </li>
        </ul>
    </li>
    <?php } ?>


    <?php if($this->data['Admin']||$GP['purchase-index']||$GP['receive-index']){?>
        <li class="stationarys has-sub root-level">
            <a href="#">
                <i class="entypo-newspaper"></i>
                <span>Statationary</span>
            </a>
            <ul>
                <?php if($this->data['Admin']||$GP['purchase-index']){?>
                    <li class="purchases">
                        <a href="<?= admin_url('purchase'); ?>">
                            <i class="entypo-gauge"></i>
                            <span>Stock In</span>
                        </a>
                    </li>
                <?php }?>

                <?php if($this->data['Admin']||$GP['checkup-index']){?>
                    <li class="actual_stocks">
                        <a href="<?= admin_url('actual_stock'); ?>">
                            <i class="entypo-gauge"></i>
                            <span>Actual stock</span>
                        </a>
                    </li>
                <?php }?>
            </ul>
        </li>
    <?php }?>

    <li class="settings has-sub root-level">
        <a href="#">
            <i class="entypo-cog"></i>
            <span class="title">Settings</span>
        </a>
        <ul>
            <?php if($this->data['Admin']||$GP['price-index']){?>
            <li class="prices">
                <a href="<?= admin_url('price'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Price list</span>
                </a>
            </li>
            <?php } ?>
            <?php if($this->data['Admin']||$GP['type-index']){?>
            <li class="types">
                <a href="<?= admin_url('type'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Type</span>
                </a>
            </li>
            <?php } ?>
            <?php if($this->data['Admin']||$GP['item-index']){?>
            <li class="items">
                <a href="<?= admin_url('item'); ?>">
                    <i class="entypo-gauge"></i>
                    <span>Items</span>
                </a>
            </li>
            <?php } ?>
            <?php if($this->data['Admin']||$GP['category-index']){?>
            <li class="categories">
                <a href="<?= admin_url('category'); ?>">
                    <i class="entypo-gauge"></i>
                    <span>Categories</span>
                </a>
            </li>
            <?php } ?>
            
            <?php if($this->data['Admin']||$GP['supplier-index']){?>
            <li class="suppliers">
                <a href="<?= admin_url('supplier'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Supplier</span>
                </a>
            </li>
            <?php } ?>
            <?php if($this->data['Admin']||$GP['rate-index']){?>
            <li class="rates">
                <a href="<?= admin_url('rate'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Rate</span>
                </a>
            </li>
            <?php } ?>
        </ul>
    </li>
    <?php } ?>

    <?php if($this->data['Admin']){?>
        <li class="security has-sub root-level">
            <a href="#">
                <i class="entypo-key"></i>
                <span class="nav-label">Security</span>
            </a>
            <ul class="nav nav-second-level">
                <li class="users">
                    <a href="<?= admin_url('user'); ?>">
                        <i class="entypo-user"></i>
                        <span class="nav-label">User</span></a>
                </li>
                <li class="permissions">
                    <a href="<?= admin_url('permission'); ?>">
                        <i class="entypo-lock"></i>
                        <span class="nav-label">Group Permission</span></a>
                </li>
            </ul>
        </li>
    <?php } ?>
</ul>