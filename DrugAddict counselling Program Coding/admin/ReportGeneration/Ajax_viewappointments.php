<?php
   // include'dbconfig.php';
  // $sql = "SELECT a.`Appointment_Id`,a.`Age`,a.`PatientName`,a.`Gender`,a.`Email`,a.`phone`,a.`date`,c.`counseller_name`, t.`time_slat` FROM `appointment` a INNER JOIN `counseller_tb` c ON a.`counsellorname` = c.`counseller_id` INNER JOIN `timeslat_tb` t ON a.`time` = t.`timeslat_id`";
	//$query_run = mysqli_query($connection,$sql);

     //   if(mysqli_num_rows($query_run) > 0)        
     //   {
     //       while($row = mysqli_fetch_assoc($query_run))
	//		{
		?>
		<tr>
		<td><?php // echo $row['Appointment_Id'];?></td>
		<td><?php // echo $row['PatientName'];?></td>
		<td><?php // echo $row['Age'];?></td>
		<td><?php // echo $row['counseller_name'];?></td>
		<td><?php // echo $row['phone'];?></td>
		<td><?php  //echo $row['Email'];?></td>
		<td><?php // echo $row['Gender'];?></td>
		<td><?php // echo $row['date'];?></td>
		<td><?php  //echo $row['time_slat'];?></td>
		</tr>
          <?php
		//	}
		//}
       // else {
       //     echo "No Record Found";
        
		//}
		echo $_POST["year"];
		echo $_POST["date"];
        ?>
		
		