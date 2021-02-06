<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display: none;">
<a id="add" href="<?php echo base_url(); ?>admin/type/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i> Create type
</a>
</div>
<div class="container">
    <ul class="nav nav-tabs bordered">
        <li class="active tap" data-type="1" data-toggle="tab">
            <a href="#size" data-toggle="tab">
               Size 
            </a></li>
        <li class="tap" data-type="3">
            <a href="#diamension" data-toggle="tab">
               Diamension
            </a></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane box active" id="list">
            <div style="padding-top: 10px" >
                <table class="table table-bordered datatable" id="type">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Name</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- 
<div class="container">
    <ul class="nav nav-tabs bordered">
        <li class="active">
            <a href="#list" data-toggle="tab"><i class="entypo-menu"></i> 
                
                    </a></li>
        <li>
            <a href="#add" data-toggle="tab"><i class="entypo-plus-circled"></i>
               
                    </a></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane box active" id="list">
            <div style="padding-top: 10px" >
                <table class="table table-bordered datatable" id="type">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Name</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div> -->