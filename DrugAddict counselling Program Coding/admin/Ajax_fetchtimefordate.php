<?php
include"dbconfig.php";

$Date=$_POST['Date'];
$DoctorId=$_POST['DoctorId'];
?>
  <table>
  <tr>
	<?php 
		    $sql="SELECT `timeslat_id`, `time_slat` FROM `timeslat_tb` WHERE 1";
			$Execution=mysqli_query($connection,$sql);
			if(mysqli_num_rows($Execution)>0){
			$i=1;				
			while($result=mysqli_fetch_array($Execution))
			{
				$time=$result['timeslat_id'];
				$query="SELECT `Appointment_Id` FROM `appointment` WHERE `counsellorname`='$DoctorId' and `date`='$Date' and `time`='$time'";
				$Exec=mysqli_query($connection,$query);
				if(mysqli_num_rows($Exec)>0){
					$status=1;
				}else{
					$status=0;
				}
				
		?>
		  <input hidden class="checkbox" <?php if($status==1){ echo"hidden disabled"; }?> type="checkbox" name="checkbox<?php echo $result['timeslat_id']; ?>" id="checkbox<?php echo $result['timeslat_id']; ?>" value="<?php echo $result['timeslat_id']; ?>">
          <td><div class="block Time-Slat" <?php if($status==1){ echo"style='height:2.2rem;width:3rem;background:red;'";}else{ echo"style='height:2.2rem;width:3rem;'"; } ?>   id="btn<?php echo $result['timeslat_id']; ?>" value="btn<?php echo $result['timeslat_id']; ?>" onclick="TimeSlat(<?php echo $result['timeslat_id']; ?>);"><?php echo $result['time_slat']; ?></div></td>
		   <?php $i++;
		   if($i==5){
			   echo"</tr><tr>";
		   }
		   }
		   }
		   ?>
	</tr>
	</table>