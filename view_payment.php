<?php include 'db_connect.php' ?>

<?php 

$bikers = $conn->query("SELECT t.*, concat(t.firstname,', ',t.lastname,' ',t.end_date) as name, h.bike_no, h.price FROM bikers t INNER JOIN bikes h ON h.id = t.biker_id WHERE t.id = {$_GET['id']} ");
foreach ($bikers->fetch_array() as $k => $v) {
    if (!is_numeric($k)) {
        $$k = $v;
    }
}
$weeks = abs(strtotime(date('Y-m-d')." 23:59:59") - strtotime($date_in." 23:59:59"));
$weeks = floor(($weeks) / (7*24*60*60)); // Calculating the number of weeks floor(($weeks) / (7*24*60*60)) + 1;
$payable = $price * $weeks; // Calculating payable for the number of weeks

$paid = $conn->query("SELECT SUM(amount) AS paid FROM payments WHERE biker_id =".$_GET['id']);
$last_payment = $conn->query("SELECT * FROM payments WHERE biker_id =".$_GET['id']." ORDER BY UNIX_TIMESTAMP(date_created) DESC LIMIT 1");
$paid = $paid->num_rows > 0 ? $paid->fetch_array()['paid'] : 0;
$last_payment = $last_payment->num_rows > 0 ? date("M d, Y", strtotime($last_payment->fetch_array()['date_created'])) : 'N/A';
$outstanding = $payable - $paid;

$payableWeek = floor(($outstanding) / ($price)); // Calculating the number of weeks unpaid
$paidWeeks = floor(($paid) / ($price)); // Calculating the number of weeks paid

?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<div class="col-md-4">
				<div id="details">
					<large><b>Details</b></large>
					<hr>
					<p>Biker: <b><?php echo ucwords($name) ?></b></p>
					<p>Weekly Rental Rate: <b><?php echo number_format($price,2) ?></b></p>
					<p>Outstanding Balance: <b><?php echo number_format($outstanding,2) ?></b></p>
					<p>Total Paid: <b><?php echo number_format($paid,2) ?></b></p>
					<p>Rent Started: <b><?php echo date("M d, Y",strtotime($date_in)) ?></b></p>
					<p>Payable Week: <b><?php echo $payableWeek ?></b></p>
					<p>Paid Week: <b><?php echo $paidWeeks ?></b></p>
				</div>
			</div>
			<div class="col-md-8">
				<large><b>Payment List</b></large>
					<hr>
				<table class="table table-condensed table-striped">
					<thead>
						<tr>
							<th>Date</th>
							<th>Invoice</th>
							<th>Amount</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$payments = $conn->query("SELECT * FROM payments where biker_id = $id ORDER BY paymentdate asc");
						if($payments->num_rows > 0):
						while($row=$payments->fetch_assoc()):

						
						?>
					<tr>
						<td><?php echo date("M d, Y",strtotime($row['paymentdate'])) ?></td>
						<td><?php echo $row['invoice'] ?></td>
						<td class='text-right'><?php echo number_format($row['amount'],2) ?></td>
					</tr>
					<?php endwhile; ?>
					<?php else: ?>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<style>
	#details p {
		margin: unset;
		padding: unset;
		line-height: 1.3em;
	}
	td, th{
		padding: 3px !important;
	}
</style>