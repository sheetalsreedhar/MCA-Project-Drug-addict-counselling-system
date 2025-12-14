<?php 
session_start();
include('navbar2.php');
 ?>
 <!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body>
<form action="storeAppointment.php" method="POST">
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

<?php
        include'dbconfig.php';
        $sql = "SELECT a.`Appointment_Id`,a.`Age`,a.`PatientName`,a.`Gender`,a.`Email`,a.`phone`,a.`date`,c.`counseller_name`, t.`time_slat` FROM `appointment` a INNER JOIN `counseller_tb` c ON a.`counsellorname` = c.`counseller_id` INNER JOIN `timeslat_tb` t ON a.`time` = t.`timeslat_id`";
		$query_run = mysqli_query($connection,$sql);
        
    ?>
<center><h2>Appointment Details</h2></center>

<table>
  <tr>
    <th>Appointment_Id</th>
    <th>Patient Name</th>
    <th>Age</th>
	<th>Counsellorname</th>
    <th>Mobile no</th>
	<th>Email Id</th>
    <th>Gender</th>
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
		<td><?php  echo $row['Appointment_Id'];?></td>
		<td><?php  echo $row['PatientName'];?></td>
		<td><?php  echo $row['Age'];?></td>
		<td><?php  echo $row['counseller_name'];?></td>
		<td><?php  echo $row['phone'];?></td>
		<td><?php  echo $row['Email'];?></td>
		<td><?php  echo $row['Gender'];?></td>
		<td><?php  echo $row['date'];?></td>
		<td><?php  echo $row['time_slat'];?></td>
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
</table>
</form>
</body>
</html>