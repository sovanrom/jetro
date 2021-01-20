<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
    #purchase th:nth-child(1){text-align: center;width: 20px;}
    #purchase th:nth-child(2){text-align: center;width: 50px;}
    #purchase th:nth-child(3){text-align: center;width: 80px;}
    #purchase th:nth-child(4){width: 50px;}
    #purchase th:nth-child(5){width: 50px;}
    #purchase th:nth-child(6){width: 150px;}
    #purchase th:nth-child(8){text-align: center;width: 80px;}
</style>


<div style="display: none; ">
<a id="add" href="<?php echo base_url(); ?>admin/purchase/create" rel='add' class="btn btn-info pull-right" style="margin-left: 20px;">
    <i class="entypo-plus-circled"></i>
    New P.R
</a>
</div>

<div style="padding-top: 10px" >
<table class="table table-bordered datatable" id="purchase">
    <thead>
        <tr>
            <th>#</th>
            <th>#</th>
            <th>PR.Number</th>
            <th>Request Date</th>
            <th>Qty</th>
            <th>Amount</th>
            <th>Requester</th>
            <th>Comment</th>
            <th>Status</th>
        </tr>
    </thead>
</table>
</div>