<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="invoice_print" style="height: 220mm; width: 148mm; color: black;">
	<?php $i=0; ?>
	<table style="width: 100%; border: none;">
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
		<tr>
			<td colspan="5"​​​ style="border: none;">
				<div style="text-align: center;">លក់និងចែកចាយស័ង្កសី ទីប ទរ និងដែកគ្រប់ប្រភេទ</div>
			</td>
		</tr>
		<tr>
			<td colspan="5" style="border: none;">
				<div style="text-align: center;">ជាប់ផ្លូវជាតិលេខ៦ ភូមិថ្នល់ជាតិ ឃុំបារាយណ៍ ខេត្តកំពង់ធំ</div>
			</td>
		</tr>
		<tr>
			<td colspan="2" style="border: none; ">
				<div style="text-align: left;">
					អេស៊ីលីដាទាន់ចិត្ត 086 386 909 (Ouch Vicheka)<br>
					ABA (Vicheka Ouch) <br>
					KHR: 002534197 <br>
					USD: 002534172 <br>
				</div>
			</td>
			<td style="border: none;" >
				<div>
					<b style="text-align: center;font-size: 15px; font-family: 'Khmer OS Muol Light'; color: darkblue;">វិក័យប័ត្រ</b>
				</div>
			</td>
			<td colspan="2" style="border: none; float: right; text-align: right; ">
				<div>
					លេខទំនាក់ទំនង ៖​​ 097 400 0338 <br>
					097 635 6267 <br>
					089 386 909 <br>
					087 992 293 <br>
				</div>
			</td>
		</tr>
	</table>
	<table style="border-collapse: collapse; width: 100%; margin-top: 10px;">
		<tr class="start border2" >
			<td colspan="3" width="60%">
				លក់ជូន ៖ <?php echo $sales->name; ?> <br>
			</td>
			<td colspan="2" class="start">
				លេខវិក័យប័ត្រ​ ៖ <?php echo $sales->invoice_id; ?> <br>
			</td>
		</tr>
		<tr class="border2" >
			<td colspan="3" width="60%">
				លេខទូរសព្ទ៌ ៖​ <?php echo $sales->phone; ?> <br>
			</td>
			<td colspan="2">
				កាលបរិច្ឆេទ ៖ <?php echo $sales->date; ?>
			</td>
		</tr>
		<tr class="border2">
			<td colspan="3" width="60%">
				អាសយដ្ឋាន ៖​ <?php echo $sales->address; ?> <br>
			</td>
			<td colspan="2">
			</td>
		</tr>
	</table>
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
					<td width="210px" style="text-align: left;"><?php echo $sale_detail->description; echo($sale_detail->width == 0)? '': '( '.$sale_detail->width .'x'.$sale_detail->height.' )'; ?></td>
					<td width="40px"><?php echo $sale_detail->qty ?></td>
					<td width="40px"><?php echo number_format($sale_detail->price,2,'.','').'$'; ?></td>
					<td width="70px"><?php echo number_format($sale_detail->price * $sale_detail->qty,2,'.','').'$'; ?></td>
				</tr>
			<?php endforeach ?>
			<tr class="body" style="height: <?php echo(450 - $i*15) ?>px;">
				<td class="border2"></td>
				<td></td>
				<!-- <td></td> -->
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr >
				<td colspan="2" style="text-align: left; border: none;">* គ្រប់មុខទំនិញដែលបានជាវរួចមិនអាចដូរបានទេ។       1$=<?php  echo number_format($rate->rate). ' ៛' ?></td>
				<td class="right"​ colspan="2">ប្រាក់សរុប​ ($) :</td>
				<td width="70px" class="border"> <?php echo number_format($sales->total,2,'.','').'$'; ?></td>

			</tr>
			<tr >
				<td class="right" colspan="4" style="border-left: none;">ប្រាក់សរុប (​៛) :</td>
				<td width="70px" class="border"><?php echo number_format($sales->total_khmer).'៛'; ?></td>

			</tr>
		</table>
		
		<div class="row" style="margin-top: 20px;">
			<div class="col-sm-6" style="float: left;"><u style="padding-left: 50px;">អ្នកទិញ</u></div>
			<div class="col-sm-6" style="float: right;"><u style="padding-right: 50px;">អ្នកលក់</u></div>
		</div>
</div>

<style type="text/css">
	.invoice_print{
		/*width: 420px;
		height: 595px;*/
		/*padding-top: 50px;*/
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
		height: 25px;
		border-bottom: 2px solid black;
	}
	.start{
		border-top: 2px solid black;
	}
	.end{
		vertical-align: top;
		margin-top: 5px;
	  	margin-left: 5px;
		/*height: 400px;*/
		/*border-bottom: 2px solid black;*/
	}
	.body{
		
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

<script type="text/javascript">
	$(function () {
	    
	       $(this).find('#btnPrint').on('click', function(event) {
	           event.preventDefault();
	           printInvoice($('.print').html());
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
	       }
	});
</script>