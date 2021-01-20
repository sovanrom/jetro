<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
    #search th:nth-child(1){text-align: center;width: 20px;}
    #search th:nth-child(2){text-align: center;width: 40px;}
    #search th:nth-child(3){text-align: center;width: 80px;}
    #search th:nth-child(4){text-align: center;width: 80px;}
    #search th:nth-child(5){text-align: center;width: 80px;}
    #search th:nth-child(6){text-align: center;width: 80px;}
    #search th:nth-child(7){text-align: center;width: 80px;}
    #search th:nth-child(8){text-align: center;width: 80px;}
</style>

<input type="hidden" id="room_id" value="<?php echo $search->room_id ?>">

<div class="row"  style="padding-top: 10px" id="dashboard">
    <div class="col-md-12 search">
        <div class="row">
            <div class="col-sm-6">
                <h4 class="modal-title" style="padding-bottom: 10px"><strong>Profiles</strong></h4>
                <table class="table table-bordered responsive profile">
                    <tr>
                        <td width="100px">Staying Name</td>
                        <td id="name"><?php echo $search->staying_name ?></td>
                    </tr>
                     <tr>
                        <td width="100px">Date In</td>
                        <td id="date_in"><?php echo $search->date_in ?></td>
                    </tr>
                     <tr>
                        <td width="100px">Phone</td>
                        <td id="phone"><?php echo $search->phone ?></td>
                    </tr>
                    <tr>
                        <td width="100px">People</td>
                        <td id="people"><?php echo $search->number_person ?></td>
                    </tr>
                    <tr>
                        <td width="100px">Car</td>
                        <td id="car"><?php echo $search->car ?></td>
                    </tr>
                    <tr>
                        <td width="100px">Motocycle</td>
                        <td id="motocycle"><?php echo $search->moto ?></td>
                    </tr>
                    <tr>
                        <td width="100px">Bicycle</td>
                        <td id="bicycle"><?php echo $search->bicycle ?></td>
                    </tr>
                    <tr>
                        <td width="100px">Last Paid </td>
                        <td id="last_paid"><?php echo $search->paid_date ?></td>
                    </tr><tr>
                        <td width="100px">Next Paid </td>
                        <td id="next_paid"><?php echo $search->next_paid_date ?></td>
                    </tr><tr>
                        <td width="100px">Period </td>
                        <td id="period"><?php echo $search->staying_date_start.' / '.$search->staying_date_end ?></td>
                    </tr><tr>
                        <td width="100px">Type</td>
                        <td id="type"><?php echo $search->type ?></td>
                    </tr>

                    <?php if($this->data['Admin']||$GP['staying-edit']){?>
                    <tr>
                        <td colspan="2" style="text-align: right;">
                            <a id="link" href="<?php echo base_url().'admin/staying/edit/'.$search->id ?>"  class='edit' title='edit'><i class='entypo-pencil'></i></a>
                        </td>
                    </tr>
                    <?php }?>
                </table>
            </div>
            <div class="col-sm-6">
                    <h4 class="modal-title"  style="padding-bottom: 10px"><strong>Last Usage</strong></h4>
                <div class="row" style="border:1px solid #eee; margin-right: 10px">
                    <div class="modal-header" style="margin-bottom: 20px; padding:5px;">
                        <div class="col-sm-3">Room:</div>
                        <div class="col-sm-3"><span id="room"><?php echo $search->name ?></span></div>
                        <div class="col-sm-3"><strong>Price :</strong></div>
                        <div class="col-sm-3" id="price"><?php echo $search->price ?></div>
                    </div>

                    <div class="modal-header" style="margin-bottom: 20px; padding:5px;">
                        <div class="col-sm-3"><strong>Old Water:</strong></div>
                        <div class="col-sm-3" id="water_old"><?php echo $search->old_water_usage ?></div>
                        <div class="col-sm-3"><strong>New water:</strong></div>
                        <div class="col-sm-3" id="water_new"><?php echo $search->new_water_usage ?></div>
                    </div>
                    <div class="modal-header" style="margin-bottom: 20px; padding:5px;">
                        <div class="col-sm-3"><strong>Old Elect:</strong></div>
                        <div class="col-sm-3" id="elect_old"><?php echo $search->old_elect_usage ?></div>
                        <div class="col-sm-3"><strong>New Elect:</strong></div>
                        <div class="col-sm-3" id="elect_new"><?php echo $search->new_elect_usage ?></div>
                    </div>
                </div>
            </div>
        </div>
        <h4 class="modal-title"><strong>History</strong></h4>
        <table class="table table-bordered datatable"  id="search">
            <thead>
                <tr>
                    <th>#</th>
                    <th>#</th>
                    <th>Price</th>
                    <th>Water Usage</th>
                    <th>Elect Usage</th>
                    <th>Last debt</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Paid Date</th> 
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var $modal = $('#my_modal');
        var $table = $('#search');
        var room_id=$('#room_id').val();

        $table.DataTable({
            LengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            autoWidth: false,
            responsive: false,
            processing: true,
            serverSide: true,
            info:     false,
            bLengthChange: false,
            ajax: {
                url: base_url + 'admin/search/all',
                type: 'POST',
                data: function(param){
                    param.room_id = room_id;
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
    
        if ($('input#add-autocomplete').length > 0) {
            $('input#add-autocomplete').typeahead({
              displayText: function(item) {
                   return item.name
              },
              afterSelect: function(item) {
                    this.$element[0].value = item.name;
                    $("input#field-autocomplete").val(item.id);
                    
                    room_id=item.id;

                   $.ajax({
                             url: base_url+'admin/search/search',
                             type: 'POST',
                             dataType: 'json',
                             data: {'room_id': item.id},
                             success: function (response) {
                                if (response) {
                                     $('.search').show();
                                     $('#calender').hide(); 
                                     $table.DataTable().ajax.reload();  
                                     $('.search').find('#name').text(response.staying_name);
                                     $('.search').find('#room').text(response.name);
                                     $('.search').find('#date_in').text(response.date_in);
                                     $('.search').find('#phone').text(response.phone);
                                     $('.search').find('#people').text(response.number_person);
                                     $('.search').find('#car').text(response.car);
                                     $('.search').find('#motocycle').text(response.moto);
                                     $('.search').find('#bicycle').text(response.bicycle);
                                     $('.search').find('#last_paid').text(response.paid_date);
                                     $('.search').find('#next_paid').text(response.next_paid_date);
                                     $('.search').find('#period').text(response.staying_date_start+'/'+response.staying_date_end);
                                     $('.search').find('#type').text(response.type);
                                     $('.search').find('#price').text(response.price+' USD');
                                     $('.search').find('#link').attr('href', base_url+'admin/staying/edit/'+response.id);
                                     if(response.old_water_usage == null){
                                        $('.search').find('#water_old').text(response.water_usage);
                                        $('.search').find('#elect_old').text(response.elect_usage);
                                     }
                                     else{
                                         $('.search').find('#water_old').text(response.old_water_usage);
                                         $('.search').find('#water_new').text(response.new_water_usage);
                                         $('.search').find('#elect_new').text(response.new_elect_usage);
                                         $('.search').find('#elect_old').text(response.old_elect_usage);
                                    }   
                                }
                            }
                         })
              },
              source: function (query, process) {
                $.ajax({
                        url: "<?php echo base_url() ?>admin/search/autocomplete",
                        data: {query:query},
                        dataType: "json",
                        type: "POST",
                        success: function (data) {
                            process(data)
                        }
                    })
              }   
            });
        }
       
    });
</script>
