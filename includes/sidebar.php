

<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">



		<div class="profile-sidebar">
		
			<div class="profile-usertitle">
				
			</div>
			<div class="clear"></div>
		</div>
		<div class="divider"></div>

		<form role="search" action="search-results.php" name="search" method="POST" enctype="multipart/form-data">

			<!--  -->

	

		</form>
		<ul class="nav menu">
			<li class="<?php if($page=="dashboard") {echo "active";}?>"><a href="dashboard.php"><em class="fa fa- dashboard">&nbsp;</em> Dashboard</a></li>
			<li class="<?php if($page=="manage-vehicles") {echo "active";}?>"><a href="Walkin.php"><em class="fa-hospital-user">&nbsp;</em> Walk IN </a></li>
			<li class="<?php if($page=="slot") {echo "active";}?>"><a href="reservation.php"><em class="fa-solid fa-r">&nbsp;</em>Reservation </a></li>
			<!--<li class="<?php if($page=="archieve") {echo "active";}?>"><a href="archive.php"><em class="fa-solid fa-box- archive">&nbsp;</em> Archieve</a></li>-->
			<li class="<?php if($page=="in-vehicle") {echo "active";}?>"><a href="patients.php"><em class="fa fa-toggle- on">&nbsp;</em>Patients</a></li>
            <li class="<?php if($page=="out-vehicle") {echo "active";}?>"><a href="outgoing.php"><em class="fa fa-toggle- off">&nbsp;</em> Outgoing</a></li>
			<li class="<?php if($page=="reports") {echo "active";}?>"><a href="reports.php"><em class="fa fa- file">&nbsp;</em> View Reports</a></li>
			<!-- <li class="<?php if($page=="about") {echo "active";}?>"><a href="about.php"><em class="fa fa-info">&nbsp;</em> About Page</a></li> -->
			
		</ul>
		
	</div><!--/.sidebar-->

