<?php
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>
<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Counsellor Details</h6>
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
<form action="login&signup.php" method="POST">

<?php
        include_once'dbconfig.php';
        $query = "SELECT * FROM counsellor";
		$query_run = mysqli_query($connection,$query);
        
    ?>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
  <tr>
    <th>Counsellor Id</th>
	<th>First Name</th>
	<th>Last Name</th>
	<th>Email Id</th>
	<th>Mobile number</th>
	<th>Address</th>
    <th>Experience</th>
	<th>Profession</th>
	<th>Gender</th>
	<th>Password</th>
  </tr>
  <tbody>
        <?php
        if(mysqli_num_rows($query_run) > 0)        
        {
            while($row = mysqli_fetch_assoc($query_run))
			{
		?>
		<tr>
		<td><?php  echo $row['counseller_id']; ?></td>
		<td><?php  echo $row['fname']; ?></td>
		<td><?php  echo $row['lname']; ?></td>
		<td><?php  echo $row['email']; ?></td>
		<td><?php  echo $row['number']; ?></td>
		<td><?php  echo $row['add']; ?></td>
		<td><?php  echo $row['exp']; ?></td>
		<td><?php  echo $row['prof']; ?></td>
		<td><?php  echo $row['gender']; ?></td>
		<td><?php  echo $row['psw']; ?></td>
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