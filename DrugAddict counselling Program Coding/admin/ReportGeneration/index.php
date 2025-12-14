<?php

require 'dbconfig.php';
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
		<title>Report Generation</title>
		<meta name="description" content="Countries data using SQL and PHP" />
		        
        <link href='http://fonts.googleapis.com/css?family=Raleway:400,300,700' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" type="text/css" href="css/component.css" />
        
        <link href='http://fonts.googleapis.com/css?family=Raleway:400,300,700' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" type="text/css" href="css/normalize.css" />
		<link rel="stylesheet" type="text/css" href="css/demo.css" />
		<link rel="stylesheet" type="text/css" href="css/cs-select.css" />
		<link rel="stylesheet" type="text/css" href="css/cs-skin-border.css" />
		<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
	</head>
    <body style ="padding:10px;">
    <div class="container">
    <header class="codrops-header">
        <h1> Monthly Reports</h1>
    </header>
<form action="index.php" method="post">
<center>
    <table>
	<tr>
		<td  style="padding-left:10rem;">
			<select class="cs-select cs-skin-border" name="year" required>
				<option value="" disabled <?php if(!isset($_POST["submit"])){ echo"selected"; } ?>>Choose a Year</option>
				<?php
				for($i=2020;$i<=2100;$i++)
				{
					?>
					<option value="<?php echo $i; ?>" <?php if($_POST["year"]==$i){echo"selected";} ?>><?php echo $i; ?></option>
					<?php
				}
				?>
				
			</select>
		</td>
		<td>
		<select class="cs-select cs-skin-border" name= "month" required>
			<option value="" disabled <?php if(!isset($_POST["submit"])){ echo"selected"; } ?>>Choose a Month</option>
			<option value="01" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="01"){ echo"selected"; }} ?>>January</option>
			<option value="02" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="02"){ echo"selected"; }} ?>>February</option>
			<option value="03" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="03"){ echo"selected"; }} ?>>March</option>
			<option value="04" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="04"){ echo"selected"; }} ?>>April</option>
			<option value="05" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="05"){ echo"selected"; }} ?>>May</option>
			<option value="06" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="06"){ echo"selected"; }} ?>>June</option>
			<option value="07" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="07"){ echo"selected"; }} ?>>July</option>
			<option value="08" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="08"){ echo"selected"; }} ?>>August</option>
			<option value="09" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="09"){ echo"selected"; }} ?>>September</option>
			<option value="10" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="10"){ echo"selected"; }} ?>>October</option>
			<option value="11" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="11"){ echo"selected"; }} ?>>November</option>
			<option value="12" <?php if(isset($_POST["submit"])){ if($_POST["month"]=="12"){ echo"selected"; }} ?>>December</option>
		</select>
		</td>
		<td>
		<button type="submit" name="submit" style="width:15em;
									position: relative;
									cursor: pointer;
									padding: 1em;
									overflow: hidden;
									text-overflow: ellipsis;
									background-color: #2ea879;
									color: #ffffff;">Submit</button>
		</td>
   </tr>
   </table>
   </center>
</form>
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
			if(isset($_POST['submit'])){
			while($row = mysqli_fetch_assoc($query_run))
			{
				$date=$row['date'];
				$date_create=date_create($date);
				$year=date_format($date_create,"Y");
				$month=date_format($date_create,"m");
				//echo $month."/".$year."/".$_POST["month"]."<br>";
				if($year==$_POST["year"] && $month==$_POST["month"]){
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
		
			}else{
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
		}}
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


</div>
<footer style ="background-color: #2ea879; margin-top: 400px; padding: 30px; color: #ffffff">
<script src="js/classie.js"></script>
<script src="js/selectFx.js"></script>
<script>
    (function() {
        [].slice.call( document.querySelectorAll( 'select.cs-select' ) ).forEach( function(el) {	
            new SelectFx(el);
        } );
    })();
</script>
</body>
</html>
