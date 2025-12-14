<?php
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>
<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">New user registrations</h6>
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
	<?php
        include_once'dbconfig.php';
        $query = "SELECT * FROM register2";
        $query_run = mysqli_query($connection, $query);
        
    ?>

      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
		      <th> Id </th>
              <th>Firstname </th>
			  <th>Lastname </th>
              <th>PhoneNumber </th>
              <th>Email </th>
              <th>Password</th>
              <th>Confirmpassword</th>
			  
          </tr>
        </thead>
        <tbody>
		 <?php
        if(mysqli_num_rows($query_run) > 0)        
        {
            while($row = mysqli_fetch_assoc($query_run))
			{
		?>
		<tr>
		<td><?php  echo $row['id']; ?></td>
		<td><?php  echo $row['Firstname']; ?></td>
		<td><?php  echo $row['Lastname']; ?></td>
		<td><?php  echo $row['PhoneNumber']; ?></td>
		<td><?php  echo $row['email']; ?></td>
		<td><?php  echo $row['password']; ?></td>
		<td><?php  echo $row['Confirmpassword']; ?></td>
               
			   <form action="insert.php" method="post">
                </form>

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
   
    </div>
</div>
</div>
</div>
<?php
include('includes/scripts.php'); 
include('includes/footer.php'); 
?>