<?php
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>
<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Complaints From Users</h6>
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
<form action="contact.php" method="POST">

<?php
        include_once'dbconfig.php';
        $query = "SELECT * FROM contact";
		$query_run = mysqli_query($connection,$query);
        
    ?>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
  <tr>
    <th>Id</th>
    <th>First Name</th>
	<th>Last Name</th>
    <th>Mobile number</th>
	<th>Email </th>
    <th>Message</th>
	<th>Send Mail</th>
  </tr>
  <tbody>
        <?php
        if(mysqli_num_rows($query_run) > 0)        
        {
            while($row = mysqli_fetch_assoc($query_run))
			{
		?>
		<tr>
		<td><?php  echo $row['id']; ?></td>
		<td><?php  echo $row['FirstName']; ?></td>
		<td><?php  echo $row['LastName']; ?></td>
		<td><?php  echo $row['Mobilenumber']; ?></td>
		<td><?php  echo $row['Email']; ?></td>
		<td><?php  echo $row['Message']; ?></td>
		<td>
		      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
              <a href = "index2.php" button type="submit" name="submit" style="background-color:red;border-color:red;color:white" class="button">Send Mail</a></button>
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
</form>
   
    </div>
</div>
</div>
</div>
<?php
include('includes/scripts.php'); 
include('includes/footer.php'); 
?>