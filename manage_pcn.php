<?php 
include 'db_connect.php'; 
if(isset($_GET['id'])){
$qry = $conn->query("SELECT * FROM bikers where id= ".$_GET['id']);
foreach($qry->fetch_array() as $k => $val){
	$$k=$val;
}
}
?>
<div class="container-fluid">
	<form action="" id="manage-biker">
		<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="row form-group">
			<div class="col-md-4">
				<label for="" class="control-label">PCN NO</label>
				<input type="text" class="form-control" name="lastname"  value="<?php echo isset($lastname) ? $lastname :'' ?>" required>
			</div>
			
			<div class="col-md-4">
				<label for="" class="control-label">Bike Reg / Webcode</label>
				<input type="text" class="form-control" name="firstname"  value="<?php echo isset($firstname) ? $firstname :'' ?>" required>
			</div>

			<div class="col-md-4">
				<label for="" class="control-label">Council Name</label>
				<input type="text" class="form-control" name="firstname"  value="<?php echo isset($firstname) ? $firstname :'' ?>" required>
			</div>


			
		</div>
		<div class="form-group row">
		<div class="col-md-4">
				<label for="" class="control-label">Renter Details</label>
				<select name="biker_id" id="" class="custom-select select2">
					<option value=""></option>
					<?php 
					$bikers = $conn->query("SELECT * FROM bikes where id not in (SELECT biker_id from bikers where status = 1) ".(isset($biker_id)? " or id = $biker_id": "" )." ");
					while($row= $bikers->fetch_assoc()):
					?>
					<option value="<?php echo $row['id'] ?>" <?php echo isset($biker_id) && $biker_id == $row['id'] ? 'selected' : '' ?>><?php echo $row['bike_no'] ?></option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label for="" class="control-label">Contact #</label>
				<input type="text" class="form-control" name="contact"  value="<?php echo isset($contact) ? $contact :'' ?>" required>
			</div>
			<div class="col-md-4">
				<label for="" class="control-label">Status</label>
				<select class="form-control" name="status" required>
					<option value="">Select Status</option>
					<option value="1"<?php echo isset($status) && $status == "1" ? " selected" : ""; ?>>Running</option>
					<option value="2"<?php echo isset($status) && $status == "2" ? " selected" : ""; ?>>Available</option>
					<option value="3"<?php echo isset($status) && $status == "3" ? " selected" : ""; ?>>Sell</option>
					<option value="4"<?php echo isset($status) && $status == "4" ? " selected" : ""; ?>>Rent To Buy</option>
				</select>
			</div>
			
		</div>
		<div class="form-group row">
			
			<div class="col-md-4">
				<label for="" class="control-label">Registration Date</label>
				<input type="date" class="form-control" name="date_in"  value="<?php echo isset($date_in) ? date("Y-m-d",strtotime($date_in)) :'' ?>" required>
			</div>
			<div class="col-md-4">
    <label for="" class="control-label">Registration Day</label>
    <select class="form-control" name="day_in" required>
        <option value="">Select Day</option>
        <option value="Monday"<?php echo isset($day_in) && $day_in == "Monday" ? " selected" : ""; ?>>Monday</option>
        <option value="Tuesday"<?php echo isset($day_in) && $day_in == "Tuesday" ? " selected" : ""; ?>>Tuesday</option>
        <option value="Wednesday"<?php echo isset($day_in) && $day_in == "Wednesday" ? " selected" : ""; ?>>Wednesday</option>
        <option value="Thursday"<?php echo isset($day_in) && $day_in == "Thursday" ? " selected" : ""; ?>>Thursday</option>
        <option value="Friday"<?php echo isset($day_in) && $day_in == "Friday" ? " selected" : ""; ?>>Friday</option>
        <option value="Saturday"<?php echo isset($day_in) && $day_in == "Saturday" ? " selected" : ""; ?>>Saturday</option>
        <option value="Sunday"<?php echo isset($day_in) && $day_in == "Sunday" ? " selected" : ""; ?>>Sunday</option>
    </select>
</div>

<div class="col-md-4">
				<label for="" class="control-label">End Date</label>
				<?php $return_date = isset($end_date) ? date('Y-m-d', strtotime($end_date)) : date('Y-m-d'); ?>
				<input type="date" class="form-control" name="end_date"  value="<?php echo isset( $return_date) ?  $return_date : date('Y-m-d') ?>">
			</div>
		</div>
	</form>
</div>
<script>
	
	$('#manage-biker').submit(function(e){
		e.preventDefault()
		start_load()
		$('#msg').html('')
		$.ajax({
			url:'ajax.php?action=save_biker',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully saved.",'success')
						setTimeout(function(){
							location.reload()
						},1000)
				}
			}
		})
	})
</script>