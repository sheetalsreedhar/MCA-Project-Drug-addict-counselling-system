<?php include('navbar2.php'); ?>
 <!DOCTYPE html>
<html>
<head>
<style>
table td, th {
  width:10%;
  border: 1px solid black;
}
</style>
</head>
<body>
<form action="storeAppointment.php" method="POST">

<?php
        include_once'dbconfig.php';
        $query = "SELECT a.`Appointment_Id`,a.`Age`,a.`PatientName`,a.`Gender`,a.`Email`,a.`phone`,a.`date`,c.`counseller_name`, t.`time_slat` FROM `appointment` a INNER JOIN `counseller_tb` c ON a.`counsellorname` = c.`counseller_id` INNER JOIN `timeslat_tb` t ON a.`time` = t.`timeslat_id`";
		$query_run = mysqli_query($connection,$query);
        
    ?>
<center><h2>Cancel Appointment</h2></center>

<table>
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
	<th>Cancel Appointment</th>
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
		<td>
                <form action="cancelappointment.php" method="POST">
                  <input type="hidden" name="delete_Appointment_Id" value="<?php echo $row['Appointment_Id']; ?>">
                  <button type="submit" name="delete_btn" class="button" >Cancel Appointment</button>
				  <style>
				 .button{
				 background-color:#FF0000;
                 border: red;
                 color: white;
                 padding: 15px 32px;
                 text-align: center;
				 font-size:12px;
                 text-decoration: none;
                 display: inline-block;
                 margin: 4px 2px;
                 cursor: pointer;
                 }
                .button:hover {
                 background-color:#E74C3C;
                 color: white;
                 }
				</style>
                </form>
				</td>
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