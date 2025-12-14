<?php
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>
<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">New user appointments</h6>
  </div>
  <div class="card-body">
<?php
if(isset($_SESSION['success'])&& $_SESSION['success']!='')
{
	echo'<h2>'.$_SESSION['success'].'</h2>';
	unset($_SESSION['success']);
}
if(isset($_SESSION['status'])&& $_SESSION['status']!='')
{
	echo'<h2 class="bg-info">'.$_SESSION['status'].'</h2>';
	unset($_SESSION['status']);
}
?>
  
    <div class="table-responsive">
<form action="storeAppointment.php" method="POST">

<?php
        include_once'dbconfig.php';
        $query = "SELECT a.`Appointment_Id`,a.`Age`,a.`PatientName`,a.`Gender`,a.`Email`,a.`phone`,a.`date`,c.`counseller_name`, t.`time_slat` FROM `appointment` a INNER JOIN `counseller_tb` c ON a.`counsellorname` = c.`counseller_id` INNER JOIN `timeslat_tb` t ON a.`time` = t.`timeslat_id`";
		$query_run = mysqli_query($connection,$query);
        
    ?>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
  <tr>
    <th>Appointment Id</th>
    <th>Patient Name</th>
    <th>Mobile no</th>
	<th>Age</th>
    <th>Gender</th>
	<th>Email Id</th>
    <th>Counsellorname</th>
	<th>Date</th>
    <th>Time</th>
  </tr>
  <tbody>
        <?php
        if(mysqli_num_rows($query_run) > 0)        
        {
            while($row = mysqli_fetch_assoc($query_run))
			{
		?>
		<tr>
		<td><?php  echo $row['Appointment_Id']; ?></td>
		<td><?php  echo $row['PatientName']; ?></td>
		<td><?php  echo $row['phone']; ?></td>
		<td><?php  echo $row['Age']; ?></td>
		<td><?php  echo $row['Gender']; ?></td>
		<td><?php  echo $row['Email']; ?></td>
		<td><?php  echo $row['counseller_name']; ?></td>
		<td><?php  echo $row['date']; ?></td>
		<td><?php  echo $row['time_slat']; ?></td>
				</tr>
          <?php
			}
		}
        else {
            echo "No Record Found";
        
		}
        ?>
        </tbody>
      </table>
</form>
   
    </div>
</div>
</div>
</div>
<?php
include('includes/scripts.php'); 
include('includes/footer.php'); 
?>