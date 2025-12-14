<html>
<head>
<title>Appointment form</title>
<link rel="stylesheet" type="text/css" href="style5.css">
   
	
	<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
   --> <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
   <script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
<script type="text/javascript">
function myfun()
{

	var emailid=/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.([A-Za-z]{2,4})$/;
	var cont=document.getElementById("t7").value;
	if(cont=="")
	{
		document.getElementById("message7").innerHTML="**please enter mobile number";
		return false;
	}
	if(pp.test(cont)==false)
	{
		document.getElementById("message7").innerHTML="**mobile number must be 10 digits";
		return false;
	}
	var mail=document.getElementById("t8").value;
	if(mail=="")
	{
		document.getElementById("message8").innerHTML="**please enter mail id";
		return false;
	}
	if(emailid.test(mail)==false)
	{
		document.getElementById("message8").innerHTML="**please enter valid mail id";
		return false;
	}
}
</script>
<img src="" ></center>
<form name = "f1" action="storeAppointment.php" method="post" onsubmt="return myfun()">
<form  action="appoint.php" method="POST">
<form  action="appoin.php" method="POST">
<center>
  <div class="container">
    <h1>Appointment Form</h1>
	<hr>
    <div class="row">
      <div class="col-25">
        <b><label for="Appointment Id">Appointment Id</label></b>
      </div>
      <div class="col-75">
		<?php 
			include"dbconfig.php";
		    $sql="SELECT `Appointment_Id` FROM `appointment`";
			$Execution=mysqli_query($connection,$sql);
			if(mysqli_num_rows($Execution)>0){ 
				$count=mysqli_num_rows($Execution);
				$Appointment=10000+$count+1;
			}else{
				$Appointment=10001;
			}
		?>
        <input type="text" id="Appointment Id" name="Appointment_Id" placeholder="Appointment Id" value="<?php echo $Appointment; ?>" readonly style="border:none;">
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <b><label for="Patient Id">Patient Name</label></b>
      </div>
      <div class="col-75">
        <input type="text" id="Patient_Id" name="PatientName" placeholder="Enter Your Patient Name">
      </div>
    </div>
	<div class="row">
      <div class="col-25">
       <b><label for="mobile">Mobile No</label></b>
      </div>
      <div class="col-75">
        <input type="text" id="t7" name="mobile" placeholder="Enter Your Mobile No">
		<span id="message7" style="color:red;"></span>
      </div>
    </div>
	<div class="row">
      <div class="col-25">
       <b><label for="Email">Email Id</label></b>
      </div>
      <div class="col-75">
        <input type="text" id="t8" name="Email" placeholder="Enter Your Email Id">
		<span id="message8" style="color:red;"></span>
      </div>
    </div>
	<div class="row">
      <div class="col-25">
       <b><label for="Age">Age</label></b>
      </div>
      <div class="col-75">
        <input type="text" id="Age" name="Age" placeholder="Enter Your Age">
      </div>
    </div>
	<div class="row">
      <div class="col-25">
        <b><label for="Gender">Gender</label></b>
      </div>
      <div class="col-75">
        <select id="Gender" name="Gender">
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <b><label for="counsellor">Choose counsellor</label></b>                                                     
       </div>
      <div class="col-75">
        <select id="counsellorname" name="counsellorname" onchange="FetchTimeforDate();">
		<?php 
			include"dbconfig.php";
		    $sql="SELECT `counseller_id`, `counseller_name` FROM `counseller_tb` WHERE 1";
			$Execution=mysqli_query($connection,$sql);
			if(mysqli_num_rows($Execution)>0){  
			while($result=mysqli_fetch_array($Execution))
			{
		?>
          <option value="<?php echo $result['counseller_id']; ?>"><?php echo $result['counseller_name']; ?></option>
		   <?php
		   }
		   }
		   ?>
        </select>
      </div>
    </div>
	<form action="/action_page.php">
	<div class="col-25">
  <b><label for ="date">Select Date:</label></b>
  <input type="date" id="date" name="date" value="<?php $date=date('Y-m-d'); echo $date; ?>" onchange="FetchTimeforDate();">
  </div>
  </form>
  <div class="row">
  <div class="col-30">
  <b><label for ="time" name="time" >Choose time:</label></b>
  <div style="border:1px solid green;width:20.6rem" class="ajax-div">
  <table>
  <tr>
  <script>
  var date=$("#date").val();
  var counsellorname=$("#counsellorname").val();
  document.cookie ="BDate = " + date;
  document.cookie ="BDoctorId = " + counsellorname;
   </script>
  <?php
   //$Date="<script>date</script>";
   //$DoctorId="<script>counsellorname</script>";
  ?>

<?php
$Date= $_COOKIE['BDate'];
$DoctorId= $_COOKIE['BDoctorId'];
?>

 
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
		  <input hidden class="checkbox" type="checkbox" <?php if($status==1){ echo"hidden disabled"; }?> name="checkbox<?php echo $result['timeslat_id']; ?>" id="checkbox<?php echo $result['timeslat_id']; ?>" value="<?php echo $result['timeslat_id']; ?>">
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
  
   </div>
   </div>
   </div>
  <div class="row">
      <p><center><input type="Submit" style="background-color:green;border-color:green;color:white" name="Submit"></center></p>
    </div>
	</form>
  </form>
  </form>
  </center>
  <script>
  $(document).ready(function(){

  });
  	  function TimeSlat(btn_id){
			//if($(".checkbox").prop("checked")){
			$(".checkbox").prop("checked",false);	
			$(".Time-Slat").removeClass("bgred");
			//}
			$("#checkbox"+btn_id).prop("checked",true);
			$("#btn"+btn_id).addClass("bgred");
			/* var probcheck=$("#checkbox"+btn_id).prop("checked");
			if(probcheck==false){
				$("#checkbox"+btn_id).prop("checked",true);
				$("#btn"+btn_id).addClass("bgred");
			}else{
				$("#checkbox"+btn_id).prop("checked",false);
				$("#btn"+btn_id).removeClass("bgred");
			}*/
	  }
	  function FetchTimeforDate(){
		var Doctor=$("#counsellorname").val();
		var Date=$("#date").val();
		ajax_view(Date,Doctor);
		function ajax_view(Dt,Doctor){
			$.ajax({
				method: "post",
				url: "Ajax_fetchtimefordate.php",
				data: { Date: Dt, DoctorId: Doctor},
				success:function(d){
					$(".ajax-div").html(d);
				}
			}); 
		}
	  }
  </script>
</div>
</head>
</html>