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
						<b>List of PCN</b>
						<span class="float:right"><a class="btn btn-primary btn-block btn-sm col-sm-2 float-right" href="javascript:void(0)" id="new_pcn">
					<i class="fa fa-plus"></i> New PCN
				</a></span>
				
					</div>
					<div class="card-body">
						<table class="table table-condensed table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="">Bike Details</th>
									<th class="">PCN From</th>
									<th class="">Notice Date</th>
									<th class="">Status</th>
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								// Execute the query
								$invoices = $conn->query("SELECT p.*, CONCAT(t.firstname, ', ', t.lastname) AS name 
								FROM payments p 
								LEFT JOIN bikers t ON t.id = p.biker_id 
								ORDER BY DATE(p.id) DESC");
								
								// Check if the query execution was successful
								if ($invoices === false) {
									// Handle query execution error
									echo "Error executing query: " . $conn->error;
								} else {
									// Check if any rows were returned
									if ($invoices->num_rows > 0) {
										// Fetch and process each row
										while ($row = $invoices->fetch_assoc()) {
											?>
											<tr>
												<td class="text-center"><?php echo $i++ ?></td>
												<td><?php echo date('M d, Y', strtotime($row['paymentdate'])) ?></td>
												<td class=""><p>
												<?php

												if($row['paymentfor'] == "Rent"){
													echo '<b>Rent of </b>';
												}elseif ($row['paymentfor'] == "Expense") {
													echo '<b>Expense of </b>';
												}elseif ($row['paymentfor'] == "Garage") {
													echo '<b>Garage Income For </b>';
												}
													if(ucwords($row['name'])){
														echo ucwords($row['name']);
													}else{
														echo $row['descriptionfor'];
													}
													 
												 	?>
											</p></td>
												<td class=""><p><b><?php echo ucwords($row['invoice']) ?></b></p></td>
												<td class="text-right"><p><b><?php echo number_format($row['amount'], 2) ?></b></p></td>
												<td class="text-center">
													<button class="btn btn-sm btn-outline-primary edit_invoice" type="button"
															data-id="<?php echo $row['id'] ?>">Edit
													</button>
													<button class="btn btn-sm btn-outline-danger delete_invoice" type="button"
															data-id="<?php echo $row['id'] ?>">Delete
													</button>
												</td>
											</tr>
											<?php
										}
									} else {
										echo "No invoices found.";
									}
								}; ?>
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
<script type="">
	
	$(document).ready(function(){
		$('table').dataTable()
	})
	
	$('#new_pcn').click(function(){
		uni_modal("New PCN","manage_pcn.php","mid-large")
		
	})
	$('.edit_pcn').click(function(){
		uni_modal("Manage pcn Details","manage_pcn.php?id="+$(this).attr('data-id'),"mid-large")
		
	})
	$('.delete_pcn').click(function(){
		_conf("Are you sure to delete this pcn?","delete_pcn",[$(this).attr('data-id')])
	})
	
	function delete_pcn($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_pcn',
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