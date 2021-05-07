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
                <div class="col-md-9" style="text-align: center;">
                    <div class="tile-stats tile-white">
                        <div class="num"><?php echo '1 $ = '.$rate->rate .'  ៛'?></div>
                        <h5>Rate For Today</h5>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
