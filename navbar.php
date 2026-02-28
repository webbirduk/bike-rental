
<style>
	.collapse a{
		text-indent:10px;
	}
	nav#sidebar{
		/*background: url(assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>) !important*/
	}
</style>

<nav id="sidebar" class='mx-lt-5 bg-dark' >
		
		<div class="sidebar-list">
				<a href="index.php?page=home" class="nav-item nav-home"><span class='icon-field'><i class="fa fa-tachometer-alt "></i></span> Dashboard</a>
				<a href="index.php?page=categories" class="nav-item nav-categories"><span class='icon-field'><i class="fa fa-th-list "></i></span> Bike Type</a>
				<a href="index.php?page=bikes" class="nav-item nav-bikes"><span class='icon-field'><i class="fa fa-solid fa-motorcycle"></i></span> Bikes</a>
				<a href="index.php?page=bikers" class="nav-item nav-bikers"><span class='icon-field'><i class="fa fa-solid fa-users"></i></span> Renters</a>
				<a href="index.php?page=old-bikers" class="nav-item nav-old-bikers"><span class='icon-field'><i class="fa fa-user-friends "></i></span> Old Renters</a>
				<a href="index.php?page=daily-activities" class="nav-item nav-daily-activities"><span class='icon-field'><i class="fa fa-user-friends "></i></span> Daily Activities</a>
				<a href="index.php?page=invoices" class="nav-item nav-invoices"><span class='icon-field'><i class="fa fa-file-invoice "></i></span> Payments</a>
				<a href="index.php?page=due-invoices" class="nav-item nav-due-invoices"><span class='icon-field'><i class="fa fa-file-invoice "></i></span> Due Payments</a>
				<a href="index.php?page=reports" class="nav-item nav-reports"><span class='icon-field'><i class="fa fa-list-alt "></i></span> Reports</a>
				<a href="index.php?page=pcn" class="nav-item nav-pcn"><span class='icon-field'><i class="fa fa-solid fa-person-circle-exclamation"></i></span> PCN</a>
				<?php if($_SESSION['login_type'] == 1): ?>
				<a href="index.php?page=users" class="nav-item nav-users"><span class='icon-field'><i class="fa fa-solid fa-user-tag"></i></span> Users</a>
				<!-- <a href="index.php?page=site_settings" class="nav-item nav-site_settings"><span class='icon-field'><i class="fa fa-cogs text-danger"></i></span> System Settings</a> -->
			<?php endif; ?>
		</div>

</nav>
<script>
	$('.nav_collapse').click(function(){
		console.log($(this).attr('href'))
		$($(this).attr('href')).collapse()
	})
	$('.nav-<?php echo isset($_GET['page']) ? $_GET['page'] : '' ?>').addClass('active')
</script>
