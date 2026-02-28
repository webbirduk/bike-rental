<?php include('db_connect.php');?>

<div class="container-fluid">
	
	<div class="col-lg-12">
		<div class="row mb-4 mt-4">
			<div class="col-md-12">
				
			</div>
		</div>
		<div class="row">
			<!-- FORM Panel -->

			<!-- Table Panel -->
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<b>List of Old Renter</b>
						<span class="float:right"><a class="btn btn-primary btn-block btn-sm col-sm-2 float-right" href="javascript:void(0)" id="new_biker">
					<i class="fa fa-plus"></i> New Renter
				</a></span>
					</div>
					<div class="card-body">
						<table class="table table-condensed table-bordered table-hover">
							<thead>
								<tr>
								<th class="">Bike Rented</th>
									<th class="">Name</th>
									
									<th class="">Weekly Rate</th>
									<th class="">Due</th>
									<th class="">Last Payment</th>
									<th class="">End Date</th>
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								// Execute the query
								$biker = $conn->query("SELECT t.*, CONCAT(t.firstname, ' ', t.lastname) AS name, h.bike_no, h.price 
													  FROM bikers t 
													  INNER JOIN bikes h ON h.id = t.biker_id 
													  WHERE t.status = 2 
													  ORDER BY h.bike_no ASC");
								
								// Check if the query execution was successful
								if ($biker === false) {
									// Handle query execution error
									echo "Error executing query: " . $conn->error;
								} else {
									// Check if any rows were returned
									if ($biker->num_rows > 0) {
										// Fetch and process each row
										while ($row = $biker->fetch_assoc()) {
											// Perform calculations
											$weeks = abs(strtotime(date('Y-m-d')." 23:59:59") - strtotime($row['date_in']." 23:59:59"));
											$weeks = floor(($weeks) / (7*24*60*60));
											$payable = $row['price'] * $weeks;
											$end_date = $return_date = isset($row['end_date']) ? date('Y-m-d', strtotime($row['end_date'])) : date('Y-m-d');
											// Fetch data from other tables
											$paid_query = $conn->query("SELECT SUM(amount) AS paid FROM payments WHERE biker_id =" . $row['id']);
											$last_payment_query = $conn->query("SELECT * FROM payments WHERE biker_id =" . $row['id'] . " ORDER BY unix_timestamp(date_created) DESC LIMIT 1");
								
											// Check if queries executed successfully
											if ($paid_query !== false && $last_payment_query !== false) {
												$paid_result = $paid_query->fetch_assoc();
												$paid = $paid_result['paid'];
								
												$last_payment_result = $last_payment_query->fetch_assoc();
												$last_payment = $last_payment_result ? date("M d, Y", strtotime($last_payment_result['date_created'])) : 'N/A';
												
												$outstanding = $payable - $paid;
								
												// Output row data
												?>
												<tr>
												<td class=""><p><b><?php echo $row['bike_no'] ?></b></p></td>
													<td><?php echo ucwords($row['name']) ?></td>
													
													<td class=""><p><b><?php echo number_format($row['price'], 2) ?></b></p></td>
													<td class="text-center"><p><b><?php echo number_format($outstanding, 2) ?></b></p></td>
													<td class=""><p><b><?php echo $last_payment ?></b></p></td>
													<td class=""><p><b><?php echo $end_date ?></b></p></td>
													<td class="text-center">
														<button class="btn btn-sm btn-outline-primary view_payment" type="button"
																data-id="<?php echo $row['id'] ?>">View
														</button>
														<button class="btn btn-sm btn-outline-primary edit_biker" type="button"
																data-id="<?php echo $row['id'] ?>">Edit
														</button>
														<button class="btn btn-sm btn-outline-danger delete_biker" type="button"
																data-id="<?php echo $row['id'] ?>">Delete
														</button>
													</td>
												</tr>
												<?php
											} else {
												// Handle query error
												echo "Error executing subquery: " . $conn->error;
											}
										}
									} else {
										echo "No bikers found.";
									}
								} ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- Table Panel -->
		</div>
	</div>	

</div>
<style>
	
	td{
		vertical-align: middle !important;
	}
	td p{
		margin: unset
	}
	img{
		max-width:100px;
		max-height: :150px;
	}
</style>
<script>
	
	$(document).ready(function(){
		$('table').dataTable()
	})
	
	$('#new_biker').click(function(){
		uni_modal("New Biker","manage_biker.php","mid-large")
		
	})

	$('.view_payment').click(function(){
		uni_modal("Renter Payments","view_payment.php?id="+$(this).attr('data-id'),"large")
		
	})
	$('.edit_biker').click(function(){
		uni_modal("Manage Renter Details","manage_biker.php?id="+$(this).attr('data-id'),"mid-large")
		
	})
	$('.delete_biker').click(function(){
		_conf("Are you sure to delete this Renter?","delete_biker",[$(this).attr('data-id')])
	})
	
	function delete_biker($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_biker',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>