<?php

session_start();

if(!isset($_SESSION['name']))
{
	header("location:login.php");
}
include ("config.php");
	
require_once 'config123.php';

if(isset($_GET['delete_id']))
	{
		// it will delete an actual record from db
		$stmt_delete = $DB_con->prepare('DELETE FROM contact WHERE contact_id =:pid');
		$stmt_delete->bindParam(':pid',$_GET['delete_id']);
		$stmt_delete->execute();
		
		header("Location: viewcontact.php");
	}	

?>

<!DOCTYPE>
<html>
<head>
<title>Effective Features Estimation of Cars</title>
<link href="css/bootstrap.css" rel="stylesheet">
</head>
<body>
<?php include('adminheader.php');?>
<div class="jumbotron">
  <h4><?php echo $_SESSION["name"]; ?> !!</h4>
  <hr class="my-4">
  <div class="card text-white bg-warning mb-3" style="max-width: 80rem;margin-top:2%;">
  <div class="card-header">Manage Contact</div>
  <div class="card-body">
 <form method="post" enctype="multipart/form-data" class="form-horizontal">
<div class="row">
<table class="table table-hover text-white">
			<tr>
			<th><label class="control-label"><b>Name</b></label></th> 
			<th><label class="control-label"><b>Phone</b></label></th> 
			<th><label class="control-label"><b>Email</b></label></th> 
			<th><label class="control-label"><b>Address</b></label></th>
			<th><label class="control-label"><b>Action</b></label></th> 
			
			</tr> 
	<?php
	
	$stmt = $DB_con->prepare('SELECT contact_id,name,phone,email,address FROM contact ORDER BY contact_id DESC');
	$stmt->execute();
	
	if($stmt->rowCount() > 0)
	{
		while($row=$stmt->fetch(PDO::FETCH_ASSOC))
		{
			extract($row);
			?>
			
	
    <tr>
    	<td><label class="control-label"><?php echo $name; ?></label></td>
    	<td><label class="control-label"><?php echo $phone; ?></label></td>
    	<td><label class="control-label"><?php echo $email; ?></label></td>
    	<td><label class="control-label"><?php echo $address; ?></label></td>
    	<td><label class="control-label"><a class="btn btn-danger" href="?delete_id=<?php echo $row['contact_id']; ?>" title="click for delete" onclick="return confirm('sure to delete ?')"><span class="glyphicon glyphicon-remove-circle"></span> Delete</a></label></td>
    
		<td>
		
		
		</td>
    </tr>
    
    
			   
			<?php
		}
	}
	
?>
</table>
</div>
</form>
  </div>
</div>
</div>
</body>
</html>