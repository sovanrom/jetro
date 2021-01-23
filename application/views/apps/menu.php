<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<ul id="main-menu" class="main-menu">

    <!-- DASHBOARD -->
    <li class="dashboard">
        <a href="<?= admin_url('dashboard'); ?>">
            <i class="entypo-gauge"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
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
   
        <li class="stationarys has-sub root-level">
            <a href="#">
                <i class="entypo-newspaper"></i>
                <span>Statationary</span>
            </a>
            <ul>
                    <li class="purchases">
                        <a href="<?= admin_url('purchase'); ?>">
                            <i class="entypo-gauge"></i>
                            <span>Stock In</span>
                        </a>
                    </li>

                    <li class="actual_stocks">
                        <a href="<?= admin_url('actual_stock'); ?>">
                            <i class="entypo-gauge"></i>
                            <span>Actual stock</span>
                        </a>
                    </li>
            </ul>
        </li>
    

    <li class="settings has-sub root-level">
        <a href="#">
            <i class="entypo-cog"></i>
            <span class="title">Settings</span>
        </a>
        <ul>
            
            <li class="products">
                <a href="<?= admin_url('Product'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Product</span>
                </a>
            </li>
          
            <li class="prices">
                <a href="<?= admin_url('price'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Price list</span>
                </a>
            </li>
            
            <li class="types">
                <a href="<?= admin_url('type'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Type</span>
                </a>
            </li>
           
            <li class="categories">
                <a href="<?= admin_url('category'); ?>">
                    <i class="entypo-gauge"></i>
                    <span>Categories</span>
                </a>
            </li>
            
            <li class="suppliers">
                <a href="<?= admin_url('supplier'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Supplier</span>
                </a>
            </li>
           
            <li class="rates">
                <a href="<?= admin_url('rate'); ?>">
                    <i class="entypo-gauge"></i>
                    <span class="title">Rate</span>
                </a>
            </li>
           
        </ul>
    </li>
   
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
    
</ul>