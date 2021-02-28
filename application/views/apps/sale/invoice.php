<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- <?php var_dump($sale_details) ?> -->
<div class="invoice_print" style="height: 210mm; width: 148mm;">
	<?php $i=0; ?>
	<center><b style="font-size: 20px;">ចែត្រូ</b></center>
	<div style="padding-top: 50px;"></div>
	<table id="table1" style="border-collapse: collapse; width: 100%">
		<!-- <tr>
			<td width="65%" ><b>Buyer : </b><?php echo $sales->name ?></td>
		</tr>
		<tr>
			<td><b>Address : </b><?php echo $sales->address  ?></td>
		</tr>
		<tr class="start">
			<td colspan="5"><b>Nº:</b> <?php echo $sales->phone; ?></td> 
		</tr>
		<tr>
			<td colspan="5"><b>Date :</b> <?php echo $sales->date; ?></td>
		</tr>
 -->
		<table id="table2" style="border-collapse: collapse; width: 100%">
			<tr class="main">
				<td width="10px" class="border2">Nº</td>
				<td width="210px">ទំនិញ</td>
				<!-- <td width="210px">ទំនិញ</td> -->
				<td width="40px">ចំនួន</td>
				<td width="40px">តម្លៃឯកតា</td>
				<td width="70px">សរុប</td>

			</tr>
			<?php foreach ($sale_details as $sale_detail) : ?>
				<?php $i++; ?>
				<tr class="end" >
					<td width="10px" class="border2"><?php echo $i; ?></td>
					<!-- <td width="50px"><?php echo $sale_detail->code; ?></td> -->
					<td width="210px" style="text-align: left;"><?php echo $sale_detail->description; ?></td>
					<td width="40px"><?php echo $sale_detail->qty ?></td>
					<td width="40px"><?php echo number_format($sale_detail->price).'$'; ?></td>
					<td width="70px"><?php echo number_format($sale_detail->price * $sale_detail->qty).'$'; ?></td>
				</tr>
			<?php endforeach ?>
			<tr class="body">
				<td class="border2"></td>
				<td></td>
				<!-- <td></td> -->
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr >
				<td colspan="4" class="right">Total :</td>
				<td width="70px" class="border"> <?php echo number_format($sales->total).'$'; ?></td>

			</tr>
			<tr >
				<td colspan="4" class="right">Deposit :</td>
				<td width="70px" class="border"><?php echo number_format($sales->total_khmer).'៛'; ?></td>

			</tr>
			<tr >
				<td colspan="4" class="right">Rate :</td>
				<td width="70px" class="border"><?php echo number_format($sales->rate).'៛'; ?></td>

			</tr>
		</table>
		
	</table>
		<div><b>* Note :</b> bought products cannot be exchange to case!!!!</div>
		<div class="customer_contact">
			<div><u>Customer</u></div>
			<div><u>Seller</u></div>
		</div>
</div>

<style type="text/css">
	.invoice_print{
		/*width: 420px;
		height: 595px;*/
		padding-top: 50px;
	}
	#table1{
	  border-top: 2px solid black;
	  border-left: 2px solid black;
	  border-right: 2px solid black;
	  
	}
	#table1 td{
		height: 25px;
		text-align: left;
		padding-left: 10px;
	}
	td{
		border-right: 2px solid black;
	}
	#table2{
		border-top: 2px solid black;
	  	border-right: 2px solid black;
	  	width: 100%;
	  	text-align: center;
	}
	.main{
		border-bottom: 2px solid black;
	}
	.start{
		border-top: 2px solid black;
	}
	.end{
		vertical-align: top;
		/*height: 400px;*/
		/*border-bottom: 2px solid black;*/
	}
	.body{
		height: 400px;
		border-bottom: 2px solid black;
	}
	.border{
		border: 2px solid black;
	}
	.border2{
		border-left: 2px solid black;
	}
	.right{
		text-align: right;
		padding: 0 30px 0 0;
		border: none;	
	}
	.customer{
		padding-top: 60px;
		display: flex;
		justify-content: space-between;
	}
	.customer_contact{
		padding-top: 20px;
		display: flex;
		justify-content: space-between;
	}
	/*.border3{
		width: 100px;
		height: 2px;
		background: #3d4147;
		display: flex;
	}*/
</style>

<script type="text/javascript">
	$(function () {

	    
	       $(this).find('#btnPrint').on('click', function(event) {
	           event.preventDefault();
	           Popup($('#invoice_print').html());
	       });

	       function Popup(data)
	       {
	           var divToPrint = $(this).find('#invoice_print');

	           var newWin=window.open('','Print-Window'); 

	           newWin.document.open();
	           newWin.document.write('<html><head><title>Invoice</title><style>@page { size: A5; margin: 0;} h5 {font-size: 12px;} .pull-right { float: right;} </style>');
	           newWin.document.write('<link rel="stylesheet" href="assets/css/neon-theme.css" type="text/css" />');
	           newWin.document.write('<link rel="stylesheet" href="assets/js/datatables/responsive/css/datatables.responsive.css" type="text/css" />');
	           newWin.document.write('<body onload="window.print()">'+data+'</body></html>');

	           newWin.document.close();

	           setTimeout(function(){newWin.close();},10);
	           return true;
	        }

	    // function testinvoice($id='4') {
	    //     $.ajax({
	    //             url: base_url +'invoice/invoice/'+ $id,
	    //             type: 'GET',
	    //             dataType: 'html',
	    //             success: function(html) {
	    //                 $modal.find('.modal-title').html('Invoice');
	    //                 $modal.find('.modal-body').html('<center><a id="btnPrint"'+
	    //                         'class="btn btn-default btn-icon icon-left hidden-print pull-right">'+
	    //                         'Print Invoice<i class="entypo-print"></i></a></center><div id="invoice_print">'+html+'</div>');
	    //                 $modal.modal('show');
	    //             }
	    //         });
	    // }

	   function createUpdate() {      
	        $.ajax({
	            url: $('#form_invoice').attr('action'),
	            type: 'POST',
	            dataType: 'json',
	            data: new FormData($('#form_invoice')[0]),
	            processData: false,
	            contentType: false,
	            success: function(response) {
	                if (response) {
	                    $.ajax({
	                        url: base_url +'invoice/invoice/'+ response,
	                        type: 'GET',
	                        dataType: 'html',
	                        success: function(html) {
	                            $modal.find('.modal-title').html('Invoice');
	                            $modal.find('.modal-body').html('<center><a id="btnPrint"'+
	                                   'class="btn btn-default btn-icon icon-left hidden-print pull-right">'+
	                                   'Print Invoice<i class="entypo-print"></i></a></center><div id="invoice_print">'+html+'</div>');
	                            $modal.modal('show');
	                        }
	                    });
	                }
	            }
	        });
	    }
	});
</script>