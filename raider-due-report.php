<?php include 'db_connect.php' ?>
<?php 

$month_of = isset($_GET['month_of']) ? $_GET['month_of'] : date('Y-m');

?>
<style>
	.on-print{
		display: none;
	}
</style>
<noscript>
	<style>
		.text-center{
			text-align:center;
		}
		.text-right{
			text-align:right;
		}
		table{
			width: 100%;
			border-collapse: collapse
		}
		tr,td,th{
			border:1px solid black;
		}
	</style>
</noscript>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<div class="col-md-12">

						<div class="row">
							<div class="col-md-12 mb-2">
							<button class="btn btn-sm btn-block btn-success col-md-2 ml-1 float-right" type="button" id="print"><i class="fa fa-print"></i> Print</button>
							</div>
						</div>
					<div id="report">

						<h2><center>Raider Brother Due Report</center></h2>
						<hr>
						<div class="row col-md-12 mb-2">
						
							<table class="table table-bordered col-md-5">

							

								<thead>
									<tr>
										<th>Due List</th>
										<th>Date</th>
										<th>Info</th>
										<th>Amount</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									$i = 1;
									$tamountdue = 0;
									
									$payments  = $conn->query("SELECT * FROM duepayments where date_format(date_created,'%Y-%m') = '$month_of' AND dueby = 'RaiderBrother' order by unix_timestamp(date_created)  asc");
									
								
									if($payments->num_rows > 0 ):
									while($row=$payments->fetch_assoc()):
										
										$tamountdue += $row['amountdue'];
										
									?>
									<tr>
										<td><?php echo $i++ ?></td>
										<td><?php echo date('M d,Y',strtotime($row['date_created'])) ?></td>
										<td><?php echo ucwords($row['descriptionfor']) ?></td>
										
										<td class="text-right"><?php echo number_format($row['amountdue'],2) ?></td>
									</tr>
								<?php endwhile; ?>
								<?php else: ?>
									<tr>
										<th colspan="6"><center>No Data.</center></th>
									</tr>
								<?php endif; ?>
								</tbody>
								
							</table>
							<div class="col-md-2"></div>
							
							<table class="table table-bordered col-md-5" style="">
								<thead>
								
									<tr>
										<th>Pay List</th>
										<th>Date</th>
										<th>Method</th>
										<th>Amount</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									$i = 1;
									$tamountpaid = 0;
									$payments  = $conn->query("SELECT * FROM payments where date_format(date_created,'%Y-%m') = '$month_of' AND morespecific = 'RaiderBrother' order by unix_timestamp(date_created)  asc");
									
								
									if($payments->num_rows > 0 ):
									while($row=$payments->fetch_assoc()):
										
									$tamountpaid += $row['amount'];
										
									?>
									<tr>
										<td><?php echo $i++ ?></td>
										<td><?php echo date('M d,Y',strtotime($row['date_created'])) ?></td>
										<td><?php echo ucwords($row['invoice']) ?></td>
										
										<td class="text-right"><?php echo number_format($row['amount'],2) ?></td>
									</tr>
								<?php endwhile; ?>
								<?php else: ?>
									<tr>
										<th colspan="6"><center>No Data.</center></th>
									</tr>
								<?php endif; ?>
								</tbody>
								
							</table>

							<div>
								<b style="color:red;">	Total Due : £<?php  echo number_format($tamountdue,2); ?><br></b>
								<b style="color:green;">	Total Paid : £<?php echo number_format($tamountpaid,2);?><br></b>
								<b>	Latest Due : £<?php  $result = $tamountdue - $tamountpaid; echo number_format($result,2); ?><br></b>
							</div>
							
						</div>

					</div>
				</div>
				
			</div>
		</div>
	</div>
</div>
<script>
	$('#print').click(function(){
		var _style = $('noscript').clone()
		var _content = $('#report').clone()
		var nw = window.open("","_blank","width=800,height=700");
		nw.document.write(_style.html())
		nw.document.write(_content.html())
		nw.document.close()
		nw.print()
		setTimeout(function(){
		nw.close()
		},500)
	})
	$('#filter-report').submit(function(e){
		e.preventDefault()
		location.href = 'index.php?page=payment_report&'+$(this).serialize()
	})
</script>