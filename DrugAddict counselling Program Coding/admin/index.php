<?php
include('includes/header.php'); 
include('includes/navbar.php'); 
?>


<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
  </div> 

  <!-- Content Row -->
  <div class="row">

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Complaints From Users</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <div class="col-auto">
				<?php
                 include_once'dbconfig.php';
                  $query = "SELECT * FROM contact";
                  $query_run = mysqli_query($connection, $query);

                  $row = mysqli_num_rows($query_run);

                  echo '<h4> No of complaints: '.$row.'</h4>';
                ?>
                 <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><a href =" contact2.php">VIEW-></a></div>
                </div>
               
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-calendar fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Counsellor Details:</div>
			  <div class="col-auto">
				<?php
                 include_once'dbconfig.php';
                  $query = "SELECT * FROM counsellor";
                  $query_run = mysqli_query($connection, $query);

                  $row = mysqli_num_rows($query_run);

                  echo '<h4> No of counsellors: '.$row.'</h4>';
                ?>
                 <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><a href =" counsellor.php">VIEW-></a></div>
                </div>
        
            </div>
            <div class="col-auto">
              <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">New Appointments</div>
              <div class="row no-gutters align-items-center">
                <div class="col-auto">
				<?php
                 include_once'dbconfig.php';
                  $query = "SELECT a.`Appointment_Id`,a.`Age`,a.`PatientName`,a.`Gender`,a.`Email`,a.`phone`,a.`date`,c.`counseller_name`, t.`time_slat` FROM `appointment` a INNER JOIN `counseller_tb` c ON a.`counsellorname` = c.`counseller_id` INNER JOIN `timeslat_tb` t ON a.`time` = t.`timeslat_id`";
                  $query_run = mysqli_query($connection, $query);

                  $row = mysqli_num_rows($query_run);

                  echo '<h4> No of appointments: '.$row.'</h4>';
                ?>
                 <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><a href =" appoint.php">VIEW-></a></div>
                </div>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Users Registered</div>
			  <?php
                 include_once'dbconfig.php';
                  $query = "SELECT id FROM register2 ORDER BY id";
                  $query_run = mysqli_query($connection, $query);

                  $row = mysqli_num_rows($query_run);

                  echo '<h4> No of users registered: '.$row.'</h4>';
                ?>
			   <div class="h5 mb-0 font-weight-bold text-gray-800"><a href =" signup.php">VIEW-></a></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-comments fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Content Row -->








  <?php
include('includes/scripts.php');
include('includes/footer.php');
?>