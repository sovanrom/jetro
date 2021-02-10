<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row" style="padding-top: 10px" id="dashboard">
    <div id="calender">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="panel panel-primary " data-collapsed="0">
                        <div class="panel-body" style="padding:0px;">
                            <div class="calendar-env">
                                <div class="calendar-body" style="width: 100%;">
                                    <div id="notice_calendar"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    	<div class="col-md-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="tile-stats tile-white">
                        <div class="num" data-start="0" data-end="0" data-postfix="" data-duration="1500" data-delay="0"><?php echo '1 $ = '.$rate->rate .'  ៛'?></div>
                        <h5>Rate For Today</h5>
                    </div>
                </div>
                <!-- <div class="col-md-6">
                    <div class="tile-stats tile-white">
                        <div class="num" data-start="0" data-end="0" data-postfix="" data-duration="500" data-delay="0"><?php echo $summary->tobeleave?></div>
                        <h5>ToBe Leave</h5>
                    </div>
                </div> -->
            </div>

            <!-- <div class="row">
                <div class="col-md-6">
                    <div class="tile-stats tile-white">
                        <div class="num" data-start="0" data-end="0" data-postfix="" data-duration="800" data-delay="0"><?php echo $summary->tobecome?></div>
                        <h5>Comming Soon</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="tile-stats tile-white"> 
                        <div class="num" data-start="0" data-end="0" data-postfix="" data-duration="800" data-delay="0"><?php echo $summary->staying?></div>
                        <h5>Staying Room</h5>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var $modal = $('#my_modal');
        var $table = $('#search');
        var room_id='';

        $table.DataTable({
            LengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            autoWidth: false,
            responsive: false,
            processing: true,
            serverSide: true,
            info:     false,
            bLengthChange: false,
            ajax: {
                url: base_url + 'admin/dashboard/all',
                type: 'POST',
                data: function(param){
                    param.room_id = (room_id)? room_id : '';
                }
            },
            columns: [
                {data: 'id',visible:false},
                {data: 'actions' ,width:'1%',
                    fnCreatedCell: function (nTd, sData, oData, iRow, iCol){
                        (oData.is_paid === 'Unpaid')? $(nTd).html('<div class="unpaid">'+oData.actions+'</div>') : $(nTd).html('<div class="paid">'+oData.actions+'</div>'); 
                    },
                },
                {data: 'room_amount',render:function (data,type,row) {
                    return '<center>'+data+' USD</center>';
                }},
                {data: 'water_amount',render:function (data,type,row) {
                    return '<center>'+data+' Riels</center>';
                }},
                {data: 'elect_amount',render:function (data,type,row) {
                    return '<center>'+data+' Riels</center>';
                }},
                {data: 'forward_amount',render:function (data,type,row) {
                    return '<center>'+data+' Riels</center>';
                }},
                {data: 'total',render:function (data,type,row) {
                    return '<center>'+data+' KHR</center>';
                }},
                {data: 'is_paid',
                    fnCreatedCell: function (nTd, sData, oData, iRow, iCol){
                            if(oData.status ==='1'){
                                if (oData.is_paid=="Unpaid") {
                                    $(nTd).html('<center><span class="btn-danger">'+oData.is_paid+'</span></center>');
                                }
                               else{
                                    $(nTd).html('<center><span class="btn-success">'+ oData.is_paid+'</span></center>');
                                }
                            }else{
                                $(nTd).html('<center><span class="btn-danger">Void</span></center>');
                            }
                    }
                 },
                {data: 'paid_date',render:function (data,type,row) {
                    return '<center>'+data+'</center>';
                }},
            ],
            order: [[ 0, "desc" ]]
        });
    });
</script>
