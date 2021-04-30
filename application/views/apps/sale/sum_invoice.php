<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php 
	$total = 0;
	$totalKhmer = 0;

	foreach ($sales as $sale) {
		$total += $sale->total; 
		$totalKhmer += $sale->total_khmer;
	}
	// $grandTotal = $total * $rate->rate;
?>

<div  style="height: 210mm; width: 148mm; color: black;">
	<?php $i=0; ?>
	<table width="100%">
		<tr>
			<td colspan="2" style="border: none;">
				<img src="<?php echo base_url().'uploads/steel.jpg' ?>" height="45px">
				<img src="<?php echo base_url().'uploads/zn.jpg' ?>" height="45px">

			</td>
			<td style="border: none;" >
				<b style="text-align: center;font-size: 25px; font-family: 'Khmer OS Muol Light'; color: darkblue;">ចែ ត្រូ</b>
			</td>
			<td colspan="2" style="border: none; float: right; ">
				<img src="<?php echo base_url().'uploads/zn2.jpeg' ?>" height="45px">
				<img src="<?php echo base_url().'uploads/zn2.jpg' ?>" height="45px">
			</td>
		</tr>
	</table>
	
	<div class="cusInfo" style="padding-top: 30px; padding-bottom: 30px;">
		<div><b>អតិថិជនឈ្មោះ​</b>  ៖​ <?php echo($sales[0]->name); ?></div>		
		<div><b>លេខទូរសព្ទ៍</b>​​   ៖​ <?php echo($sales[0]->phone); ?></div>		
		<div><b>អាសយដ្ឋាន</b> ៖​ <?php echo($sales[0]->address); ?></div>		
	</div>    
    
    <table style="border-collapse: collapse; width: 100%; margin-top: 10px;">
		<tr class="start border2" style="border-top: 2px solid black;border-left: 2px solid black;">
			<td colspan="4" style="height: 40px; text-align: center;">
				សរុបបញ្ជី
			</td>

		</tr>
		
		
	</table>
		
		<table id="table2" style="border-collapse: collapse; width: 100%;border-top: 2px solid black;border-right: 2px solid black;width: 100%;text-align: center;">
			<tr class="main" style="height: 25px;border-bottom: 2px solid black;">
				<td width="30px" class="border2" style="border-left: 2px solid black;">Nº</td>
				<td width="210px">លេខវិក័យប័ត្រ</td>
				<!-- <td width="210px">ទំនិញ</td> -->
				<td width="40px">ការបរិច្ឆេទ</td>
				<td width="70px">សរុប</td>
			</tr>
			<?php foreach ($sales as $sale) : ?>
				<?php $i++; ?>
				<tr class="end" style="vertical-align: top; margin-top:5px;	margin-left: 5px;" >
					<td width="30px" class="border2" style="border-left: 2px solid black;"><?php echo $i; ?></td>
					<!-- <td width="50px"><?php echo $sale_detail->code; ?></td> -->
					<td width="210px" style="text-align: left;"><?php echo $sale->invoice_id; ?></td>
					<td width="70px"><?php echo $sale->date; ?></td>
					<td width="70px"><?php echo number_format($sale->total) .' $' ;?></td>
				</tr>
			<?php endforeach ?>	
			<tr class="body" style="height: <?php echo(450 - $i*15) ?>px;order-bottom: 2px solid black;">
				<td class="border2"  style="border-left: 2px solid black;"></td>
				<td></td>
				<!-- <td></td> -->
				<td></td>
				<td></td>
			</tr>
		</table>
		
	
    
    
    <div class="calculate" style="padding-top: 50px;padding-left: 15px;">
    	<div class="row">
			<div style="float: left;">វិក័យប័ត្រសរុប  = ..........................................................................................</div><div style="float: right;"> <?php echo count($sales); ?> </div>
		</div>
		<div class="row">
			<div style="float: left;">ទឹកប្រាក់សរុបជាដុល្លារ  = ...............................................................................</div><div style="float: right;"><?php echo number_format($total) .' $' ; ?></div>
		</div>
		<div class="row">
			<div style="float: left;">ទឹកប្រាក់សរុបជារៀល  = ................................................................................</div><div style="float: right;"><?php echo number_format($totalKhmer) .' ៛' ; ?></div>
		</div>
	</div>




</div>
</div>
<script type="text/javascript">
	$(function () {
	    
	       $(this).find('#btnPrint').on('click', function(event) {
	           event.preventDefault();
	           printInvoice($('#history_wrapper').html());
	       });
	        $(this).find('#btnBack').on('click', function(event) {
	           event.preventDefault();
	           location.reload(base_url+'admin/history');
	       });
	       function printInvoice(ele) {
	       	 document.body.innerHTML = ele;
	       	 // document.body.innerHTML = '<style>@page { size: A5, margin-top:10px,margin-left:10px}</style>'+ele;
	       	 window.print();
	       	 setInterval(function(){ location.reload(base_url+'admin/history'); }, 500);
	       	 // $('.dataTables_filter').find("a[rel='print']").trigger('click');
	       }
	});
</script>
<!-- <style type="text/css">
	.invoice_print{
		/*width: 420px;
		height: 595px;*/
        /*padding-top: 50px;*/
        padding: 0px;
        margin: 10px;
        margin-bottom:200px;
        margin-left: 100px;
	}
	td{
		border-right: 2px solid black;
	}
	/*#table2{
		border-top: 2px solid black;
	  	border-right: 2px solid black;
	  	width: 100%;
	  	text-align: center;
	}*/
	/*.main{
		height: 25px;
		border-bottom: 2px solid black;
	}*/
	/*.start{
		border-top: 2px solid black;
	}*/
	/*.end{
		vertical-align: top;
		margin-top: 5px;
	  	margin-left: 5px;*/
		/*height: 400px;*/
		/*border-bottom: 2px solid black;*/
	/*}*/
	/*.body{
		
		border-bottom: 2px solid black;
	}*/
	/*.border{
		border: 2px solid black;
	}*/
	/*.border2{
		border-left: 2px solid black;
	}*/
	.right{
		text-align: right;
		padding: 0 30px 0 0;
		border: none;	
	}
    .calculate{
    	margin-top: 50px;
    }
	/*.customer_contact{
		padding-top: 20px;
		display: flex;
		justify-content: space-between;
	}*/
	/*.border3{
		width: 100px;
		height: 2px;
		background: #3d4147;
		display: flex;
	}*/
</style>
 -->
    
    
    
    
    
    
    
    
